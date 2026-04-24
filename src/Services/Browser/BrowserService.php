<?php

namespace Browser\Services\Browser;

use Browser\Services\FileCache\CacheService;
use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Enum\BrowserDriver;
use Browser\Services\Browser\Driver\Curl;
use Browser\Config\ScraperConfig;
use Browser\Config\UserAgents;

class BrowserService
{
    private bool $isCache;
    private bool $isDebugMode = false;

    private CacheService $fileCache;

    private array $proxies = [];
    private array $driverPool = [];
    private array $driverMeta = [];
    private array $proxyStats = [];

    private string $driver;

    public function __construct(private array $scraperOptions = [])
    {
        $this->scraperOptions = array_replace_recursive(
            self::scraperConfig(),
            self::browserConfig(),
            $scraperOptions
        );

        $this->isCache = $this->scraperOptions['cache_options']['is_cache'] ?? false;
        $this->fileCache = new CacheService($this->scraperOptions['cache_options']['path'] ?? '');

        $this->driver = $this->scraperOptions['settings']['driver'] ?? BrowserDriver::Curl->value;
    }

    /* ------------------------------------------------
     | CONFIG
    ------------------------------------------------ */

    public static function scraperConfig(): array
    {
        return [
            'cache_options' => [
                'path' => ScraperConfig::config()['file_cache'],
                'is_cache' => false,
            ],
        ];
    }

    public static function browserConfig(): array
    {
        return [
            'settings' => [
                'driver' => BrowserDriver::Curl,
                'debugging' => false,
            ],
        ];
    }

    /* ------------------------------------------------
     | MAIN ENTRY
    ------------------------------------------------ */

    public function openPage(string $url): array
    {
        if ($this->checkCache($url)) {
            return $this->getCache($url);
        }

        $drivers = $this->getDriverFallbackChain();
        array_unique($drivers);

        $lastResponse = null;

        foreach (range(1, 3) as $attempt) {

            $proxy = $this->selectBestProxy();

            foreach ($drivers as $driverType) {

                $driver = $this->resolveDriver($driverType, $proxy);

                $response = $driver->fetchPage($url, $attempt);

                $classification = $this->classifyResponse($response);

                $this->updateStats($proxy,  $classification);

                if ($this->isDebugMode) {
                    $this->debug($url, $driverType, $proxy, $response);
                }

                // SUCCESS
                if ($classification === 'success') {
                    $this->cacheIfNeeded($url, $response);
                    return $response;
                }

                // HARD STOP (404 etc)
                if (($response['status_code'] ?? 0) === 404) {
                    return $response;
                }

                $lastResponse = $response;
            }

            $this->backoff($lastResponse);
        }

        return $lastResponse ?? [
            'status_code' => 0,
            'message' => 'failed'
        ];
    }

    /* ------------------------------------------------
     | DRIVER MANAGEMENT
    ------------------------------------------------ */

    private function resolveDriver(
        string $type,
        string $proxy,
    ): Driver {

        $key = $type . ':' . $proxy;

        if (isset($this->driverPool[$key])) {
            $meta = $this->driverMeta[$key];

            // reuse safe driver
            if (($meta['requests'] ?? 0) < 10 && !$this->isExpired($meta)) {
                return $this->driverPool[$key];
            }

            $this->destroyDriver($key);
        }

        $config = $this->buildDriverConfig($proxy);

        $driver = $this->createDriver($type, $config);

        $this->driverPool[$key] = $driver;
        $this->driverMeta[$key] = [
            'requests' => 0,
            'success' => 0,
            'fail' => 0,
            'created_at' => time(),
        ];

        return $driver;
    }

    private function createDriver(string $type, array $config): Driver
    {
        $class = "Browser\\Services\\Browser\\Driver\\" . ucfirst($type);

        if (!class_exists($class)) {
            $class = Curl::class;
        }

        return new $class(...array_values($config));
    }

    private function buildDriverConfig(string $proxy): array
    {
        $profiles = UserAgents::config()['profiles'];
        $profile = $profiles[array_rand($profiles)] ?? ['user_agent' => 'Mozilla/5.0', 'headers' => []];

        return [
            'proxy' => $proxy,
            'user_agent' => $profile['user_agent'],
            'cookies_dir' => ScraperConfig::config()['cookies'],
        ];
    }

    /* ------------------------------------------------
     | RESPONSE INTELLIGENCE (IMPORTANT FIX)
    ------------------------------------------------ */

    private function classifyResponse(array $response): string
    {
        $html = $response['content'] ?? '';

        if (str_contains($html, 'cf-challenge') || str_contains($html, 'cloudflare')) {
            return 'challenge';
        }

        if (($response['status_code'] ?? 0) === 200) {
            return 'success';
        }

        return 'unknown';
    }

    /* ------------------------------------------------
     | PROXY SYSTEM (FIXED)
    ------------------------------------------------ */

    private function selectBestProxy(): string
    {
        if (empty($this->proxies)) return '';

        uasort($this->proxyStats, function ($a, $b) {
            $scoreA = ($a['success'] ?? 0) - ($a['fail'] ?? 0);
            $scoreB = ($b['success'] ?? 0) - ($b['fail'] ?? 0);
            return $scoreB <=> $scoreA;
        });

        $proxy = $this->proxies[array_rand($this->proxies)];

        return $this->formatProxy($proxy);
    }

    private function formatProxy(array $proxy): string
    {
        $base = $proxy['ip'] . ':' . $proxy['port'];

        return "socks5h://" . $base;
    }

    /* ------------------------------------------------
     | STATS SYSTEM (FIXED)
    ------------------------------------------------ */

    private function updateStats(string $proxy, string $status): void
    {
        if (!isset($this->proxyStats[$proxy])) {
            $this->proxyStats[$proxy] = ['success' => 0, 'fail' => 0];
        }

        if ($status === 'success') {
            $this->proxyStats[$proxy]['success']++;
        } else {
            $this->proxyStats[$proxy]['fail']++;
        }
    }

    /* ------------------------------------------------
     | HELPERS
    ------------------------------------------------ */

    private function getDriverFallbackChain(): array
    {
        return [
            $this->driver,
            'curl',
            'http',
            'puppeteer'
        ];
    }

    private function isExpired(array $meta): bool
    {
        return (time() - ($meta['created_at'] ?? 0)) > 120;
    }

    private function backoff(?array $response): void
    {
        if (($response['status_code'] ?? 200) >= 400) {
            usleep(rand(800000, 1500000));
        }
    }

    private function cacheIfNeeded(string $url, array $response): void
    {
        if ($this->isCache) {
            $this->fileCache->put($url, $response);
        }
    }

    private function checkCache(string $url): bool
    {
        return $this->isCache && $this->fileCache->has($url);
    }

    private function getCache(string $url): array
    {
        $cached = $this->fileCache->get($url);

        return [
            'content' => $cached['content'],
            'status_code' => $cached['status_code'],
            'failed_count' => $cached['failed_count'],
            'process_start_time' => microtime(true),
            'process_end_time' => microtime(true),
            'message' => $cached['message'] ?? 'success'
        ];
    }

    private function destroyDriver(string $key): void
    {
        unset($this->driverPool[$key], $this->driverMeta[$key]);
    }

    // will help you to debug if there is something wrong on the driver you create
    private function debug($url, $driver, $proxy, $response): void
    {
        $key = $driver . ':' . $proxy;
        print_r([
            'url' => $url,
            'driver' => $driver,
            'proxy' => $proxy,
            'status' => $response['status_code'] ?? 0,
            ...$this->driverMeta[$key],
        ]);
    }

    public function proxies(array $proxies): self
    {
        $this->proxies = $proxies;
        return $this;
    }
}

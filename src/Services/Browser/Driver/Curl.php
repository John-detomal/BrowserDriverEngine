<?php

namespace Browser\Services\Browser\Driver;

use Browser\Services\Browser\Driver\Abstract\Driver;
use Throwable;

class Curl extends Driver
{
    private const TIMEOUT = 30;

    private string $cookieFile;
    private $curl;
    public function __construct(
        private readonly string $proxy,
        private readonly string $userAgent,
        private readonly string $cookiesDir
    ) {

        if (!$this->curl) {
            $this->initCurl();
        }
    }

    private function initCurl()
    {
        if (!file_exists($this->cookiesDir)) mkdir($this->cookiesDir, 0777, true);

        $this->cookieFile = $this->cookiesDir . '/cookie_' . md5($this->proxy) . '.tmp';
        $this->curl = curl_init();

        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_CONNECTTIMEOUT => self::TIMEOUT,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_PROXY => $this->proxy,
        ]);
    }

    public function fetchPage(string $url, int $retry = 0): array
    {
        try {
            curl_setopt($this->curl, CURLOPT_URL, $url);
            $content = curl_exec($this->curl);
            $status = curl_getinfo($this->curl, CURLINFO_HTTP_CODE);

            return $this->formatResult(
                $content,
                microtime(true),
                $status,
                '',
                $retry,
                'curl'
            );
        } catch (Throwable $e) {
            return $this->formatResult(
                '',
                microtime(true),
                500,
                $e->getMessage(),
                $retry,
                'curl'
            );
        }
    }
}

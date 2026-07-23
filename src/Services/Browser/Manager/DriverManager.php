<?php

namespace Browser\Services\Browser\Manager;

use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Enum\BrowserDriver;
use Browser\Services\Browser\Driver\Factory\DriverFactory;

final class DriverManager
{
    /**
     * @var array<string, Driver>
     */
    private array $pool = [];

    /**
     * @var array<string, array{requests:int,created:int}>
     */
    private array $metadata = [];

    public function __construct(
        private readonly DriverFactory $factory,
        private readonly int $maxRequests = 10,
        private readonly int $ttl = 120,
    ) {}

    public function get(
        BrowserDriver $driver,
        DriverConfig $config
    ): Driver {

        $key = $this->key(
            $driver,
            $config
        );

        if (!$this->shouldRecreate($key)) {
            return $this->pool[$key];
        }

        return $this->create(
            $key,
            $driver,
            $config
        );
    }

    public function release(
        BrowserDriver $driver,
        DriverConfig $config
    ): void {

        $key = $this->key(
            $driver,
            $config
        );

        if (!isset($this->metadata[$key])) {
            return;
        }

        $this->metadata[$key]['requests']++;
    }

    public function clear(): void
    {
        $this->pool = [];
        $this->metadata = [];
    }

    private function create(
        string $key,
        BrowserDriver $driver,
        DriverConfig $config
    ): Driver {

        $instance = $this->factory->make(
            $driver,
            $config
        );

        $this->pool[$key] = $instance;

        $this->metadata[$key] = [
            'requests' => 0,
            'created' => time(),
        ];

        return $instance;
    }

    private function shouldRecreate(
        string $key
    ): bool {

        if (!isset($this->pool[$key])) {
            return true;
        }

        $meta = $this->metadata[$key];

        if ($meta['requests'] >= $this->maxRequests) {

            $this->forget($key);

            return true;
        }

        if (
            time() - $meta['created']
            >= $this->ttl
        ) {

            $this->forget($key);

            return true;
        }

        return false;
    }

    private function forget(
        string $key
    ): void {

        unset(
            $this->pool[$key],
            $this->metadata[$key]
        );
    }

    private function key(
        BrowserDriver $driver,
        DriverConfig $config
    ): string {

        return implode(':', [

            $driver->value,

            $config->proxy ?? 'no-proxy',

            md5($config->userAgent),

        ]);
    }
}

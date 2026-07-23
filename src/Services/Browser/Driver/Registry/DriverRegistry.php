<?php

namespace Browser\Services\Browser\Driver\Registry;

use Browser\Services\Browser\Driver\Http;
use Browser\Services\Browser\Driver\Puppeteer;
use Browser\Services\Browser\Driver\Curl;

class DriverRegistry
{
    public static function drivers(): array
    {
        return [
            'curl' => Curl::class,
            'http' => Http::class,
            'puppeteer' => Puppeteer::class,
        ];
    }
}

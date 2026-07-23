<?php

namespace Browser\Services\Browser\Driver\Registry;

use Browser\Services\Browser\Driver\Http;
use Browser\Services\Browser\Driver\Puppeteer;
use Browser\Services\Browser\Driver\Curl;

use Browser\Services\Browser\Enum\BrowserDriver;

final class DriverRegistry
{
    public static function drivers(): array
    {
        return [

            BrowserDriver::Curl->value => Curl::class,

            // BrowserDriver::Http->value => Http::class,

            // BrowserDriver::Puppeteer->value => Puppeteer::class,

        ];
    }
}

<?php

namespace Browser\Services\Browser\Driver\Factory;

use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Driver\Curl;
use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Driver\Registry\DriverRegistry;
use Browser\Services\Browser\Enum\BrowserDriver;

class DriverFactory
{
    public static function make(BrowserDriver $type, ?DriverConfig $config): Driver
    {
        $driverClass = DriverRegistry::drivers();
        $class = $driverClass[$type->value];

        if (!class_exists($class)) {
            $class = Curl::class;
        }

        return new $class($config);
    }
}

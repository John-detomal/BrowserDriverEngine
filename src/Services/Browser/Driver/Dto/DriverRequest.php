<?php

namespace Browser\Services\Browser\Driver\Dto;

use Browser\Services\Browser\Enum\BrowserDriver;

final class DriverRequest
{
    public function __construct(
        public string $url = '',
        public BrowserDriver $driver = BrowserDriver::Curl,
        public ?string $proxy = '',
        public ?string $userAgent = null,

        public int $retry = 3,
        public int $attempt = 1,
        public int $timeout = 30,

        public bool $useCache  = false,
        public bool $debug = false,

        public array $proxies = []
    ) {}
}

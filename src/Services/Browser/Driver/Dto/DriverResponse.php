<?php

namespace Browser\Services\Browser\Driver\Dto;

use Browser\Services\Browser\Enum\PageFailures;

final class DriverResponse
{
    public function __construct(
        public readonly string $url,
        public readonly string $driverType,
        public readonly int $retries,
        public readonly int $statusCode,
        public readonly string $responseMessage,
        public readonly DriverConfig $config,
        public readonly string $html = '',
        public readonly ?string $errorMessage = '',
        public readonly ?string $proxy = '',
    ) {}
}

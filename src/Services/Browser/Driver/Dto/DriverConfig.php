<?php

namespace Browser\Services\Browser\Driver\Dto;

final class DriverConfig
{
    public function __construct(
        public readonly string $proxy,
        public readonly string $userAgent,
        public readonly int $timeout,
        public readonly int $retries,
    ) {}
}

<?php

namespace Browser\Services\Browser\Driver\Abstract;

use Browser\Services\Browser\Utils\DriverResponse;

abstract class Driver
{
    public abstract function fetchPage(string $url, int $retry = 0);

    public function formatResult(
        $content,
        float $startTime,
        int $status = 200,
        string $reason = '',
        int $retries,
        string $driverType
    ): array {
        $message = DriverResponse::isValidResponse($content, $status);

        return [
            'content' => $content,
            'status_code' => $status,
            'retries' => $retries,
            'process_start_time' => $startTime,
            'process_end_time' => microtime(true),
            'message' => $message->value, // page failure message
            'reason' => $reason, // is the exception message
            'driver' => $driverType,
        ];
    }
}

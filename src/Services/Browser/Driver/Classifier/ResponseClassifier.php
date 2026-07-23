<?php

namespace Browser\Services\Browser\Driver\Classifier;

use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Enum\PageFailures;

final class ResponseClassifier
{
    public function isSuccess(
        DriverResponse $response
    ): bool {

        return $response->responseMessage === PageFailures::Success->value;
    }

    public function shouldRetry(
        DriverResponse $response
    ): bool {

        return match ($response->responseMessage) {

            PageFailures::NetworkError->value,
            PageFailures::ServerError->value,
            PageFailures::RateLimited->value,
            PageFailures::CloudFlareBypassFailed->value => true,

            default => false,
        };
    }

    public function shouldRotateProxy(
        DriverResponse $response
    ): bool {

        return match ($response->responseMessage) {

            PageFailures::Blocked->value,
            PageFailures::RateLimited->value,
            PageFailures::CloudFlareBypassFailed->value => true,

            default => false,
        };
    }

    public function shouldCache(
        DriverResponse $response
    ): bool {

        return $this->isSuccess($response);
    }

    public function shouldStop(
        DriverResponse $response
    ): bool {

        return match ($response->responseMessage) {

            PageFailures::InvalidStatusCode->value => true,

            default => false,
        };
    }
}

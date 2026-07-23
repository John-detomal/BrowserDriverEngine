<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Classifier\ResponseClassifier;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Middleware\Middleware;
use Browser\Services\Browser\Pipeline\PipelineHandler;

final class RetryMiddleware implements Middleware
{
    public function __construct(
        private readonly ResponseClassifier $classifier
    ) {}

    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse {

        $response = null;

        for ($attempt = 1; $attempt <= $request->retry; $attempt++) {
            $request->attempt = $attempt;
            $response = $next->handle($request);

            if ($request->debug) {
                echo sprintf(
                    "[Retry %d/%d] HTTP %d\n",
                    $attempt,
                    $request->retry,
                    $response->statusCode
                );
            }

            if (
                !$this->classifier->shouldRetry($response)
            ) {
                return $response;
            }

            $this->backoff($attempt);
        }

        return $response;
    }

    private function backoff(
        int $attempt
    ): void {

        usleep(
            min(
                2_000_000,
                $attempt * 500_000
            )
        );
    }
}

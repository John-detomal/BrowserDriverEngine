<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Config\UserAgents;
use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Classifier\ResponseClassifier;
use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Manager\DriverManager;
use Browser\Services\Browser\Manager\ProxyManager;
use Browser\Services\Browser\Middleware\Middleware;
use Browser\Services\Browser\Pipeline\PipelineHandler;

final class DriverMiddleware implements Middleware
{
    public function __construct(
        private readonly DriverManager $driverManager,
        private readonly ProxyManager $proxyManager,
        private readonly ResponseClassifier $classifier,
    ) {}

    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse {

        $config = new DriverConfig(
            proxy: $request->proxy,
            userAgent: $request->userAgent ?? $this->randomUserAgent(),
            timeout: $request->timeout,
            retries: $request->attempt,
        );

        $driver = $this->driverManager->get(
            $request->driver,
            $config
        );

        $response = $driver->fetch(
            $request->url
        );

        $this->driverManager->release(
            $request->driver,
            $config
        );

        if ($request->proxy !== null) {

            if ($this->classifier->isSuccess($response)) {
                $this->proxyManager->recordSuccess(
                    $request->proxy
                );
            } else {
                $this->proxyManager->recordFailure(
                    $request->proxy
                );
            }
        }

        if ($request->debug) {
            $this->debug($response);
        }

        return $response;
    }

    private function randomUserAgent(): string
    {
        $profiles = UserAgents::config()['profiles'];

        $profile = $profiles[array_rand($profiles)];

        return $profile['user_agent'];
    }

    private function debug(
        DriverResponse $response
    ): void {

        print_r([
            'driver' => $response->driverType,
            'status' => $response->statusCode,
            'config' => $response->config,
            'message' => $response->responseMessage,
            'error' => $response->errorMessage,
        ]);
    }
}

<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Manager\ProxyManager;
use Browser\Services\Browser\Middleware\Middleware;
use Browser\Services\Browser\Pipeline\PipelineHandler;

final class ProxyMiddleware implements Middleware
{
    public function __construct(
        private readonly ProxyManager $proxyManager
    ) {}

    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse {

        if (!empty($request->proxies)) {

            $this->proxyManager->set(
                $request->proxies
            );

            $request->proxy = $this->proxyManager->next();
        }

        return $next->handle($request);
    }
}

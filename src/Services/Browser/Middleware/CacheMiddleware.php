<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Pipeline\PipelineHandler;
use Browser\Services\FileCache\CacheInterface;

class CacheMiddleware  implements Middleware
{

    public function __construct(
        private readonly ?CacheInterface $cache  = null
    ) {}

    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse {

        if (!$request->useCache) {
            return $next->handle($request);
        }

        if ($this->cache->has($request->url)) {
            return $this->cache->get($request->url);
        }

        $response = $next->handle($request);

        $this->cache->put(
            $request->url,
            $response
        );

        return $response;
    }
}

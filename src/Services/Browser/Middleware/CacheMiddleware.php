<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\PipeLine\PipelineHandler;
use Browser\Services\FileCache\CacheInterface;

class CacheMiddleware  implements Middleware
{

    public function __construct(
        private readonly ?CacheInterface $useCache  = null
    ) {}

    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse {

        if (!$request->useCache && $this->useCache === null) {
            return $next->handle($request);
        }

        if ($this->useCache->has($request->url)) {
            return $this->useCache->get($request->url);
        }

        $response = $next->handle($request);

        if ($response->statusCode) {
            $this->useCache->put(
                $request->url,
                $response
            );
        }

        return $response;
    }
}

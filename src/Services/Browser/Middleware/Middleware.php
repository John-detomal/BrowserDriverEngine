<?php

namespace Browser\Services\Browser\Middleware;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\PipeLine\PipelineHandler;

interface Middleware
{
    public function process(
        DriverRequest $request,
        PipelineHandler $next
    ): DriverResponse;
}

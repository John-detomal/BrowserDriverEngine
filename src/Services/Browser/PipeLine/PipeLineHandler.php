<?php

namespace Browser\Services\Browser\PipeLine;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;

interface PipelineHandler
{
    public function handle(
        DriverRequest $request
    ): DriverResponse;
}

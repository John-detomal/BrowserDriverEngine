<?php

namespace Browser\Services\Browser\PipeLine;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;

final class NextPipelineHandler implements PipelineHandler
{
    public function __construct(
        private readonly BrowserPipeline $pipeline,
        private readonly int $index
    ) {}

    public function handle(
        DriverRequest $request
    ): DriverResponse {

        return $this->pipeline->next(
            $request,
            $this->index
        );
    }
}

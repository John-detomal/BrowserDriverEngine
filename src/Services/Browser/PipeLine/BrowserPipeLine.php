<?php

namespace Browser\Services\Browser\PipeLine;

use Browser\Services\Browser\Driver\Dto\DriverRequest;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Pipeline\NextPipelineHandler;

use RuntimeException;

final class BrowserPipeline implements PipelineHandler
{
    /**
     * @param Middleware[] $middlewares
     */
    public function __construct(
        private readonly array $middlewares
    ) {}

    public function handle(
        DriverRequest $request
    ): DriverResponse {

        return $this->dispatch(
            $request,
            0
        );
    }

    public function next(
        DriverRequest $request,
        int $index
    ): DriverResponse {

        return $this->dispatch(
            $request,
            $index
        );
    }

    private function dispatch(
        DriverRequest $request,
        int $index
    ): DriverResponse {

        if (!isset($this->middlewares[$index])) {
            throw new RuntimeException(
                'Pipeline ended without a response.'
            );
        }

        return $this->middlewares[$index]->process(
            $request,
            new NextPipelineHandler(
                $this,
                $index + 1
            )
        );
    }
}

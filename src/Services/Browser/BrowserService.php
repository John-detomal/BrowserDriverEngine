<?php

namespace Browser\Services\Browser;

use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\PipeLine\BrowserPipeLine;
use Browser\Services\Browser\Driver\Dto\DriverRequest;

final class BrowserService
{
    private DriverResponse $response;
    private DriverRequest $request;

    public function __construct(
        private readonly BrowserPipeline $pipeline
    ) {
        $this->request = new DriverRequest();
    }


    public function openPage(
        string $url
    ) {

        $this->request->url = $url;

        $this->response = $this->pipeline->handle(
            $this->request,
        );

        return $this;
    }

    public function cache()
    {
        $this->request->useCache = true;
        return $this;
    }

    public function debug()
    {
        $this->request->debug = true;
        return $this;
    }

    public function response(): DriverResponse
    {
        return $this->response;
    }

    public function timeOut(int $timeout)
    {
        $this->request->timeout = $timeout;
        return $this;
    }

    public function retry(int $retry)
    {
        $this->request->retry = $retry;
        return $this;
    }

    public function proxies(
        array $proxies
    ): self {

        $this->request->proxies = $proxies;

        return $this;
    }
}

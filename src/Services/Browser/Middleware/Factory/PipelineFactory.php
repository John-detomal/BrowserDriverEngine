<?php

namespace Browser\Services\Browser\Middleware\Factory;

use Browser\Config\ScraperConfig;
use Browser\Services\Browser\Driver\Classifier\ResponseClassifier;
use Browser\Services\Browser\Manager\DriverManager;
use Browser\Services\Browser\Manager\ProxyManager;

use Browser\Services\FileCache\CacheService;

use Browser\Services\Browser\Driver\Factory\DriverFactory;

use Browser\Services\Browser\Middleware\CacheMiddleware;
use Browser\Services\Browser\Middleware\RetryMiddleware;
use Browser\Services\Browser\Middleware\ProxyMiddleware;
use Browser\Services\Browser\Middleware\DriverMiddleware;

final class PipelineFactory
{
    private ProxyManager $proxyManager;

    private DriverManager $driverManager;

    private ResponseClassifier $classifier;

    private string $cacheDir;

    public function __construct()
    {
        $this->proxyManager = new ProxyManager();

        $this->classifier = new ResponseClassifier();

        $this->driverManager = new DriverManager(
            new DriverFactory()
        );
    }

    public function cache(): CacheMiddleware
    {

        return new CacheMiddleware(
            new CacheService($this->cacheDir)
        );
    }

    public function cachePath(string $path = 'cache')
    {
        $basePath = ScraperConfig::config()['file_cache'];

        $this->cacheDir = $basePath . $path;
        return $this;
    }

    public function retry(): RetryMiddleware
    {
        return new RetryMiddleware(
            $this->classifier
        );
    }

    public function proxy(): ProxyMiddleware
    {
        return new ProxyMiddleware(
            $this->proxyManager
        );
    }

    public function driver(): DriverMiddleware
    {
        return new DriverMiddleware(
            $this->driverManager,
            $this->proxyManager,
            $this->classifier
        );
    }
}

<?php

namespace Browser\Services\Browser\Middleware\Registry;

use Browser\Services\Browser\Middleware\Factory\PipelineFactory;

final class MiddlewareRegistry
{
    public static function register(
        PipelineFactory $factory
    ): array {

        return [

            $factory->cache(),

            $factory->retry(),

            $factory->proxy(),

            $factory->driver(),

        ];
    }
}

<?php

namespace Browser\Services\FileCache;
interface CacheInterface
{
    public function put(string $key, mixed $value): void;
    public function get(string $key): mixed;
    public function has(string $key): bool;
    public function flush(): void;
}
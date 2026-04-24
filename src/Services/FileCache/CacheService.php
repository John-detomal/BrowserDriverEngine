<?php

namespace Browser\Services\FileCache;
use Browser\Services\FileCache\CacheInterface;
class CacheService implements CacheInterface
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = rtrim($path, '/');
    }

    private function file(string $key): string
    {
        return $this->path . '/' . md5($key) . '.cache';
    }

    private function ensureDir(): void
    {
        if (!is_dir($this->path)) {
            mkdir($this->path, 0777, true);
        }
    }

    public function put(string $key, mixed $value): void
    {
        $this->ensureDir();
        file_put_contents(
            $this->file($key),
            serialize($value),
            LOCK_EX
        );
    }

    public function get(string $key): mixed
    {
        $file = $this->file($key);

        if (!file_exists($file)) {
            return null;
        }

        return unserialize(file_get_contents($file));
    }

    public function has(string $key): bool
    {
        return file_exists($this->file($key));
    }

    public function flush(): void
    {
        if (!is_dir($this->path)) return;

        foreach (glob($this->path . '/*.cache') as $file) {
            unlink($file);
        }
    }
}
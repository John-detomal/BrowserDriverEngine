<?php

namespace Browser\Services\Browser\Manager;

final class ProxyManager
{
    /**
     * @var array<int,array{ip:string,port:int|string}>
     */
    private array $proxies = [];

    /**
     * @var array<string,array{success:int,fail:int}>
     */
    private array $stats = [];

    public function set(array $proxies): self
    {
        $this->proxies = $proxies;

        foreach ($proxies as $proxy) {

            $key = $this->format($proxy);

            $this->stats[$key] ??= [
                'success' => 0,
                'fail' => 0,
            ];
        }

        return $this;
    }

    public function next(): ?string
    {
        if (empty($this->proxies)) {
            return null;
        }

        usort(
            $this->proxies,
            fn(array $a, array $b)
            => $this->score($this->format($b))
                <=> $this->score($this->format($a))
        );

        return $this->format(
            $this->proxies[0]
        );
    }

    public function recordSuccess(
        ?string $proxy
    ): void {

        if ($proxy === null) {
            return;
        }

        $this->ensure($proxy);

        $this->stats[$proxy]['success']++;
    }

    public function recordFailure(
        ?string $proxy
    ): void {

        if ($proxy === null) {
            return;
        }

        $this->ensure($proxy);

        $this->stats[$proxy]['fail']++;
    }

    public function score(
        string $proxy
    ): int {

        $this->ensure($proxy);

        return
            $this->stats[$proxy]['success']
            -
            $this->stats[$proxy]['fail'];
    }

    public function stats(): array
    {
        return $this->stats;
    }

    public function clear(): void
    {
        $this->proxies = [];
        $this->stats = [];
    }

    private function ensure(
        string $proxy
    ): void {

        $this->stats[$proxy] ??= [
            'success' => 0,
            'fail' => 0,
        ];
    }

    private function format(
        array $proxy
    ): string {

        return sprintf(
            'socks5h://%s:%s',
            $proxy['ip'],
            $proxy['port']
        );
    }
}

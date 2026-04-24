<?php

namespace Browser\Services\Browser\Driver;

use Browser\Services\Browser\Driver\Abstract\Driver;
use Exception;
use GuzzleHttp\Client;

class Puppeteer extends Driver
{

    public function __construct(
        private readonly string $proxy,
        private readonly string $userAgent,
    ) {}

    public function fetchPage(string $url, int $retry = 0)
    {
        $statusCode = 200;

        try {
            $client = new Client();
            $response = $client->post('http://127.0.0.1:3000/fetch', [
                'timeout' => 120,
                'json' => [
                    'url' => $url,
                    'userAgent' => $this->userAgent,
                    'proxy' => $this->proxy,
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $data['status'];

            return $this->formatResult(
                $data['content'],
                microtime(true),
                $statusCode,
                '',
                $retry,
                'puppeteer'
            );
        } catch (Exception $e) {
            return $this->formatResult($e->getMessage(), microtime(true), $statusCode, '', $retry, 'puppeteer');
        }
    }
}

<?php

namespace Browser\Services\Browser\Driver;

use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Exception;
use GuzzleHttp\Client;
use Browser\Services\Browser\Utils\StatusCodeResponse;

class Puppeteer implements Driver
{
    private const DRIVERTYPE = 'puppeteer';

    public function __construct(
        private readonly DriverConfig $config,
    ) {}

    public function fetch(string $url): DriverResponse
    {
        $statusCode = 200;

        try {
            $client = new Client();
            $response = $client->post('http://127.0.0.1:3000/fetch', [
                'timeout' => 120,
                'json' => [
                    'url' => $url,
                    'userAgent' => $this->config->userAgent,
                    'proxy' => $this->config->proxy,
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $data['status'];

            return new DriverResponse(
                url: $url,
                html: $data['content'],
                driverType: self::DRIVERTYPE,
                statusCode: $statusCode,
                responseMessage: StatusCodeResponse::isValidResponse($data['content'], $statusCode)->value,
                config: $this->config,
            );
        } catch (Exception $e) {
            return new DriverResponse(
                url: $url,
                html: '',
                driverType: self::DRIVERTYPE,
                statusCode: 500,
                errorMessage: $e->getMessage(),
                responseMessage: StatusCodeResponse::isValidResponse('', 500)->value,
                config: $this->config,
            );
        }
    }
}

<?php

namespace Browser\Services\Browser\Driver;

use Browser\Config\ScraperConfig;
use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Utils\StatusCodeResponse;
use Browser\Services\Browser\Driver\Dto\DriverResponse;

use Throwable;

class Curl implements Driver
{
    private const TIMEOUT = 30;
    private const DRIVERTYPE = 'curl';

    private string $cookieFile;
    private readonly string $cookiesDir;

    private $curl;

    public function __construct(
        private readonly DriverConfig $config,

    ) {
        $this->cookiesDir = ScraperConfig::config()['cookies'];

        if (!$this->curl) {
            $this->initCurl();
        }
    }

    private function initCurl()
    {
        if (!file_exists($this->cookiesDir)) mkdir($this->cookiesDir, 0777, true);

        $this->cookieFile = $this->cookiesDir . '/cookie_' . md5($this->config->proxy) . '.tmp';
        $this->curl = curl_init();

        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT => $this->config->userAgent,
            CURLOPT_CONNECTTIMEOUT => self::TIMEOUT,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_PROXY => $this->config->proxy,
        ]);
    }

    public function fetch(string $url): DriverResponse
    {
        try {
            curl_setopt($this->curl, CURLOPT_URL, $url);
            $content = curl_exec($this->curl);
            $status = curl_getinfo($this->curl, CURLINFO_HTTP_CODE);

            return new DriverResponse(
                url: $url,
                html: $content,
                driverType: self::DRIVERTYPE,
                retries: 0,
                statusCode: $status,
                responseMessage: StatusCodeResponse::isValidResponse($content, $status)->value,
                config: $this->config,
            );
        } catch (Throwable $e) {
            return new DriverResponse(
                url: $url,
                html: '',
                driverType: self::DRIVERTYPE,
                retries: 0,
                statusCode: 500,
                errorMessage: $e->getMessage(),
                responseMessage: StatusCodeResponse::isValidResponse('', 500)->value,
                config: $this->config,
            );
        }
    }
}

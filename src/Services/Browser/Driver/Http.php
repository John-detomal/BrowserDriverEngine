<?php

namespace Browser\Services\Browser\Driver;

use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\Request;
use Amp\Http\Client\Connection\DefaultConnectionFactory;
use Amp\Http\Client\Cookie\CookieInterceptor;
use Amp\Http\Client\Cookie\LocalCookieJar;
use Amp\Http\Client\Interceptor\SetRequestHeader;
use Amp\Http\Client\Connection\UnlimitedConnectionPool;
use Amp\Socket\Socks5SocketConnector;
use Amp\ByteStream\BufferedReader;
use Amp\Http\Client\HttpClient;
use Throwable;
use Amp\TimeoutCancellation;
use Browser\Services\Browser\Driver\Abstract\Driver;
use Browser\Services\Browser\Driver\Dto\DriverResponse;
use Browser\Services\Browser\Driver\Dto\DriverConfig;
use Browser\Services\Browser\Utils\StatusCodeResponse;

class Http implements Driver
{
    private HttpClient $client;
    private const DRIVERTYPE = 'http';
    private const  TIMEOUT = 30000;

    public function __construct(
        private readonly DriverConfig $config,
    ) {
        $this->client = $this->createClient();
    }

    private function createClient(): HttpClient
    {
        $socketConnector = $this->config->proxy
            ? new Socks5SocketConnector($this->config->proxy)
            : null;

        $cookieJar = new LocalCookieJar();

        $connectionFactory = $socketConnector
            ? new DefaultConnectionFactory($socketConnector)
            : new DefaultConnectionFactory();

        return (new HttpClientBuilder())
            ->usingPool(new UnlimitedConnectionPool($connectionFactory))
            ->intercept(new SetRequestHeader('user-agent', $this->config->userAgent))
            ->interceptNetwork(new CookieInterceptor($cookieJar))
            ->build();
    }

    public function fetch(string $url): DriverResponse
    {
        try {
            $timeout = new TimeoutCancellation(self::TIMEOUT);

            $request = new Request($url);
            $request->setTransferTimeout(self::TIMEOUT);
            $request->setTcpConnectTimeout(self::TIMEOUT);
            $request->setTlsHandshakeTimeout(self::TIMEOUT);

            $response = $this->client->request($request, $timeout);
            $statusCode = $response->getStatus();

            $reader = new BufferedReader($response->getBody());
            $body = $reader->buffer();

            return new DriverResponse(
                url: $url,
                html: $body,
                driverType: self::DRIVERTYPE,
                statusCode: $statusCode,
                responseMessage: StatusCodeResponse::isValidResponse($body, $statusCode)->value,
                config: $this->config,
            );
        } catch (Throwable $e) {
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

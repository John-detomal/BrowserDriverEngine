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

class Http extends Driver
{
    private HttpClient $client;
    private const  TIMEOUT = 30000;

    public function __construct(
        private readonly ?string $proxy,
        private readonly string $userAgent,
    ) {
        $this->client = $this->createClient();
    }

    private function createClient(): HttpClient
    {
        $socketConnector = $this->proxy
            ? new Socks5SocketConnector($this->proxy)
            : null;

        $cookieJar = new LocalCookieJar();

        $connectionFactory = $socketConnector
            ? new DefaultConnectionFactory($socketConnector)
            : new DefaultConnectionFactory();

        return (new HttpClientBuilder())
            ->usingPool(new UnlimitedConnectionPool($connectionFactory))
            ->intercept(new SetRequestHeader('user-agent', $this->userAgent))
            ->interceptNetwork(new CookieInterceptor($cookieJar))
            ->build();
    }

    public function fetchPage(string $url, int $retry = 0)
    {
        try {
            $startTime = microtime(true);

            $timeout = new TimeoutCancellation(self::TIMEOUT);

            $request = new Request($url);
            $request->setTransferTimeout(self::TIMEOUT);
            $request->setTcpConnectTimeout(self::TIMEOUT);
            $request->setTlsHandshakeTimeout(self::TIMEOUT);

            $response = $this->client->request($request, $timeout);
            $statusCode = $response->getStatus();

            $reader = new BufferedReader($response->getBody());
            $body = $reader->buffer();

            return $this->formatResult(
                $body,
                $startTime,
                $statusCode,
                '',
                $retry,
                'http'
            );
        } catch (Throwable $e) {
            return $this->formatResult(
                '',
                $startTime,
                $statusCode,
                $e->getMessage(),
                $retry,
                'http'
            );
        }
    }
}

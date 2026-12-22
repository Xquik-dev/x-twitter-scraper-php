<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests\Core;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\ResponseTransferException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Http\Client\Common\Plugin\ErrorPlugin;
use Http\Client\Common\PluginClient;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Psr18Client as SymfonyClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use XTwitterScraper\Core\BaseClient;
use XTwitterScraper\Core\Exceptions\APIConnectionException;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\Core\Exceptions\APIStatusException;
use XTwitterScraper\Core\Exceptions\AuthenticationException;
use XTwitterScraper\Core\Exceptions\BadRequestException;
use XTwitterScraper\Core\Exceptions\ConflictException;
use XTwitterScraper\Core\Exceptions\InternalServerException;
use XTwitterScraper\Core\Exceptions\NotFoundException;
use XTwitterScraper\Core\Exceptions\PermissionDeniedException;
use XTwitterScraper\Core\Exceptions\RateLimitException;
use XTwitterScraper\Core\Exceptions\UnprocessableEntityException;
use XTwitterScraper\Core\Implementation\StreamingHttpClient;
use XTwitterScraper\RequestOptions;

/**
 * @internal
 */
final class RetryRecordingClient extends BaseClient
{
    /** @var list<float> */
    public array $delays = [];

    protected function retryDelay(RequestOptions $opts, int $retryCount, ?ResponseInterface $rsp): float
    {
        $this->delays[] = parent::retryDelay($opts, $retryCount, $rsp);

        return 0.0;
    }
}

/**
 * @internal
 */
final class HttpErrorMappingTest extends TestCase
{
    private const ERROR_HEADERS = [
        'Content-Type' => 'application/json',
        'Retry-After' => '7',
        'WWW-Authenticate' => 'Payment realm="example.test"',
        'X-Request-Id' => 'request-1',
    ];

    /**
     * @param \Closure(ResponseInterface): ClientInterface $connect
     * @param class-string<APIStatusException> $expected
     */
    #[DataProvider('httpErrors')]
    #[Test]
    public function testHttpErrorRaisesItsStatusException(\Closure $connect, int $status, string $expected): void
    {
        $exception = $this->failure($this->client($connect(self::error($status)), maxRetries: 0));

        $this->assertSame($expected, $exception::class);
        $this->assertSame($status, $exception->status);
        $this->assertSame(['error' => 'reason', 'message' => 'What to do next.'], $exception->body);
        $this->assertNotNull($exception->response);
        foreach (self::ERROR_HEADERS as $name => $value) {
            $this->assertSame($value, $exception->response->getHeaderLine($name));
        }
    }

    /**
     * @return iterable<string,array{\Closure(ResponseInterface...): ClientInterface,int,class-string<APIStatusException>}>
     */
    public static function httpErrors(): iterable
    {
        $exceptions = [
            400 => BadRequestException::class,
            401 => AuthenticationException::class,
            402 => APIStatusException::class,
            403 => PermissionDeniedException::class,
            404 => NotFoundException::class,
            409 => ConflictException::class,
            422 => UnprocessableEntityException::class,
            429 => RateLimitException::class,
            500 => InternalServerException::class,
            503 => InternalServerException::class,
        ];

        foreach (self::clients() as $name => [$connect]) {
            foreach ($exceptions as $status => $expected) {
                yield "{$name}, HTTP {$status}" => [$connect, $status, $expected];
            }
        }
    }

    /**
     * @param \Closure(ResponseInterface): ClientInterface $connect
     */
    #[DataProvider('clients')]
    #[Test]
    public function testPaymentRequiredIsNeverRetried(\Closure $connect): void
    {
        $client = $this->client($connect(self::error(402)));

        $this->assertSame(402, $this->failure($client)->status);
        $this->assertSame([], $client->delays);
    }

    /**
     * @param \Closure(ResponseInterface, ResponseInterface): ClientInterface $connect
     */
    #[DataProvider('clients')]
    #[Test]
    public function testRateLimitRetryWaitsForRetryAfter(\Closure $connect): void
    {
        $client = $this->client($connect(self::error(429), new Response(200, body: '{}')));

        $client->request('GET', '/');

        $this->assertSame([7.0], $client->delays);
    }

    /**
     * @return array<string,array{\Closure(ResponseInterface...): ClientInterface}>
     */
    public static function clients(): array
    {
        return [
            'Guzzle by default' => [static fn (ResponseInterface ...$responses) => self::guzzle([], ...$responses)],
            'Guzzle with http_errors on' => [static fn (ResponseInterface ...$responses) => self::guzzle(['http_errors' => true], ...$responses)],
            'Guzzle with http_errors off' => [static fn (ResponseInterface ...$responses) => self::guzzle(['http_errors' => false], ...$responses)],
            'Symfony' => [self::symfony(...)],
            'PSR-18 client' => [self::psr18(...)],
            'PSR-18 client that throws on HTTP errors' => [static fn (ResponseInterface ...$responses) => new PluginClient(self::psr18(...$responses), [new ErrorPlugin])],
        ];
    }

    #[Test]
    public function testStreamingHttpErrorRaisesItsStatusException(): void
    {
        $client = $this->client(self::guzzle([], self::error(402)), maxRetries: 0);

        $exception = $this->failure($client, accept: 'text/event-stream');

        $this->assertSame(APIStatusException::class, $exception::class);
        $this->assertSame(402, $exception->status);
    }

    #[DataProvider('unreachableClients')]
    #[Test]
    public function testNetworkFailureRaisesConnectionException(ClientInterface $transporter): void
    {
        $exception = $this->failure($this->client($transporter, maxRetries: 0));

        $this->assertSame(APIConnectionException::class, $exception::class);
        $this->assertInstanceOf(NetworkExceptionInterface::class, $exception->getPrevious());
        $this->assertNull($exception->status);
        $this->assertNull($exception->response);
    }

    /**
     * @return array<string,array{ClientInterface}>
     */
    public static function unreachableClients(): array
    {
        $refused = new ConnectException('Connection refused', new Request('GET', 'https://example.test'));

        return [
            'Guzzle' => [new GuzzleClient(['handler' => HandlerStack::create(new MockHandler([$refused]))])],
            'Symfony' => [new SymfonyClient(new MockHttpClient(new MockResponse(info: ['error' => 'Connection refused'])))],
        ];
    }

    #[Test]
    public function testInterruptedSuccessRaisesConnectionException(): void
    {
        $interrupted = new ResponseTransferException('Transfer closed', new Request('GET', 'https://example.test'), new Response(200));
        $transporter = new GuzzleClient(['handler' => HandlerStack::create(new MockHandler([$interrupted]))]);

        $exception = $this->failure($this->client($transporter, maxRetries: 0));

        $this->assertSame(APIConnectionException::class, $exception::class);
        $this->assertSame($interrupted, $exception->getPrevious());
    }

    private static function error(int $status): ResponseInterface
    {
        return new Response($status, self::ERROR_HEADERS, '{"error":"reason","message":"What to do next."}');
    }

    /**
     * @param array{http_errors?: bool} $config
     */
    private static function guzzle(array $config, ResponseInterface ...$responses): ClientInterface
    {
        return new GuzzleClient([...$config, 'handler' => HandlerStack::create(new MockHandler(array_values($responses)))]);
    }

    private static function symfony(ResponseInterface ...$responses): ClientInterface
    {
        return new SymfonyClient(new MockHttpClient(array_map(
            static fn (ResponseInterface $response) => new MockResponse((string) $response->getBody(), [
                'http_code' => $response->getStatusCode(),
                'response_headers' => $response->getHeaders(),
            ]),
            array_values($responses),
        )));
    }

    private static function psr18(ResponseInterface ...$responses): MockClient
    {
        $client = new MockClient;
        foreach ($responses as $response) {
            $client->addResponse($response);
        }

        return $client;
    }

    private function client(ClientInterface $transporter, int $maxRetries = 2): RetryRecordingClient
    {
        return new RetryRecordingClient(headers: [], baseUrl: 'https://example.test', options: RequestOptions::with(
            maxRetries: $maxRetries,
            transporter: $transporter,
            streamingTransporter: new StreamingHttpClient($transporter),
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
        ));
    }

    private function failure(BaseClient $client, string $accept = 'application/json'): APIException
    {
        try {
            $client->request('GET', '/', headers: ['Accept' => $accept]);
        } catch (APIException $exception) {
            return $exception;
        }

        $this->fail('Expected the request to fail.');
    }
}

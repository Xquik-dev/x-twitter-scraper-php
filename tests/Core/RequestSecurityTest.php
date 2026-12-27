<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests\Core;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Tests\Support\RedirectServer;
use XTwitterScraper\Client;
use XTwitterScraper\Core\Exceptions\BadRequestException;
use XTwitterScraper\RequestOptions;

/**
 * @internal
 */
final class RequestSecurityTest extends TestCase
{
    #[DataProvider('rejectedTargets')]
    #[Test]
    public function testRejectedFirstRequestNeverReachesEitherTransport(
        string $path,
        string $base = 'https://example.test:8443/api',
    ): void {
        $transport = new MockClient;
        $streaming = new MockClient;
        $client = new Client(
            apiKey: 'private-key',
            bearerToken: 'private-token',
            baseUrl: $base,
            requestOptions: ['transporter' => $transport, 'streamingTransporter' => $streaming],
        );

        foreach (['application/json', 'text/event-stream'] as $accept) {
            try {
                $client->request('GET', $path, headers: ['Accept' => $accept]);
                $this->fail($path);
            } catch (\InvalidArgumentException $exception) {
                $this->assertStringNotContainsString('private-', $exception->getMessage());
            } finally {
                $this->assertCount(0, $transport->getRequests());
                $this->assertCount(0, $streaming->getRequests());
            }
        }
    }

    /**
     * @return list<array{0: string, 1?: string}>
     */
    public static function rejectedTargets(): array
    {
        return [
            ['https://other.test:8443/items'],
            ['//other.test:8443/items'],
            ['http://example.test:8443/items'],
            ['https://example.test:444/items'],
            ['https://example.test/items'],
            ['//example.test/items'],
            ['https://private-user:private-password@example.test:8443/items'],
            ['//0@example.test:8443/items'],
            ['//@example.test:8443/items'],
            ['https://0:8443/items'],
            ['https://example.test:0/items'],
            ['https://example.test:99999/items'],
            ['https:/other.test/items'],
            ['///other.test/items'],
            ['\\\other.test/items'],
            ["items\r\nprivate-header"],
            ['items', '/api'],
            ['items', '//example.test/api'],
            ['items', 'https:/api'],
            ['items', 'ftp://example.test/api'],
            ['items', 'https://example.test:0/api'],
            ['items', 'https://private-user:private-password@example.test/api'],
        ];
    }

    #[Test]
    #[TestWith(['https://example.test/api', 'items', 'https://example.test/api/items'])]
    #[TestWith(['https://example.test/api', '0', 'https://example.test/api/0'])]
    #[TestWith(['https://example.test/api', 'https://EXAMPLE.test:443/items', 'https://example.test/items'])]
    #[TestWith(['http://example.test:80/api', '//example.test/items', 'http://example.test/items'])]
    #[TestWith(['https://example.test:8443/api', '//EXAMPLE.test:8443/items', 'https://example.test:8443/items'])]
    public function testMatchingOriginReceivesCredentials(string $base, string $path, string $expected): void
    {
        $transport = new MockClient;
        $client = new Client(
            apiKey: 'private-key',
            bearerToken: 'private-token',
            baseUrl: $base,
            requestOptions: ['transporter' => $transport],
        );

        $client->request('GET', $path);

        [$sent] = $transport->getRequests();
        $this->assertSame($expected, (string) $sent->getUri());
        $this->assertSame('private-key', $sent->getHeaderLine('x-api-key'));
        $this->assertSame('Bearer private-token', $sent->getHeaderLine('Authorization'));
    }

    #[Test]
    public function testGeneratedRequestCannotChangeOriginInTheFactory(): void
    {
        $transport = new MockClient;
        $factory = new class() implements RequestFactoryInterface {
            public function createRequest(string $method, $uri): RequestInterface
            {
                return new Request($method, 'https://other.test/account');
            }
        };
        $client = new Client(
            apiKey: 'private-key',
            baseUrl: 'https://example.test/api',
            requestOptions: ['transporter' => $transport, 'requestFactory' => $factory],
        );

        $this->expectException(\InvalidArgumentException::class);

        try {
            $client->account->raw->retrieve();
        } finally {
            $this->assertCount(0, $transport->getRequests());
        }
    }

    #[Test]
    public function testTransformedRequestCannotChangeOrigin(): void
    {
        $transport = new MockClient;
        $client = new class(apiKey: 'private-key', baseUrl: 'https://example.test/api', requestOptions: ['transporter' => $transport]) extends Client {
            protected function transformRequest(RequestInterface $request): RequestInterface
            {
                return $request->withUri(new Uri('https://other.test/items'));
            }
        };

        $this->expectException(\InvalidArgumentException::class);

        try {
            $client->request('GET', 'items');
        } finally {
            $this->assertCount(0, $transport->getRequests());
        }
    }

    #[Test]
    public function testGeneratedPathParametersStayInTheirOwnSegments(): void
    {
        $transport = new MockClient;
        $client = new Client(
            baseUrl: 'https://example.test/api/v1?base=yes',
            requestOptions: ['transporter' => $transport],
        );

        $client->x->sports->raw->retrieveAudience('../league?x=1#team', '%2E%2E/a/b?y=2#game', ['fields' => 'id,name']);

        [$sent] = $transport->getRequests();
        $this->assertSame(
            'https://example.test/api/v1/x/sports/..%2Fleague%3Fx%3D1%23team/games/%252E%252E%2Fa%2Fb%3Fy%3D2%23game/audience?base=yes&fields=id%2Cname',
            (string) $sent->getUri(),
        );
    }

    #[Test]
    #[TestWith(['', 'game'])]
    #[TestWith(['.', 'game'])]
    #[TestWith(['..', 'game'])]
    #[TestWith(['league', ''])]
    #[TestWith(['league', '.'])]
    #[TestWith(['league', '..'])]
    public function testInvalidSegmentsSendNothing(string $league, string $id): void
    {
        $transport = new MockClient;
        $client = new Client(baseUrl: 'https://example.test/api', requestOptions: ['transporter' => $transport]);

        $this->expectException(\InvalidArgumentException::class);

        try {
            $client->x->sports->raw->retrieveAudience($league, $id);
        } finally {
            $this->assertCount(0, $transport->getRequests());
        }
    }

    #[RunInSeparateProcess]
    #[Test]
    public function testRequestAndResponseDataStayOutOfDebugOutput(): void
    {
        $this->expectOutputString('');
        $server = new RedirectServer;
        $debug = fopen('php://temp', 'w+');
        $this->assertIsResource($debug);

        try {
            $options = RequestOptions::with(
                maxRetries: 1,
                initialRetryDelay: 0,
                extraHeaders: ['X-Private-Header' => 'private-header', 'Cookie' => 'private-cookie'],
                extraQueryParams: ['token' => 'private-query'],
                extraBodyParams: ['text' => 'private-body'],
                transporter: new GuzzleClient(['debug' => $debug]),
            );
            $client = new Client(
                apiKey: 'private-key',
                bearerToken: 'private-token',
                baseUrl: $server->origin.'/debug',
                requestOptions: $options,
            );
            $response = $client->request('POST', 'retry', convert: 'string');
            $this->assertSame('{"value":"private-response"}', $response->parse());
            $this->assertSame('private-response-header', $response->getHeaderLine('X-Private-Response'));

            try {
                $client->request('POST', 'error');
                $this->fail();
            } catch (BadRequestException $error) {
                $this->assertSame(['value' => 'private-response'], $error->body);
                $this->assertSame('Bearer private-token', $error->request->getHeaderLine('Authorization'));
                $this->assertSame('private-header', $error->request->getHeaderLine('X-Private-Header'));
                $this->assertStringContainsString('[redacted]', $error->getMessage());
            }

            $stream = $client->events->raw->stream();
            $this->assertSame("data: private-event\n\n", $stream->parse());
            $sent = $server->takeRequests();
            $this->assertSame([
                '/debug/retry?token=private-query',
                '/debug/retry?token=private-query',
                '/debug/error?token=private-query',
                '/debug/events/stream?token=private-query',
            ], array_column($sent, 'uri'));
            $this->assertSame('private-key', $sent[0]['apiKey']);
            $this->assertSame('{"text":"private-body"}', $sent[0]['body']);

            rewind($debug);
            $this->assertSame('', stream_get_contents($debug));
            $dump = print_r([$client, $options, $response, $stream, $error], true).$options.$error->getMessage();
            foreach (['private-', 'x-api-key', 'Authorization', 'Cookie', 'X-Private-Header', 'X-Private-Response'] as $secret) {
                $this->assertStringNotContainsStringIgnoringCase($secret, $dump);
            }
        } finally {
            fclose($debug);
            $server->stop();
        }
    }
}

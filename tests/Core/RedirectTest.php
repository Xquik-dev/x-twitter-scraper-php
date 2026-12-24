<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests\Core;

use GuzzleHttp\Client as GuzzleClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Symfony\Component\HttpClient\HttplugClient as SymfonyHttplugClient;
use Symfony\Component\HttpClient\Psr18Client as SymfonyClient;
use Tests\Support\RedirectServer;
use XTwitterScraper\Client;
use XTwitterScraper\Core\Exceptions\APIConnectionException;

/**
 * @internal
 */
final class RedirectTest extends TestCase
{
    private const API_KEY = 'fake-api-key';
    private const BODY = ['text' => 'fake body'];
    private const JSON_BODY = '{"text":"fake body"}';

    private static RedirectServer $server;
    private static RedirectServer $otherServer;

    public static function setUpBeforeClass(): void
    {
        self::$otherServer = new RedirectServer;
        self::$server = new RedirectServer(self::$otherServer->origin);
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        self::$otherServer->stop();
    }

    protected function setUp(): void
    {
        self::$server->takeRequests();
        self::$otherServer->takeRequests();
    }

    /**
     * @param \Closure(): ClientInterface $connect
     */
    #[DataProvider('redirects')]
    #[Test]
    public function testCrossOriginRedirectSendsNothingToTheOtherOrigin(\Closure $connect, int $status, string $method, string $accept): void
    {
        $exception = null;

        try {
            $this->send($connect(), "other-origin/{$status}", $method, $accept);
        } catch (APIConnectionException $exception) {
        }

        $this->assertSame([], self::$otherServer->takeRequests());
        $this->assertSame([
            self::received($method, "/other-origin/{$status}?limit=5"),
        ], self::$server->takeRequests());
        $this->assertStringContainsString('Cross-origin redirect blocked', (string) $exception?->getMessage());
    }

    /**
     * @param \Closure(): ClientInterface $connect
     */
    #[DataProvider('redirects')]
    #[Test]
    public function testSameOriginRedirectIsFollowed(\Closure $connect, int $status, string $method, string $accept): void
    {
        $this->send($connect(), "same-origin/{$status}", $method, $accept);

        $this->assertSame([
            self::received($method, "/same-origin/{$status}?limit=5"),
            self::received($status < 307 ? 'GET' : $method, '/final?page=2'),
        ], self::$server->takeRequests());
        $this->assertSame([], self::$otherServer->takeRequests());
    }

    /**
     * @return iterable<string,array{\Closure(): ClientInterface,int,string,string}>
     */
    public static function redirects(): iterable
    {
        $clients = [
            'Guzzle' => static fn () => new GuzzleClient,
            'Guzzle with strict redirects' => static fn () => new GuzzleClient(['allow_redirects' => ['strict' => true]]),
            'Symfony Psr18Client' => static fn () => new SymfonyClient,
            'Symfony HttplugClient' => static fn () => new SymfonyHttplugClient,
        ];
        $requests = [
            'GET' => ['GET', 'application/json'],
            'POST' => ['POST', 'application/json'],
            'streaming GET' => ['GET', 'text/event-stream'],
        ];

        foreach ($clients as $client => $connect) {
            foreach ([301, 302, 303, 307, 308] as $status) {
                foreach ($requests as $request => [$method, $accept]) {
                    yield "{$client}, HTTP {$status}, {$request}" => [$connect, $status, $method, $accept];
                }
            }
        }
    }

    #[Test]
    public function testTopupCheckoutReturnsItsRedirect(): void
    {
        $client = new Client(apiKey: self::API_KEY, baseUrl: self::$server->origin.'/other-origin/303');

        $response = $client->credits->raw->redirectTopupCheckout(['sessionID' => 'cs_fake']);

        $this->assertSame(303, $response->getStatusCode());
        $this->assertSame(self::$otherServer->origin.'/final?page=2', $response->getHeaderLine('Location'));
        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($client->credits->redirectTopupCheckout(sessionID: 'cs_fake'));
        $this->assertSame([], self::$otherServer->takeRequests());
    }

    #[Test]
    public function testTopupCheckoutRejectsAMovedAddress(): void
    {
        $client = new Client(
            apiKey: self::API_KEY,
            baseUrl: self::$server->origin.'/other-origin/301',
            requestOptions: ['maxRetries' => 0],
        );

        $this->expectException(APIConnectionException::class);
        $client->credits->redirectTopupCheckout(sessionID: 'cs_fake');
    }

    private function send(ClientInterface $transporter, string $path, string $method, string $accept): void
    {
        $client = new Client(
            apiKey: self::API_KEY,
            baseUrl: self::$server->origin,
            requestOptions: ['transporter' => $transporter, 'maxRetries' => 0],
        );

        $client->request(
            $method,
            $path,
            query: ['limit' => 5],
            headers: ['Accept' => $accept],
            body: 'POST' === $method ? self::BODY : null,
        );
    }

    /**
     * @return array{method: string, uri: string, apiKey: string, body: string}
     */
    private static function received(string $method, string $uri): array
    {
        return [
            'method' => $method,
            'uri' => $uri,
            'apiKey' => self::API_KEY,
            'body' => 'POST' === $method ? self::JSON_BODY : '',
        ];
    }
}

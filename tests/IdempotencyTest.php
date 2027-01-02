<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use XTwitterScraper\Core\Exceptions\ConflictException;
use XTwitterScraper\Core\Util;

/**
 * @internal
 */
class IdempotencyTest extends TestCase
{
    private const UUID_V4 = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

    public function testGeneratesDistinctUuid4KeysForWritesAndOmitsOnGet(): void
    {
        $transporter = new Client;
        $transporter->setDefaultResponse($this->jsonResponse(200, ['ok' => true]));

        $client = new \XTwitterScraper\Client(
            baseUrl: 'https://api.example.test/v1',
            apiKey: 'xq_test',
            requestOptions: ['transporter' => $transporter],
        );

        $client->request(method: 'get', path: 'x/users/NASA');
        $client->request(method: 'post', path: 'draws', body: ['tweetUrl' => 'https://x.com/a/status/1']);
        $client->request(method: 'patch', path: 'monitors/42', body: ['isActive' => false]);
        $client->request(method: 'put', path: 'styles/1', body: ['name' => 'v1']);
        $client->request(method: 'delete', path: 'monitors/42');

        $requests = $transporter->getRequests();
        $this->assertCount(5, $requests);
        $this->assertSame('', $requests[0]->getHeaderLine('Idempotency-Key'));

        $writeKeys = [];
        for ($i = 1; $i < 5; ++$i) {
            $key = $requests[$i]->getHeaderLine('Idempotency-Key');
            $this->assertMatchesRegularExpression(self::UUID_V4, $key);
            $writeKeys[] = $key;
        }
        $this->assertCount(4, array_unique($writeKeys));
    }

    public function testReusesSameUuid4IdempotencyKeyAcrossRetries(): void
    {
        $transporter = new Client;
        $transporter->addResponse($this->jsonResponse(503, ['error' => 'service_unavailable'], ['Retry-After' => '0']));
        $transporter->addResponse($this->jsonResponse(200, ['id' => 'draw_1']));

        $client = new \XTwitterScraper\Client(
            baseUrl: 'https://api.example.test/v1',
            apiKey: 'xq_test',
            requestOptions: ['transporter' => $transporter, 'maxRetries' => 2],
        );

        $client->request(method: 'post', path: 'draws', body: ['tweetUrl' => 'https://x.com/a/status/1']);

        $requests = $transporter->getRequests();
        $this->assertCount(2, $requests);
        $firstKey = $requests[0]->getHeaderLine('Idempotency-Key');
        $secondKey = $requests[1]->getHeaderLine('Idempotency-Key');
        $this->assertMatchesRegularExpression(self::UUID_V4, $firstKey);
        $this->assertSame($firstKey, $secondKey);
    }

    public function testPreservesCallerKeyAndStopsOnConflict(): void
    {
        $transporter = new Client;
        $transporter->addResponse($this->jsonResponse(200, ['ok' => true]));
        $transporter->addResponse($this->jsonResponse(200, ['ok' => true]));
        $transporter->addResponse($this->jsonResponse(409, ['error' => 'idempotency_conflict'], ['x-should-retry' => 'false']));

        $client = new \XTwitterScraper\Client(
            baseUrl: 'https://api.example.test/v1',
            apiKey: 'xq_test',
            requestOptions: ['transporter' => $transporter, 'maxRetries' => 2],
        );

        $client->request(method: 'post', path: 'draws', headers: ['Idempotency-Key' => 'caller-header-key'], body: []);
        $client->request(
            method: 'post',
            path: 'draws',
            body: [],
            options: ['extraHeaders' => ['idempotency-key' => 'caller-extra-key']],
        );

        $caught = false;

        try {
            $client->request(method: 'post', path: 'conflict', body: []);
        } catch (ConflictException) {
            $caught = true;
        }

        $this->assertTrue($caught);
        $requests = $transporter->getRequests();
        $this->assertCount(3, $requests);
        $this->assertSame('caller-header-key', $requests[0]->getHeaderLine('Idempotency-Key'));
        $this->assertSame('caller-extra-key', $requests[1]->getHeaderLine('Idempotency-Key'));
    }

    /**
     * @param array<string,mixed> $body
     * @param array<string,string> $headers
     */
    private function jsonResponse(int $status, array $body, array $headers = []): ResponseInterface
    {
        $response = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse($status)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode($body, flags: Util::JSON_ENCODE_FLAGS) ?: '{}'))
        ;
        foreach ($headers as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

namespace Tests\Services;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use XTwitterScraper\Client;
use XTwitterScraper\Core\Util;
use XTwitterScraper\EventType;
use XTwitterScraper\Webhooks\Webhook;
use XTwitterScraper\Webhooks\WebhookCreateTelegramLinkResponse;
use XTwitterScraper\Webhooks\WebhookDeactivateResponse;
use XTwitterScraper\Webhooks\WebhookListDeliveriesResponse;
use XTwitterScraper\Webhooks\WebhookListResponse;
use XTwitterScraper\Webhooks\WebhookNewResponse;
use XTwitterScraper\Webhooks\WebhookReplayResponse;
use XTwitterScraper\Webhooks\WebhookResumeResponse;
use XTwitterScraper\Webhooks\WebhookTestResponse;

/**
 * @internal
 */
final class WebhooksTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(
            apiKey: 'My API Key',
            bearerToken: 'My Bearer Token',
            baseUrl: $testUrl,
        );

        $this->client = $client;
    }

    #[Test]
    public function testCreate(): void
    {
        $result = $this->client->webhooks->create(
            eventTypes: [EventType::TWEET_NEW, EventType::TWEET_REPLY],
            url: 'https://example.com/webhook',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookNewResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->webhooks->create(
            eventTypes: [EventType::TWEET_NEW, EventType::TWEET_REPLY],
            url: 'https://example.com/webhook',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookNewResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->webhooks->update('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Webhook::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $result = $this->client->webhooks->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookListResponse::class, $result);
    }

    #[Test]
    public function testDeactivate(): void
    {
        $result = $this->client->webhooks->deactivate('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookDeactivateResponse::class, $result);
    }

    #[Test]
    public function testListDeliveries(): void
    {
        $result = $this->client->webhooks->listDeliveries('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookListDeliveriesResponse::class, $result);
    }

    #[Test]
    public function testReplay(): void
    {
        $result = $this->client->webhooks->replay(
            'id',
            from: new \DateTimeImmutable('2026-12-20T00:00:00Z'),
            to: new \DateTimeImmutable('2026-12-21T00:00:00Z'),
            status: 'all',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookReplayResponse::class, $result);
    }

    #[Test]
    public function testResume(): void
    {
        $result = $this->client->webhooks->resume('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookResumeResponse::class, $result);
    }

    #[Test]
    public function testTest(): void
    {
        $result = $this->client->webhooks->test('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookTestResponse::class, $result);
    }

    #[Test]
    public function testCreateTelegramLink(): void
    {
        $result = $this->client->webhooks->createTelegramLink();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookCreateTelegramLinkResponse::class, $result);
    }
}

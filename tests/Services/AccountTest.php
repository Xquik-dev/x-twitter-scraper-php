<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

namespace Tests\Services;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use XTwitterScraper\Account\AccountClearXIdentityResponse;
use XTwitterScraper\Account\AccountGetResponse;
use XTwitterScraper\Account\AccountSetXUsernameResponse;
use XTwitterScraper\Account\AccountUpdateLocaleResponse;
use XTwitterScraper\Client;
use XTwitterScraper\Core\Util;

/**
 * @internal
 */
final class AccountTest extends TestCase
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
    public function testClearXIdentity(): void
    {
        $result = $this->client->account->clearXIdentity();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountClearXIdentityResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->account->retrieve();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountGetResponse::class, $result);
    }

    #[Test]
    public function testSetXUsername(): void
    {
        $result = $this->client->account->setXUsername(username: 'elonmusk');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountSetXUsernameResponse::class, $result);
    }

    #[Test]
    public function testSetXUsernameWithOptionalParams(): void
    {
        $result = $this->client->account->setXUsername(username: 'elonmusk');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountSetXUsernameResponse::class, $result);
    }

    #[Test]
    public function testUpdateLocale(): void
    {
        $result = $this->client->account->updateLocale(locale: 'en');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountUpdateLocaleResponse::class, $result);
    }

    #[Test]
    public function testUpdateLocaleWithOptionalParams(): void
    {
        $result = $this->client->account->updateLocale(locale: 'en');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AccountUpdateLocaleResponse::class, $result);
    }
}

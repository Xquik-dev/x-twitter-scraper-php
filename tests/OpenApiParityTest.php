<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use XTwitterScraper\Account\AccountGetResponse\MonitorBilling;
use XTwitterScraper\Account\AccountGetResponse\MonitorBilling\CreditsPerMonitorHour;
use XTwitterScraper\Activity\ActivityListParams;
use XTwitterScraper\Activity\ActivityListParams\Format as ActivityFormat;
use XTwitterScraper\AuditedFollower;
use XTwitterScraper\AuditedFollower\UnknownCounts as AuditedFollowerUnknownCounts;
use XTwitterScraper\Client;
use XTwitterScraper\CommunityAnalyticsMetric;
use XTwitterScraper\Core\Conversion;
use XTwitterScraper\Credits\CreditGetTopupStatusResponse;
use XTwitterScraper\Credits\CreditTopupBalanceResponse;
use XTwitterScraper\Credits\CreditTopupBalanceResponse\Status as TopupStatus;
use XTwitterScraper\Draws\DrawExportParams;
use XTwitterScraper\Draws\DrawExportParams\Format as DrawExportFormat;
use XTwitterScraper\Error;
use XTwitterScraper\Error\Error\LegacyErrorCode;
use XTwitterScraper\Error\Error\StructuredError;
use XTwitterScraper\Error\Error\StructuredError\Code as StructuredErrorCode;
use XTwitterScraper\Extractions\ExtractionExportResultsParams;
use XTwitterScraper\Extractions\ExtractionExportResultsParams\Format as ExtractionExportFormat;
use XTwitterScraper\FollowerAudit\Signals;
use XTwitterScraper\FollowerAudit\Signals\UnknownCounts as SignalUnknownCounts;
use XTwitterScraper\PaginatedTweets;
use XTwitterScraper\PostEngagementMetrics;
use XTwitterScraper\SearchTweet;
use XTwitterScraper\TweetInsights;
use XTwitterScraper\UserAffiliateLabel;
use XTwitterScraper\UserProfile;
use XTwitterScraper\X\Accounts\AccountReauthParams;
use XTwitterScraper\XWriteActionBilling;
use XTwitterScraper\XWriteActionTarget;

/**
 * @internal
 */
final class OpenApiParityTest extends TestCase
{
    private MockClient $transporter;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->transporter = new MockClient;
        $this->client = new Client(
            apiKey: 'My API Key',
            baseUrl: 'http://127.0.0.1:4010',
            requestOptions: ['transporter' => $this->transporter],
        );
    }

    #[Test]
    public function testClearXIdentitySendsDeleteRequest(): void
    {
        $this->respond(['success' => true]);

        $response = $this->client->account->clearXIdentity();

        $this->assertTrue($response->success);
        $request = $this->lastRequest();
        $this->assertSame('DELETE', $request->getMethod());
        $this->assertSame('/account/x-identity', $request->getUri()->getPath());
    }

    #[Test]
    public function testReauthSendsManualUnlockConfirmed(): void
    {
        $this->respond([
            'id' => 'xacct_1',
            'createdAt' => '2026-07-31T12:00:00Z',
            'health' => 'healthy',
            'status' => 'active',
            'xUserId' => '1234567890',
            'xUsername' => 'test_account',
        ]);

        $this->client->x->accounts->reauth(
            'xacct_1',
            password: 'secret',
            manualUnlockConfirmed: true,
        );

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/x/accounts/xacct_1/reauth', $request->getUri()->getPath());
        $this->assertStringContainsString('"manual_unlock_confirmed":true', (string) $request->getBody());
    }

    #[Test]
    public function testMonitorBillingIncludesCreditsPerMonitorHour(): void
    {
        $rates = CreditsPerMonitorHour::with(account: '40', keyword: '60', post: '40');
        $billing = MonitorBilling::with(
            activeDailyEstimate: '3360',
            activeHourlyBurn: '140',
            creditsPerActiveMonitorDay: '1440',
            creditsPerActiveMonitorHour: '60',
            eventsIncluded: true,
            instantCheckIntervalSeconds: 1,
            unlimitedSlots: true,
            creditsPerMonitorHour: $rates,
        );

        $this->assertSame('40', $billing->creditsPerMonitorHour?->account);
        $this->assertSame('60', $billing->creditsPerMonitorHour?->keyword);
        $this->assertSame('40', $billing->creditsPerMonitorHour?->post);
    }

    #[Test]
    public function testTopupResponsesCarryRecoveryAndPollingFields(): void
    {
        $topup = CreditTopupBalanceResponse::with(
            redirectURL: 'https://xquik.com/api/v1/credits/topup/redirect?session_id=cs_1',
            url: 'https://xquik.com/api/v1/credits/topup/redirect?session_id=cs_1',
            statusURL: 'https://xquik.com/api/v1/credits/topup/status?session_id=cs_1',
            status: TopupStatus::PROCESSING,
            pollAfterSeconds: 2,
            maxPollAttempts: 5,
            grantVisible: false,
        );
        $status = CreditGetTopupStatusResponse::with(
            status: 'paid',
            pollAfterSeconds: null,
            maxPollAttempts: 0,
            grantVisible: true,
        );

        $this->assertSame('processing', $topup->status);
        $this->assertSame(2, $topup->pollAfterSeconds);
        $this->assertSame(5, $topup->maxPollAttempts);
        $this->assertFalse($topup->grantVisible);
        $this->assertNull($status->pollAfterSeconds);
        $this->assertSame(0, $status->maxPollAttempts);
        $this->assertTrue($status->grantVisible);
    }

    #[Test]
    public function testAnalyticsMetricsAcceptNullCounts(): void
    {
        $communityMetric = CommunityAnalyticsMetric::with(count: null, changePercent: 0.0);
        $metrics = PostEngagementMetrics::with(
            likes: 10.0,
            replies: null,
            reposts: 2.0,
            quotes: 0.0,
            bookmarks: null,
            views: null,
        );
        $insights = TweetInsights::with(
            tweetID: '123',
            authorID: '456',
            authorUserName: 'example',
            createdAt: null,
            ageHours: 2.5,
            metrics: $metrics,
            engagements: null,
            engagementsPerHour: null,
            engagementPerView: null,
            engagementRate: null,
            amplification: 0.2,
            conversation: null,
        );

        $this->assertNull($communityMetric->count);
        $this->assertNull($insights->engagements);
        $this->assertNull($insights->metrics->replies);
        $this->assertSame(0.0, $insights->metrics->quotes);
    }

    #[Test]
    public function testParityFieldsAndEnumsAreSupported(): void
    {
        $activityParams = ActivityListParams::with(format: ActivityFormat::HTML);
        $drawParams = DrawExportParams::with(format: DrawExportFormat::HTML);
        $extractionParams = ExtractionExportResultsParams::with(format: ExtractionExportFormat::HTML);
        $this->assertSame('html', $activityParams->format);
        $this->assertSame('html', $drawParams->format);
        $this->assertSame('html', $extractionParams->format);

        $reauth = AccountReauthParams::with(password: 'secret', manualUnlockConfirmed: true);
        $this->assertTrue($reauth->manualUnlockConfirmed);

        $page = PaginatedTweets::with(hasNextPage: true, nextCursor: 'next', tweets: [], complete: false);
        $this->assertFalse($page->complete);

        $tweet = SearchTweet::with(
            bookmarkCount: 0,
            id: '1',
            likeCount: 0,
            quoteCount: 0,
            replyCount: 0,
            retweetCount: 0,
            text: 'hi',
            viewCount: 0,
            failedFields: ['author.followers'],
            isCopy: true,
        );
        $this->assertSame(['author.followers'], $tweet->failedFields);
        $this->assertTrue($tweet->isCopy);

        $profile = UserProfile::with(id: '1', name: 'A', username: 'a', failedFields: ['createdAt']);
        $this->assertSame(['createdAt'], $profile->failedFields);

        $billing = XWriteActionBilling::with('settled', true, '10', '10', signInCredits: '10');
        $this->assertSame('10', $billing->signInCredits);

        $target = XWriteActionTarget::with(
            type: 'user',
            id: '1',
            affiliatesHighlightedLabel: UserAffiliateLabel::with(description: 'Example'),
            isBlueVerified: true,
            name: 'Example',
            profilePicture: 'https://pbs.twimg.com/profile_images/example.jpg',
            username: 'example',
            verifiedType: 'Business',
        );
        $this->assertSame('example', $target->username);
        $this->assertTrue($target->isBlueVerified);

        $follower = AuditedFollower::with(
            class: 'real',
            followers: 0,
            following: 1,
            id: '1',
            likes: 0,
            name: 'A',
            position: 1,
            posts: 1,
            score: 80,
            signals: [],
            userName: 'a',
            unknownCounts: [AuditedFollowerUnknownCounts::LIKES],
        );
        $signal = Signals::with(
            count: 0,
            id: 'low_likes',
            percent: 0.0,
            points: 0,
            unknownCounts: [SignalUnknownCounts::LISTED],
        );
        $this->assertStringContainsString('"unknownCounts":["likes"]', json_encode($follower, JSON_THROW_ON_ERROR));
        $this->assertStringContainsString('"unknownCounts":["listed"]', json_encode($signal, JSON_THROW_ON_ERROR));

        $coercedFollower = Conversion::coerce(AuditedFollower::class, value: [
            'class' => 'real',
            'followers' => 0,
            'following' => 1,
            'id' => '1',
            'likes' => 0,
            'name' => 'A',
            'position' => 1,
            'posts' => 1,
            'score' => 80,
            'signals' => [],
            'userName' => 'a',
            'unknownCounts' => ['likes'],
        ]);
        $this->assertInstanceOf(AuditedFollower::class, $coercedFollower);
        $this->assertSame(['likes'], $coercedFollower->unknownCounts);

        $error = StructuredError::with(
            code: StructuredErrorCode::X_NO_FREE_CONNECTION,
            message: 'No connection free.',
            type: 'api_error',
            retryAfter: 60,
        );
        $this->assertSame(60, $error->retryAfter);

        foreach ([
            LegacyErrorCode::WINDOW_UNREAD,
            LegacyErrorCode::X_DM_ENCRYPTION_REQUIRED,
            LegacyErrorCode::X_DM_PASSCODE_REQUIRED,
            LegacyErrorCode::X_NO_FREE_CONNECTION,
        ] as $legacyCode) {
            $parsed = Conversion::coerce(Error::class, value: ['error' => $legacyCode->value]);
            $this->assertInstanceOf(Error::class, $parsed);
            $this->assertSame($legacyCode->value, $parsed->error);
        }
    }

    /**
     * @param array<string,mixed> $body
     */
    private function respond(array $body): void
    {
        $factory = Psr17FactoryDiscovery::findResponseFactory();
        $stream = Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode($body, JSON_THROW_ON_ERROR));
        $this->transporter->addResponse(
            $factory->createResponse(200)->withHeader('Content-Type', 'application/json')->withBody($stream)
        );
    }

    private function lastRequest(): RequestInterface
    {
        $requests = $this->transporter->getRequests();
        $this->assertNotEmpty($requests);

        return $requests[array_key_last($requests)];
    }
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

namespace Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use XTwitterScraper\ActivityLogRow;
use XTwitterScraper\Client;
use XTwitterScraper\Core\Conversion;
use XTwitterScraper\Drafts\Draft;
use XTwitterScraper\Error;
use XTwitterScraper\Error\Error\StructuredError;
use XTwitterScraper\Error\Error\StructuredError\Code;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;
use XTwitterScraper\PostEventType;
use XTwitterScraper\X\AccountConnectionAttempts\AccountConnectionAttemptGetResponse\XAccountConnectionAttemptFailed;
use XTwitterScraper\X\AccountConnectionAttempts\AccountConnectionAttemptGetResponse\XAccountConnectionAttemptSuccess;
use XTwitterScraper\X\AccountConnectionAttempts\AccountConnectionAttemptGetResponse\XAccountConnectionChallenge as AttemptChallenge;
use XTwitterScraper\X\AccountConnectionLinks\AccountConnectionLinkListParams;
use XTwitterScraper\X\AccountConnectionLinks\AccountConnectionLinkNewResponse;
use XTwitterScraper\X\AccountConnectionLinks\XAccountConnectionLink;
use XTwitterScraper\X\Accounts\AccountNewResponse\XAccountConnectionAttemptPending;
use XTwitterScraper\X\Accounts\AccountNewResponse\XAccountConnectionChallenge;
use XTwitterScraper\X\Accounts\AccountReauthResponse;
use XTwitterScraper\X\Users\UserRetrieveMentionsParams;
use XTwitterScraper\X\Users\UserRetrieveMentionsParams\OwnThreads;

/**
 * @internal
 */
final class ApiCatchUpTest extends TestCase
{
    private const CONNECT_LINK = [
        'object' => 'x_account_connection_link',
        'id' => 'xlink_AAAAAAAAAAAAAAAA',
        'purpose' => 'connect',
        'status' => 'pending',
        'reference' => 'user-42',
        'returnUrl' => 'https://example.com/connected',
        'accountId' => null,
        'xUserId' => null,
        'xUsername' => null,
        'health' => null,
        'failure' => null,
        'createdAt' => '2025-01-15T12:00:00Z',
        'expiresAt' => '2025-01-15T12:30:00Z',
        'completedAt' => null,
    ];

    private const PENDING_ATTEMPT = '{"object":"x_account_connection_attempt","id":"xatt_0123456789abcdef0123456789abcdef","status":"pending","pollAfterMs":1000}';

    private MockClient $transporter;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->transporter = new MockClient;
        $this->client = new Client(
            apiKey: 'My API Key',
            bearerToken: 'My Bearer Token',
            baseUrl: 'http://127.0.0.1:4010',
            requestOptions: ['transporter' => $this->transporter],
        );
    }

    #[Test]
    public function testAPathWithTwoValuesFillsBothInOrder(): void
    {
        $this->respond('application/json', '{}');

        $this->client->x->sports->retrieveRoster('nfl', 'game 1');

        $this->assertStringEndsWith('/x/sports/nfl/games/game%201/roster', $this->lastRequest()->getUri()->getPath());
    }

    #[Test]
    public function testAListThatTookNoArgumentsSendsItsNewQuery(): void
    {
        $this->respond('application/json', '{}');

        $this->client->monitors->list(limit: 5, cursor: 'next');

        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame(['limit' => '5', 'cursor' => 'next'], $query);
    }

    #[Test]
    public function testAnEmptyBulkRetrySendsNoBody(): void
    {
        $this->respond('application/json', '{}');

        $this->client->x->accounts->bulkRetry();

        $this->assertSame('', (string) $this->lastRequest()->getBody());
    }

    #[Test]
    public function testABulkRetrySendsTheAccountIDsUnderTheirAPIName(): void
    {
        $this->respond('application/json', '{}');

        $this->client->x->accounts->bulkRetry(accountIDs: ['1']);

        $this->assertSame('{"accountIds":["1"]}', (string) $this->lastRequest()->getBody());
    }

    #[Test]
    public function testANewBodyFieldTravelsBesideTheDryRunQuery(): void
    {
        $this->respond('application/json', '{}');

        $this->client->extractions->run(toolType: 'user_affiliates', dryRun: true, enrichProfiles: true);

        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame(['dry_run' => 'true'], $query);
        $body = json_decode((string) $this->lastRequest()->getBody(), true);
        $this->assertIsArray($body);
        $this->assertTrue($body['enrichProfiles']);
        $this->assertArrayNotHasKey('dryRun', $body);
    }

    #[Test]
    public function testAnEventStreamAsksForServerSentEventsAndKeepsTheBodyReadable(): void
    {
        $this->respond('text/event-stream', "event: tweet.new\ndata: {}\n\n");

        $response = $this->client->events->stream();

        $this->assertSame('text/event-stream', $this->lastRequest()->getHeaderLine('Accept'));
        $this->assertStringContainsString('event: tweet.new', (string) $response->getBody());
    }

    #[Test]
    public function testANewListOperationParsesEachRow(): void
    {
        $this->respond('application/json', '[{"id":"1"}]');

        $rows = $this->client->activity->list();

        $this->assertCount(1, $rows);
        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ActivityLogRow::class, $rows[0]);
    }

    #[Test]
    public function testAConnectLinkSendsItsOptionsUnderTheirAPINames(): void
    {
        $this->respond(
            'application/json',
            json_encode(self::CONNECT_LINK + ['url' => 'https://example.com/connect#token'], JSON_THROW_ON_ERROR),
        );

        $link = $this->client->x->accountConnectionLinks->create(
            accountID: '42',
            reference: 'user-42',
            returnURL: 'https://example.com/connected',
        );

        $this->assertSame('POST', $this->lastRequest()->getMethod());
        $this->assertStringEndsWith('/x/account-connection-links', $this->lastRequest()->getUri()->getPath());
        $this->assertEquals(
            ['accountId' => '42', 'reference' => 'user-42', 'returnUrl' => 'https://example.com/connected'],
            json_decode((string) $this->lastRequest()->getBody(), true),
        );
        $this->assertSame('https://example.com/connect#token', $link->url);
    }

    #[Test]
    public function testAConnectLinkIsReadByItsID(): void
    {
        $this->respond('application/json', json_encode(self::CONNECT_LINK, JSON_THROW_ON_ERROR));

        $link = $this->client->x->accountConnectionLinks->retrieve('xlink_AAAAAAAAAAAAAAAA');

        $this->assertSame('GET', $this->lastRequest()->getMethod());
        $this->assertStringEndsWith(
            '/x/account-connection-links/xlink_AAAAAAAAAAAAAAAA',
            $this->lastRequest()->getUri()->getPath(),
        );
        $this->assertSame('user-42', $link->reference);
        $this->assertNull($link->accountID);
    }

    #[Test]
    public function testAConnectLinkIsRevokedByItsID(): void
    {
        $this->respond('application/json', '{"success":true}');

        $result = $this->client->x->accountConnectionLinks->delete('xlink_AAAAAAAAAAAAAAAA');

        $this->assertSame('DELETE', $this->lastRequest()->getMethod());
        $this->assertStringEndsWith(
            '/x/account-connection-links/xlink_AAAAAAAAAAAAAAAA',
            $this->lastRequest()->getUri()->getPath(),
        );
        $this->assertTrue($result->success);
    }

    #[Test]
    public function testConnectLinksAreListedNewestFirstWithLimitAndCursor(): void
    {
        $keyLink = ['apiKeyId' => '17'] + self::CONNECT_LINK;
        $dashboardLink = ['id' => 'xlink_BBBBBBBBBBBBBBBB', 'purpose' => 'reconnect', 'accountId' => '42', 'apiKeyId' => null] + self::CONNECT_LINK;
        $this->respond(
            'application/json',
            json_encode(
                ['links' => [$keyLink, $dashboardLink], 'hasMore' => true, 'nextCursor' => 'abc123'],
                JSON_THROW_ON_ERROR,
            ),
        );

        $page = $this->client->x->accountConnectionLinks->list(limit: 2, cursor: 'prev');

        $this->assertSame('GET', $this->lastRequest()->getMethod());
        $this->assertStringEndsWith('/x/account-connection-links', $this->lastRequest()->getUri()->getPath());
        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame(['limit' => '2', 'cursor' => 'prev'], $query);
        $this->assertTrue($page->hasMore);
        $this->assertSame('abc123', $page->nextCursor);
        $this->assertCount(2, $page->links);
        $this->assertSame('xlink_AAAAAAAAAAAAAAAA', $page->links[0]->id);
        $this->assertSame('17', $page->links[0]->apiKeyID);
        $this->assertSame('42', $page->links[1]->accountID);
        $this->assertNull($page->links[1]->apiKeyID);
    }

    #[Test]
    public function testTheLastPageOfConnectLinksSendsNoQueryAndHasNoCursor(): void
    {
        $this->respond('application/json', '{"links":[],"hasMore":false}');

        $page = $this->client->x->accountConnectionLinks->list();

        $this->assertSame('', $this->lastRequest()->getUri()->getQuery());
        $this->assertSame([], $page->links);
        $this->assertFalse($page->hasMore);
        $this->assertNull($page->nextCursor);
    }

    #[Test]
    public function testTheRawConnectLinkListTakesItsParams(): void
    {
        $this->respond('application/json', '{"links":[],"hasMore":false}');

        $response = $this->client->x->accountConnectionLinks->raw->list(
            AccountConnectionLinkListParams::with(limit: 1, cursor: 'prev'),
        );

        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame(['limit' => '1', 'cursor' => 'prev'], $query);
        $this->assertFalse($response->parse()->hasMore);
    }

    #[Test]
    public function testANewConnectLinkNamesTheKeyThatMadeIt(): void
    {
        $this->respond(
            'application/json',
            json_encode(self::CONNECT_LINK + ['apiKeyId' => '17', 'url' => 'https://example.com/connect#token'], JSON_THROW_ON_ERROR),
        );

        $link = $this->client->x->accountConnectionLinks->create();

        $this->assertSame('17', $link->apiKeyID);
    }

    #[Test]
    public function testALinkADashboardSessionMadeReadsANullKey(): void
    {
        $this->respond('application/json', json_encode(['apiKeyId' => null] + self::CONNECT_LINK, JSON_THROW_ON_ERROR));

        $link = $this->client->x->accountConnectionLinks->retrieve('xlink_AAAAAAAAAAAAAAAA');

        $this->assertNull($link->apiKeyID);
    }

    #[Test]
    public function testAConnectLinkWritesANullKeyAndBuildsWithOne(): void
    {
        $dashboard = json_decode(json_encode((new XAccountConnectionLink)->withApiKeyID(null), JSON_THROW_ON_ERROR), true);
        $this->assertIsArray($dashboard);
        $this->assertArrayHasKey('apiKeyId', $dashboard);
        $this->assertNull($dashboard['apiKeyId']);

        $link = XAccountConnectionLink::with(
            id: 'xlink_AAAAAAAAAAAAAAAA',
            accountID: null,
            completedAt: null,
            createdAt: new \DateTimeImmutable('2025-01-15T12:00:00Z'),
            expiresAt: new \DateTimeImmutable('2025-01-15T12:30:00Z'),
            failure: null,
            health: null,
            purpose: 'connect',
            reference: null,
            returnURL: null,
            status: 'pending',
            xUserID: null,
            xUsername: null,
            apiKeyID: '17',
        );
        $created = AccountConnectionLinkNewResponse::with(
            id: 'xlink_AAAAAAAAAAAAAAAA',
            accountID: null,
            completedAt: null,
            createdAt: new \DateTimeImmutable('2025-01-15T12:00:00Z'),
            expiresAt: new \DateTimeImmutable('2025-01-15T12:30:00Z'),
            failure: null,
            health: null,
            purpose: 'connect',
            reference: null,
            returnURL: null,
            status: 'pending',
            url: 'https://example.com/connect#token',
            xUserID: null,
            xUsername: null,
            apiKeyID: '17',
        );

        $this->assertSame('17', $link->apiKeyID);
        $this->assertSame('17', $created->apiKeyID);
        $this->assertSame('18', $created->withApiKeyID('18')->apiKeyID);
        $this->assertSame('17', $created->apiKeyID);
    }

    #[Test]
    public function testAnAccountSendsItsConnectionAttemptID(): void
    {
        $this->respond('application/json', self::PENDING_ATTEMPT);

        $answer = $this->client->x->accounts->create(
            email: 'account@example.invalid',
            password: '<ACCOUNT_PASSWORD>',
            totpSecret: '<TOTP_SECRET>',
            username: 'your_x_username',
            connectionAttemptID: 'xatt_0123456789abcdef0123456789abcdef',
        );

        $body = json_decode((string) $this->lastRequest()->getBody(), true);
        $this->assertIsArray($body);
        $this->assertSame('xatt_0123456789abcdef0123456789abcdef', $body['connection_attempt_id']);
        $this->assertInstanceOf(XAccountConnectionAttemptPending::class, $answer);
    }

    #[Test]
    public function testAReauthStillRunningReadsAsAPendingAttempt(): void
    {
        $this->respond('application/json', self::PENDING_ATTEMPT);

        $answer = $this->client->x->accounts->reauth(
            '42',
            password: '<ACCOUNT_PASSWORD>',
            connectionAttemptID: 'xatt_0123456789abcdef0123456789abcdef',
        );

        $this->assertEquals(
            ['password' => '<ACCOUNT_PASSWORD>', 'connection_attempt_id' => 'xatt_0123456789abcdef0123456789abcdef'],
            json_decode((string) $this->lastRequest()->getBody(), true),
        );
        $this->assertInstanceOf(XAccountConnectionAttemptPending::class, $answer);
        $this->assertSame(1000, $answer->pollAfterMs);
    }

    #[Test]
    public function testAFinishedReauthStillReadsAsTheAccount(): void
    {
        $this->respond(
            'application/json',
            '{"id":"42","createdAt":"2025-01-15T12:00:00Z","health":"healthy","status":"active","xUserId":"1234567890","xUsername":"test_account"}',
        );

        $answer = $this->client->x->accounts->reauth('42', password: '<ACCOUNT_PASSWORD>');

        $this->assertInstanceOf(AccountReauthResponse::class, $answer);
        $this->assertSame('test_account', $answer->xUsername);
    }

    #[Test]
    public function testAFinishedAttemptNamesTheConnectedAccount(): void
    {
        $this->respond(
            'application/json',
            '{"object":"x_account_connection_attempt","id":"xatt_0123456789abcdef0123456789abcdef","status":"success","accountId":"42"}',
        );

        $attempt = $this->client->x->accountConnectionAttempts->retrieve('xatt_0123456789abcdef0123456789abcdef');

        $this->assertInstanceOf(XAccountConnectionAttemptSuccess::class, $attempt);
        $this->assertSame('42', $attempt->accountID);
    }

    #[Test]
    public function testAPostSendsItsMediaIDsUnderTheirAPIName(): void
    {
        $this->respond('application/json', '{}');

        $this->client->x->tweets->create(
            account: '@elonmusk',
            idempotencyKey: 'write-1',
            mediaIDs: ['2104371968258560001'],
        );

        $body = json_decode((string) $this->lastRequest()->getBody(), true);
        $this->assertIsArray($body);
        $this->assertSame(['2104371968258560001'], $body['media_ids']);
    }

    #[Test]
    public function testAMentionsReadSendsOwnThreads(): void
    {
        $this->respond('application/json', '{"tweets":[],"has_next_page":false,"next_cursor":""}');

        $this->client->x->users->retrieveMentions('44196397', replies: 'exclude', ownThreads: OwnThreads::EXCLUDE);

        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame('exclude', $query['replies'] ?? null);
        $this->assertSame('exclude', $query['ownThreads'] ?? null);

        $params = UserRetrieveMentionsParams::with(ownThreads: 'exclude');
        $this->assertSame('exclude', $params->ownThreads);
        $this->assertSame('exclude', (new UserRetrieveMentionsParams)->withOwnThreads(OwnThreads::EXCLUDE)->ownThreads);
    }

    #[Test]
    public function testADraftListKeepsTheTimeOfTheLastEdit(): void
    {
        $this->respond('application/json', '{"drafts":[{"id":"42","text":"Revised","createdAt":"2025-01-15T12:00:00Z","updatedAt":"2025-01-16T09:30:00Z"}],"hasMore":false}');
        $draft = $this->client->drafts->list()->drafts[0];
        $this->assertSame('2025-01-16T09:30:00+00:00', $draft->updatedAt->format(DATE_ATOM));
    }

    #[Test]
    public function testOlderBuildersStillSupplyTheNewResponseFields(): void
    {
        $created = new \DateTimeImmutable('2026-01-15T12:00:00Z');
        $draft = (new Draft)->withID('42')->withText('Hello')->withCreatedAt($created);
        $this->assertEquals($created, $draft->updatedAt);
        $edited = new \DateTimeImmutable('2026-01-16T12:00:00Z');
        $this->assertEquals($edited, $draft->withUpdatedAt($edited)->withCreatedAt($created)->updatedAt);

        $challenge = XAccountConnectionChallenge::with('xch_1', $created, 'Enter the code', 'sample');
        $this->assertSame('xch_1', $challenge->challengeID);
        $this->assertSame('xch_2', $challenge->withID('xch_2')->challengeID);
        $this->assertSame('xch_3', (new AttemptChallenge)->withChallengeID('xch_3')->id);
    }

    #[Test]
    public function testAPostEventFilterAndItsDetailUseTheSameEventType(): void
    {
        $event = '{"id":"42","type":"post.reply.new","monitorId":"10","monitorType":"post","postId":"20","postUrl":"https://x.com/nasa/status/20","authorId":"11348282","authorUsername":"nasa","occurredAt":"2026-12-01T10:00:00Z","data":{}}';
        $this->respond('application/json', '{"events":['.$event.'],"hasMore":false}');
        $page = $this->client->events->list(eventType: PostEventType::POST_REPLY_NEW);
        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        $this->assertSame('post.reply.new', $query['eventType']);
        $this->assertSame('post', $page->events[0]->monitorType);

        $this->respond('application/json', $event);
        $detail = $this->client->events->retrieve($page->events[0]->id);
        $this->assertSame('post.reply.new', $detail->type);
        $this->assertSame('20', $detail->postID);
        $this->assertSame('https://x.com/nasa/status/20', $detail->postUrl);
        $this->assertSame('11348282', $detail->authorID);
        $this->assertSame('nasa', $detail->authorUsername);
    }

    #[Test]
    public function testWebhooksAcceptBothAccountAndPostEvents(): void
    {
        $this->respond('application/json', '{"id":"9","eventTypes":["follower.added","post.edited"],"url":"https://example.com/events","createdAt":"2026-01-01T10:00:00Z","isActive":true}');
        $hook = $this->client->webhooks->update('9', eventTypes: [EventType::FOLLOWER_ADDED, PostEventType::POST_EDITED]);
        $this->assertJsonStringEqualsJsonString('{"eventTypes":["follower.added","post.edited"]}', (string) $this->lastRequest()->getBody());
        $this->assertSame(['follower.added', 'post.edited'], $hook->eventTypes);
    }

    #[Test]
    public function testKeywordMonitorsKeepExistingPostSelectionsAndRejectAccountChanges(): void
    {
        $this->respond('application/json', '{"id":"21","query":"space","eventTypes":["tweet.new","tweet.reply"],"isActive":true,"createdAt":"2026-01-01T10:00:00Z","nextBillingAt":"2026-01-01T11:00:00Z"}');
        $monitor = $this->client->monitors->keywords->create([EventType::TWEET_NEW, KeywordEventType::TWEET_REPLY], 'space');
        $this->assertJsonStringEqualsJsonString('{"query":"space","eventTypes":["tweet.new","tweet.reply"]}', (string) $this->lastRequest()->getBody());
        $this->assertSame(['tweet.new', 'tweet.reply'], $monitor->eventTypes);

        $this->expectException(\InvalidArgumentException::class);
        $this->client->monitors->keywords->update($monitor->id, eventTypes: [EventType::PROFILE_BIO_CHANGED]);
    }

    #[Test]
    public function testAnEmailChallengeUsesItsOwnIDForSubmission(): void
    {
        $wire = '{"object":"x_account_connection_challenge","status":"requires_email_code","id":"xch_1","challengeId":"xch_1","username":"sample","message":"Enter the code","expiresAt":"2026-12-01T10:00:00Z"}';
        $this->respond('application/json', $wire);
        $created = $this->client->x->accounts->create('account@example.invalid', '<ACCOUNT_PASSWORD>', '<TOTP_SECRET>', 'sample');
        $this->assertInstanceOf(XAccountConnectionChallenge::class, $created);
        $this->assertSame('xch_1', $created->challengeID);

        $this->respond('application/json', $wire);
        $reauth = $this->client->x->accounts->reauth('42', password: '<ACCOUNT_PASSWORD>');
        $this->assertInstanceOf(XAccountConnectionChallenge::class, $reauth);
        $this->assertSame('xch_1', $reauth->challengeID);

        $this->respond('application/json', $wire);
        $attempt = $this->client->x->accountConnectionAttempts->retrieve('xatt_1');
        $this->assertInstanceOf(AttemptChallenge::class, $attempt);
        $this->assertSame('xch_1', $attempt->challengeID);

        $this->respond('application/json', str_replace('xch_1', 'xch_2', $wire));
        $next = $this->client->x->accountConnectionChallenges->submit($attempt->challengeID, '123456');
        $this->assertStringEndsWith('/x/account-connection-challenges/xch_1/submit', $this->lastRequest()->getUri()->getPath());
        $this->assertSame('requires_email_code', $next->status);
        $this->assertSame('xch_2', $next->challengeID);
        $this->assertNull($next->xUserID);
    }

    #[Test]
    public function testAConnectionFailureCanOmitTheWait(): void
    {
        $this->respond('application/json', '{"object":"x_account_connection_attempt","status":"failed","id":"xatt_1","error":"login_cooldown","retryable":true,"retryAfterMs":300000}');
        $timed = $this->client->x->accountConnectionAttempts->retrieve('xatt_1');
        $this->assertInstanceOf(XAccountConnectionAttemptFailed::class, $timed);
        $this->assertSame(300000, $timed->retryAfterMs);

        $this->respond('application/json', '{"object":"x_account_connection_attempt","status":"failed","id":"xatt_2","error":"login_failed","retryable":false}');
        $final = $this->client->x->accountConnectionAttempts->retrieve('xatt_2');
        $this->assertInstanceOf(XAccountConnectionAttemptFailed::class, $final);
        $this->assertNull($final->retryAfterMs);
    }

    #[Test]
    public function testErrorGuidancePreservesNestedFieldsAndSkippedEntries(): void
    {
        $cursor = Conversion::coerce(Error::class, value: [
            'error' => ['code' => 'unsupported_cursor_parameter', 'type' => 'invalid_request_error', 'message' => 'Unknown parameter', 'reason' => 'offset', 'next_step' => 'Send cursor.'],
            'parameter' => 'offset',
            'required' => ['cursor'],
        ]);
        $this->assertInstanceOf(Error::class, $cursor);
        $this->assertInstanceOf(StructuredError::class, $cursor->error);
        $this->assertSame(Code::UNSUPPORTED_CURSOR_PARAMETER->value, $cursor->error->code);
        $this->assertSame('offset', $cursor->error->reason);
        $this->assertSame('Send cursor.', $cursor->error->nextStep);
        $this->assertSame('offset', $cursor->parameter);
        $this->assertSame(['cursor'], $cursor->required);

        $fields = Conversion::coerce(Error::class, value: [
            'error' => 'unknown_field',
            'allowedFields' => ['author.username'],
            'fieldErrors' => [['code' => 'unknown_field', 'field' => 'author.usrname', 'path' => 'query.fields', 'message' => 'Unknown field', 'suggestion' => 'author.username']],
        ]);
        $this->assertInstanceOf(Error::class, $fields);
        $this->assertSame(['author.username'], $fields->allowedFields);
        $this->assertSame('author.username', $fields->fieldErrors[0]->suggestion ?? null);

        $batch = Conversion::coerce(Error::class, value: ['error' => 'invalid_tweet_id', 'skipped' => [['entry' => 'x.com/nasa', 'reason' => 'Profile URL']]]);
        $this->assertInstanceOf(Error::class, $batch);
        $this->assertSame('x.com/nasa', $batch->skipped[0]->entry ?? null);
    }

    #[Test]
    public function testAPostWithoutATranslationReadsAsNull(): void
    {
        $this->respond('application/json', '{"translation":null,"message":"X returned no translation for this post."}');

        $answer = $this->client->x->tweets->translate('1234567890', language: 'en');

        $this->assertNull($answer->translation);
        $this->assertSame('X returned no translation for this post.', $answer->message);
    }

    private function respond(string $contentType, string $text): void
    {
        $factory = Psr17FactoryDiscovery::findResponseFactory();
        $stream = Psr17FactoryDiscovery::findStreamFactory()->createStream($text);
        $this->transporter->addResponse(
            $factory->createResponse(200)->withHeader('Content-Type', $contentType)->withBody($stream)
        );
    }

    private function lastRequest(): RequestInterface
    {
        $requests = $this->transporter->getRequests();
        $this->assertNotEmpty($requests);

        return $requests[array_key_last($requests)];
    }
}

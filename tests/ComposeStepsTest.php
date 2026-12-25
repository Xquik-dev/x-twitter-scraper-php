<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use XTwitterScraper\Client;
use XTwitterScraper\Compose\ComposeCreateParams;
use XTwitterScraper\Compose\ComposeCreateParams\Step;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeGenerationResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeOriginalScores;
use XTwitterScraper\Compose\ComposeNewResponse\ComposePrepareResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeRefineResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult;
use XTwitterScraper\EventType;
use XTwitterScraper\Webhooks\WebhookReplayParams\Status;

/**
 * @internal
 */
final class ComposeStepsTest extends TestCase
{
    private const SCORES = ['deberta' => 81.5, 'modernbert' => 77, 'roberta' => 90];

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

    /**
     * @param array<string, mixed> $body
     */
    #[Test]
    #[DataProvider('steps')]
    public function testEachStepSendsOnlyTheFieldsItReads(ComposeCreateParams $params, array $body): void
    {
        $this->respond(self::guidance());

        $this->client->compose->raw->create($params);

        $this->assertEquals($body, $this->body());
    }

    /**
     * @return array<string, array{ComposeCreateParams, array<string, mixed>}>
     */
    public static function steps(): array
    {
        return [
            'compose' => [
                ComposeCreateParams::with(topic: 'Rust', generate: true, candidateCount: 2, step: Step::COMPOSE),
                ['step' => 'compose', 'topic' => 'Rust', 'generate' => true, 'candidateCount' => 2],
            ],
            'generate' => [
                ComposeCreateParams::with(topic: 'Rust', step: 'generate'),
                ['step' => 'generate', 'topic' => 'Rust'],
            ],
            'refine' => [
                ComposeCreateParams::with(topic: 'Rust', goal: 'authority', tone: 'calm', step: Step::REFINE),
                ['step' => 'refine', 'topic' => 'Rust', 'goal' => 'authority', 'tone' => 'calm'],
            ],
            'score' => [
                ComposeCreateParams::with(draft: 'A draft.'),
                ['step' => 'score', 'draft' => 'A draft.'],
            ],
            'reply' => [
                ComposeCreateParams::with(targetText: 'A post.', step: Step::REPLY),
                ['step' => 'reply', 'targetText' => 'A post.'],
            ],
            'quote' => [
                ComposeCreateParams::with(tweetID: '2102882545427714266', step: Step::QUOTE),
                ['step' => 'quote', 'tweetId' => '2102882545427714266'],
            ],
            'humanize' => [
                ComposeCreateParams::with(draft: 'A draft.', step: Step::HUMANIZE),
                ['step' => 'humanize', 'draft' => 'A draft.'],
            ],
            'thread' => [
                ComposeCreateParams::with(topic: 'Rust', count: 5, step: Step::THREAD),
                ['step' => 'thread', 'topic' => 'Rust', 'count' => 5],
            ],
            'hooks' => [
                ComposeCreateParams::with(topic: 'Rust', count: 3, step: Step::HOOKS),
                ['step' => 'hooks', 'topic' => 'Rust', 'count' => 3],
            ],
        ];
    }

    #[Test]
    public function testAScoreCallByPositionStillSendsItsFields(): void
    {
        $this->respond(self::guidance());

        $this->client->compose->create('Rust', 'engagement', 'calm', 'A draft.');

        $this->assertEquals(
            ['step' => 'score', 'topic' => 'Rust', 'goal' => 'engagement', 'tone' => 'calm', 'draft' => 'A draft.'],
            $this->body(),
        );
    }

    #[Test]
    public function testAHumanizeAnswerReadsItsDraftAndTheScoresBefore(): void
    {
        $this->respond([
            'step' => 'humanize',
            'generated' => true,
            'creditsCharged' => 1,
            'before' => ['humanScore' => 12, 'detectorScores' => self::SCORES],
            'drafts' => [self::draft()],
        ]);

        $result = $this->client->compose->create(draft: 'A draft.', step: Step::HUMANIZE);

        $this->assertInstanceOf(ComposeWritingResult::class, $result);
        $this->assertSame('humanize', $result->step);
        $this->assertSame(1, $result->creditsCharged);
        $this->assertInstanceOf(ComposeOriginalScores::class, $result->before);
        $this->assertSame(12.0, $result->before->humanScore);
        $this->assertSame('A post that reads like a person wrote it.', $result->drafts[0]->text);
        $this->assertSame(88.0, $result->drafts[0]->humanScore);
        $this->assertSame(77.0, $result->drafts[0]->detectorScores->modernbert);
        $this->assertSame(96.0, $result->drafts[0]->voiceGate->score);
        $this->assertNull($result->fallbackReason);
    }

    #[Test]
    public function testAnEmptyWritingAnswerNamesItsReason(): void
    {
        $this->respond([
            'step' => 'reply',
            'generated' => false,
            'creditsCharged' => 0,
            'drafts' => [],
            'fallbackReason' => 'all_candidates_rejected',
        ]);

        $result = $this->client->compose->create(step: 'reply', targetText: 'A post.');

        $this->assertInstanceOf(ComposeWritingResult::class, $result);
        $this->assertSame([], $result->drafts);
        $this->assertSame('all_candidates_rejected', $result->fallbackReason);
    }

    #[Test]
    public function testAGenerationWithoutDraftsReadsAsAGenerationBesideItsGuidance(): void
    {
        $this->respond([
            'generated' => false,
            'creditsCharged' => 0,
            'drafts' => [],
            'fallbackReason' => 'detector_unavailable',
            ...self::preparation(),
        ]);

        $result = $this->client->compose->create(topic: 'Rust', step: Step::GENERATE);

        $this->assertInstanceOf(ComposeGenerationResult::class, $result);
        $this->assertFalse($result->generated);
        $this->assertSame([], $result->drafts);
        $this->assertSame('detector_unavailable', $result->fallbackReason);
        $this->assertSame('Answer the questions.', $result->nextStep);
    }

    #[Test]
    public function testFreeGuidanceReadsAsBefore(): void
    {
        $this->respond(self::preparation());
        $prepared = $this->client->compose->create(topic: 'Rust', step: Step::COMPOSE);
        $this->respond(self::guidance());
        $refined = $this->client->compose->create(topic: 'Rust', goal: 'authority', tone: 'calm', step: Step::REFINE);

        $this->assertInstanceOf(ComposePrepareResult::class, $prepared);
        $this->assertInstanceOf(ComposeRefineResult::class, $refined);
    }

    #[Test]
    public function testAReplaySendsItsWindowAndReadsTheQueuedCount(): void
    {
        $this->respond(['queued' => 7]);

        $result = $this->client->webhooks->replay(
            '42',
            from: new \DateTimeImmutable('2026-12-20T00:00:00Z'),
            to: new \DateTimeImmutable('2026-12-21T00:00:00Z'),
            status: Status::EXHAUSTED,
            eventTypes: [EventType::TWEET_NEW, 'post.deleted'],
        );

        $this->assertSame(7, $result->queued);
        $this->assertSame('POST', $this->lastRequest()->getMethod());
        $this->assertStringEndsWith('/webhooks/42/replay', $this->lastRequest()->getUri()->getPath());
        $this->assertEquals(
            [
                'from' => '2026-12-20T00:00:00+00:00',
                'to' => '2026-12-21T00:00:00+00:00',
                'status' => 'exhausted',
                'eventTypes' => ['tweet.new', 'post.deleted'],
            ],
            $this->body(),
        );
    }

    #[Test]
    public function testABatchNamesThePostsThatFailedAndThoseCreditsDidNotCover(): void
    {
        $this->respond([
            'tweets' => [],
            'has_next_page' => false,
            'next_cursor' => '',
            'failed_ids' => ['20'],
            'unprocessed_ids' => ['21', '22'],
        ]);

        $page = $this->client->x->tweets->list(ids: '20,21,22');

        $this->assertSame(['20'], $page->failedIDs);
        $this->assertSame(['21', '22'], $page->unprocessedIDs);
    }

    /**
     * @return array<string, mixed>
     */
    private static function draft(): array
    {
        return [
            'text' => 'A post that reads like a person wrote it.',
            'humanScore' => 88,
            'detectorScores' => self::SCORES,
            'voiceGate' => ['passed' => true, 'score' => 96],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function guidance(): array
    {
        return [
            'compositionGuidance' => [],
            'examplePatterns' => [],
            'intentUrl' => 'https://x.com/intent/post',
            'nextStep' => 'Review the draft.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function preparation(): array
    {
        return [
            'contentRules' => [['rule' => 'Replies count.']],
            'engagementMultipliers' => [['action' => 'Reply', 'multiplier' => 'Source default. Production value can vary.']],
            'engagementVelocity' => 'No published decay.',
            'followUpQuestions' => ['Who reads it?'],
            'intentUrl' => 'https://x.com/intent/post',
            'nextStep' => 'Answer the questions.',
            'radarRecommendations' => [],
            'scorerWeights' => [['context' => 'Positive signal.', 'signal' => 'reply', 'weight' => null]],
            'source' => 'xai-org/x-algorithm',
            'topPenalties' => ['Report'],
        ];
    }

    /**
     * @param array<string, mixed> $body
     */
    private function respond(array $body): void
    {
        $this->transporter->addResponse(
            Psr17FactoryDiscovery::findResponseFactory()
                ->createResponse(200)
                ->withHeader('Content-Type', 'application/json')
                ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode($body, JSON_THROW_ON_ERROR)))
        );
    }

    private function lastRequest(): RequestInterface
    {
        $request = $this->transporter->getLastRequest();
        $this->assertInstanceOf(RequestInterface::class, $request);

        return $request;
    }

    private function body(): mixed
    {
        return json_decode((string) $this->lastRequest()->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }
}

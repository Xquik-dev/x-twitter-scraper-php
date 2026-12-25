<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services;

use XTwitterScraper\Client;
use XTwitterScraper\Compose\ComposeCreateParams\Goal;
use XTwitterScraper\Compose\ComposeCreateParams\MediaType;
use XTwitterScraper\Compose\ComposeCreateParams\Step;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeGenerationResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposePrepareResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeRefineResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeScoreResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\Core\Util;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\ComposeContract;

/**
 * AI tweet composition, drafts, writing styles, and radar.
 *
 * @phpstan-import-type RequestOpts from \XTwitterScraper\RequestOptions
 */
final class ComposeService implements ComposeContract
{
    /**
     * @api
     */
    public ComposeRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ComposeRawService($client);
    }

    /**
     * @api
     *
     * Uses xai-org/x-algorithm facts to compose and refine text. The score step checks text. It never predicts reach or engagement. Use reply or quote with targetText or a saved tweetId. Compose checks your gallery & monitor events first and never fetches from X. Use humanize to rewrite a draft. Use thread for 2 to 7 posts or hooks for 3 to 5 openings. Set generate to true on compose or refine to request drafts. Otherwise they return free guidance. Each post must pass the voice check. It must also score at least 55 of 100 on all 3 detectors & combined. Compose, generate & refine drop failing drafts and return the rest. Reply, quote, humanize, thread and hooks return every post or none. A request costs 1 credit if you receive any drafts. If no draft passes or the service fails, drafts is empty & free.
     *
     * @param string|null $topic Send the subject for the post. The `compose`, `generate`, `refine`, `thread`, and `hooks` steps require `topic`.
     * @param Goal|value-of<Goal>|null $goal Set the editorial goal for the guidance. The `refine` step requires `goal`.
     * @param string|null $tone Specify the tone for the post. The `refine` step requires `tone`.
     * @param string|null $draft Send the full post text. The `score` and `humanize` steps require `draft`.
     * @param Step|value-of<Step> $step Choose the step to run: `compose`, `generate`, `refine`, `score`, `reply`, `quote`, `humanize`, `thread`, or `hooks`. The default is `score`.
     * @param string $styleUsername username from a style analysis saved to this account
     * @param string $additionalContext audience, constraints, sources, or other writing context
     * @param string $callToAction specific action the draft should request
     * @param MediaType|value-of<MediaType> $mediaType planned media type
     * @param bool|null $hasLink Accepted for backward compatibility. No guidance uses it.
     * @param bool $hasMedia Accepted for backward compatibility. Text checks ignore this field.
     * @param RequestOpts|null $requestOptions
     * @param bool|null $generate With `compose` or `refine`, pass `true` to ask for drafts, or pass `false` or omit `generate` for free guidance. The `generate` step always asks for drafts.
     * @param int|null $candidateCount Set the maximum number of drafts that `compose`, `generate`, and `refine` return, from 1 to 8, with an API default of 4. The API leaves out drafts that fail a check.
     * @param string|null $targetText Send the text of the post to answer or quote, up to 1,000 characters. The `reply` and `quote` steps require `targetText` or `tweetID`, not both.
     * @param string|null $tweetID Pass the ID of a post in your gallery or monitor events for `reply` or `quote`, and omit `targetText`. For other posts, send the text in `targetText`.
     * @param int|null $count Request 2 to 7 posts for `thread`, or 3 to 5 openings for `hooks`. The API default is 3 for both.
     *
     * @throws APIException
     */
    public function create(
        ?string $topic = null,
        Goal|string|null $goal = null,
        ?string $tone = null,
        ?string $draft = null,
        Step|string $step = 'score',
        ?string $styleUsername = null,
        ?string $additionalContext = null,
        ?string $callToAction = null,
        MediaType|string|null $mediaType = null,
        ?bool $hasLink = null,
        ?bool $hasMedia = null,
        RequestOptions|array|null $requestOptions = null,
        ?bool $generate = null,
        ?int $candidateCount = null,
        ?string $targetText = null,
        ?string $tweetID = null,
        ?int $count = null,
    ): ComposeWritingResult|ComposeGenerationResult|ComposePrepareResult|ComposeRefineResult|ComposeScoreResult {
        $params = Util::removeNulls(
            [
                'step' => $step,
                'topic' => $topic,
                'goal' => $goal,
                'styleUsername' => $styleUsername,
                'tone' => $tone,
                'additionalContext' => $additionalContext,
                'callToAction' => $callToAction,
                'mediaType' => $mediaType,
                'draft' => $draft,
                'hasLink' => $hasLink,
                'hasMedia' => $hasMedia,
                'generate' => $generate,
                'candidateCount' => $candidateCount,
                'targetText' => $targetText,
                'tweetID' => $tweetID,
                'count' => $count,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}

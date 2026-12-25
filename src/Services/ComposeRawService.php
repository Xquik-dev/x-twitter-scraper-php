<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services;

use XTwitterScraper\Client;
use XTwitterScraper\Compose\ComposeCreateParams;
use XTwitterScraper\Compose\ComposeCreateParams\Goal;
use XTwitterScraper\Compose\ComposeCreateParams\MediaType;
use XTwitterScraper\Compose\ComposeCreateParams\Step;
use XTwitterScraper\Compose\ComposeNewResponse;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeGenerationResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposePrepareResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeRefineResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeScoreResult;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult;
use XTwitterScraper\Core\Contracts\BaseResponse;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\ComposeRawContract;

/**
 * AI tweet composition, drafts, writing styles, and radar.
 *
 * @phpstan-import-type RequestOpts from \XTwitterScraper\RequestOptions
 */
final class ComposeRawService implements ComposeRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Uses xai-org/x-algorithm facts to compose and refine text. The score step checks text. It never predicts reach or engagement. Use reply or quote with targetText or a saved tweetId. Compose checks your gallery & monitor events first and never fetches from X. Use humanize to rewrite a draft. Use thread for 2 to 7 posts or hooks for 3 to 5 openings. Set generate to true on compose or refine to request drafts. Otherwise they return free guidance. Each post must pass the voice check. It must also score at least 55 of 100 on all 3 detectors & combined. Compose, generate & refine drop failing drafts and return the rest. Reply, quote, humanize, thread and hooks return every post or none. A request costs 1 credit if you receive any drafts. If no draft passes or the service fails, drafts is empty & free.
     *
     * @param array{
     *   step?: Step|value-of<Step>,
     *   topic?: string,
     *   goal?: Goal|value-of<Goal>,
     *   styleUsername?: string,
     *   tone?: string,
     *   additionalContext?: string,
     *   callToAction?: string,
     *   mediaType?: MediaType|value-of<MediaType>,
     *   draft?: string,
     *   hasLink?: bool,
     *   hasMedia?: bool,
     *   generate?: bool,
     *   candidateCount?: int,
     *   targetText?: string,
     *   tweetID?: string,
     *   count?: int,
     * }|ComposeCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ComposeWritingResult|ComposeGenerationResult|ComposePrepareResult|ComposeRefineResult|ComposeScoreResult,>
     *
     * @throws APIException
     */
    public function create(
        array|ComposeCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ComposeCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'compose',
            body: (object) $parsed,
            options: $options,
            convert: ComposeNewResponse::class,
        );
    }
}

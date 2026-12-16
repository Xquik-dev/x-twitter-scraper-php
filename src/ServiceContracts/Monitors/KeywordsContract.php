<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\ServiceContracts\Monitors;

use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;
use XTwitterScraper\Monitors\Keywords\KeywordDeactivateResponse;
use XTwitterScraper\Monitors\Keywords\KeywordGetResponse;
use XTwitterScraper\Monitors\Keywords\KeywordListResponse;
use XTwitterScraper\Monitors\Keywords\KeywordNewResponse;
use XTwitterScraper\Monitors\Keywords\KeywordUpdateResponse;
use XTwitterScraper\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from RequestOptions
 */
interface KeywordsContract
{
    /**
     * @api
     *
     * @param list<KeywordEventType|EventType|value-of<KeywordEventType>> $eventTypes array of event types to subscribe to
     * @param string $query X search query to monitor. Whitespace is normalized.
     * @param RequestOpts|null $requestOptions
     * @param string|null $name Your own label for the keyword monitor. Its events carry it as monitorName.
     *
     * @throws APIException
     */
    public function create(
        array $eventTypes,
        string $query,
        RequestOptions|array|null $requestOptions = null,
        ?string $name = null,
    ): KeywordNewResponse;

    /**
     * @api
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): KeywordGetResponse;

    /**
     * @api
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param list<KeywordEventType|EventType|value-of<KeywordEventType>> $eventTypes array of event types to subscribe to
     * @param RequestOpts|null $requestOptions
     * @param string|null $name New label for the keyword monitor. Send null to remove it.
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?array $eventTypes = null,
        ?bool $isActive = null,
        RequestOptions|array|null $requestOptions = null,
        ?string $name = null,
    ): KeywordUpdateResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     * @param int|null $limit Maximum items per page, from 1 to 10,000. Default 200. Pass nextCursor as cursor for the next page.
     * @param string|null $cursor Previous nextCursor. The after alias also works. Offset pagination is not supported.
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null,
        ?int $limit = null,
        ?string $cursor = null
    ): KeywordListResponse;

    /**
     * @api
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): KeywordDeactivateResponse;
}

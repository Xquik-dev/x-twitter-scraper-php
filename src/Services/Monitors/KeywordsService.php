<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services\Monitors;

use XTwitterScraper\Client;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\Core\Util;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;
use XTwitterScraper\Monitors\Keywords\KeywordDeactivateResponse;
use XTwitterScraper\Monitors\Keywords\KeywordGetResponse;
use XTwitterScraper\Monitors\Keywords\KeywordListResponse;
use XTwitterScraper\Monitors\Keywords\KeywordNewResponse;
use XTwitterScraper\Monitors\Keywords\KeywordUpdateResponse;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\Monitors\KeywordsContract;

/**
 * X keyword monitoring.
 *
 * @phpstan-import-type RequestOpts from RequestOptions
 */
final class KeywordsService implements KeywordsContract
{
    /**
     * @api
     */
    public KeywordsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new KeywordsRawService($client);
    }

    /**
     * @api
     *
     * Creates a keyword monitor. Keyword monitors are unlimited. Active keyword monitors can take an hour or more between checks and cost 60 credits per hour. Events and webhook deliveries are included. Creation requires available credits for the first hourly charge.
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
    ): KeywordNewResponse {
        $params = Util::removeNulls(
            ['name' => $name, 'eventTypes' => $eventTypes, 'query' => $query]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get keyword monitor
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): KeywordGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update keyword monitor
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
    ): KeywordUpdateResponse {
        $params = Util::removeNulls(
            ['name' => $name, 'eventTypes' => $eventTypes, 'isActive' => $isActive]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List keyword monitors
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
    ): KeywordListResponse {
        $params = Util::removeNulls(
            [
                'limit' => $limit,
                'cursor' => $cursor,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete keyword monitor
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): KeywordDeactivateResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deactivate($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}

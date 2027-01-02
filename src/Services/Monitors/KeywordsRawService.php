<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services\Monitors;

use XTwitterScraper\Client;
use XTwitterScraper\Core\Contracts\BaseResponse;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;
use XTwitterScraper\Monitors\Keywords\KeywordCreateParams;
use XTwitterScraper\Monitors\Keywords\KeywordDeactivateResponse;
use XTwitterScraper\Monitors\Keywords\KeywordGetResponse;
use XTwitterScraper\Monitors\Keywords\KeywordListParams;
use XTwitterScraper\Monitors\Keywords\KeywordListResponse;
use XTwitterScraper\Monitors\Keywords\KeywordNewResponse;
use XTwitterScraper\Monitors\Keywords\KeywordUpdateParams;
use XTwitterScraper\Monitors\Keywords\KeywordUpdateResponse;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\Monitors\KeywordsRawContract;

/**
 * X keyword monitoring.
 *
 * @phpstan-import-type RequestOpts from RequestOptions
 */
final class KeywordsRawService implements KeywordsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a keyword monitor. Keyword monitors are unlimited. Active keyword monitors can take an hour or more between checks and cost 60 credits per hour. Events and webhook deliveries are included. Creation requires available credits for the first hourly charge.
     *
     * @param array{
     *   eventTypes: list<KeywordEventType|EventType|value-of<KeywordEventType>>, query: string
     * }|KeywordCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<KeywordNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|KeywordCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = KeywordCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        self::validateEvents($parsed);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'monitors/keywords',
            body: (object) $parsed,
            options: $options,
            convert: KeywordNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Get keyword monitor
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<KeywordGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['monitors/keywords/%1$s', $id],
            options: $requestOptions,
            convert: KeywordGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Update keyword monitor
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param array{
     *   eventTypes?: list<KeywordEventType|EventType|value-of<KeywordEventType>>, isActive?: bool
     * }|KeywordUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<KeywordUpdateResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|KeywordUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = KeywordUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        self::validateEvents($parsed);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['monitors/keywords/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: KeywordUpdateResponse::class,
        );
    }

    /**
     * @api
     *
     * List keyword monitors
     *
     * @param RequestOpts|null $requestOptions
     * @param array<string,mixed>|KeywordListParams $params
     *
     * @return BaseResponse<KeywordListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null,
        array|KeywordListParams $params = []
    ): BaseResponse {
        [$parsed, $options] = KeywordListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'monitors/keywords',
            query: $parsed,
            options: $options,
            convert: KeywordListResponse::class,
        );
    }

    /**
     * @api
     *
     * Delete keyword monitor
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<KeywordDeactivateResponse>
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['monitors/keywords/%1$s', $id],
            options: $requestOptions,
            convert: KeywordDeactivateResponse::class,
        );
    }

    /** @param array<string,mixed> $params */
    private static function validateEvents(array $params): void
    {
        if (!isset($params['eventTypes'])) {
            return;
        }

        $events = $params['eventTypes'];
        if (!is_array($events) || [] === $events || count($events) > 10) {
            throw new \InvalidArgumentException('Choose 1 to 10 keyword events.');
        }

        foreach ($events as $event) {
            if (!is_string($event) || null === KeywordEventType::tryFrom($event)) {
                throw new \InvalidArgumentException('Choose a supported keyword event.');
            }
        }
    }
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services;

use XTwitterScraper\Client;
use XTwitterScraper\Core\Contracts\BaseResponse;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\EventType;
use XTwitterScraper\PostEventType;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\WebhooksRawContract;
use XTwitterScraper\Webhooks\Webhook;
use XTwitterScraper\Webhooks\WebhookCreateParams;
use XTwitterScraper\Webhooks\WebhookCreateTelegramLinkParams;
use XTwitterScraper\Webhooks\WebhookCreateTelegramLinkResponse;
use XTwitterScraper\Webhooks\WebhookDeactivateResponse;
use XTwitterScraper\Webhooks\WebhookListDeliveriesParams;
use XTwitterScraper\Webhooks\WebhookListDeliveriesResponse;
use XTwitterScraper\Webhooks\WebhookListParams;
use XTwitterScraper\Webhooks\WebhookListResponse;
use XTwitterScraper\Webhooks\WebhookNewResponse;
use XTwitterScraper\Webhooks\WebhookReplayParams;
use XTwitterScraper\Webhooks\WebhookReplayParams\Status;
use XTwitterScraper\Webhooks\WebhookReplayResponse;
use XTwitterScraper\Webhooks\WebhookResumeResponse;
use XTwitterScraper\Webhooks\WebhookTestResponse;
use XTwitterScraper\Webhooks\WebhookUpdateParams;

/**
 * Webhook endpoint management and delivery.
 *
 * @phpstan-import-type RequestOpts from RequestOptions
 */
final class WebhooksRawService implements WebhooksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create webhook
     *
     * @param array{
     *   eventTypes: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>, url: string
     * }|WebhookCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|WebhookCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'webhooks',
            body: (object) $parsed,
            options: $options,
            convert: WebhookNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Update webhook
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param array{
     *   eventTypes?: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>,
     *   isActive?: bool,
     *   url?: string,
     * }|WebhookUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Webhook>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|WebhookUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['webhooks/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: Webhook::class,
        );
    }

    /**
     * @api
     *
     * List webhooks
     *
     * @param RequestOpts|null $requestOptions
     * @param array<string,mixed>|WebhookListParams $params
     *
     * @return BaseResponse<WebhookListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null,
        array|WebhookListParams $params = []
    ): BaseResponse {
        [$parsed, $options] = WebhookListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'webhooks',
            query: $parsed,
            options: $options,
            convert: WebhookListResponse::class,
        );
    }

    /**
     * @api
     *
     * Deactivate webhook
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookDeactivateResponse>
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
            path: ['webhooks/%1$s', $id],
            options: $requestOptions,
            convert: WebhookDeactivateResponse::class,
        );
    }

    /**
     * @api
     *
     * List webhook deliveries
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     * @param array<string,mixed>|WebhookListDeliveriesParams $params
     *
     * @return BaseResponse<WebhookListDeliveriesResponse>
     *
     * @throws APIException
     */
    public function listDeliveries(
        string $id,
        RequestOptions|array|null $requestOptions = null,
        array|WebhookListDeliveriesParams $params = []
    ): BaseResponse {
        [$parsed, $options] = WebhookListDeliveriesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['webhooks/%1$s/deliveries', $id],
            query: $parsed,
            options: $options,
            convert: WebhookListDeliveriesResponse::class,
        );
    }

    /**
     * @api
     *
     * Test and resume webhook endpoint
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookResumeResponse>
     *
     * @throws APIException
     */
    public function resume(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['webhooks/%1$s/resume', $id],
            options: $requestOptions,
            convert: WebhookResumeResponse::class,
        );
    }

    /**
     * @api
     *
     * Test webhook endpoint
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookTestResponse>
     *
     * @throws APIException
     */
    public function test(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['webhooks/%1$s/test', $id],
            options: $requestOptions,
            convert: WebhookTestResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a t.me link to @XquikBot that connects a Telegram chat to the account's monitor events. Opening it & pressing Start connects the chat, which then gets each alert as a message. Alerts that wait together come as 1 digest. A busy chat gets 5 quick messages, then 1 every 30 s. Only 1 message a minute rings. The link works once, within 15 minutes. The chat appears in the webhook list with the URL `telegram:<chat ID>`, with deliveries, retries & resume as any webhook. In the chat, /stop pauses its alerts. It costs no credits.
     *
     * @param array<string,mixed>|WebhookCreateTelegramLinkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookCreateTelegramLinkResponse>
     *
     * @throws APIException
     */
    public function createTelegramLink(
        array|WebhookCreateTelegramLinkParams $params = [],
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookCreateTelegramLinkParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'webhooks/telegram',
            body: (object) $parsed,
            options: $options,
            convert: WebhookCreateTelegramLinkResponse::class,
        );
    }

    /**
     * @api
     *
     * Replay events for an active signed HTTPS webhook. Choose a window within the last 30 days. Xquik matches the original `occurredAt` time, including `from` and excluding `to`. Choose `exhausted` for deliveries that ended without success. Choose `delivered` for accepted deliveries or `all` for both. Omit `eventTypes` to include every type. Pending deliveries and scheduled retries stay unchanged. Replays use the same delivery ID and restart its attempt count. Xquik sends them oldest first at the usual rate. The signed body includes `replay: true` and the original `occurredAt`, even on retries. Check this marker before repeating an action. Replay does not extend the event's 30 days.
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param array{
     *   from: \DateTimeInterface,
     *   to: \DateTimeInterface,
     *   status: Status|value-of<Status>,
     *   eventTypes?: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>,
     * }|WebhookReplayParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookReplayResponse>
     *
     * @throws APIException
     */
    public function replay(
        string $id,
        array|WebhookReplayParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookReplayParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['webhooks/%1$s/replay', $id],
            body: (object) $parsed,
            options: $options,
            convert: WebhookReplayResponse::class,
        );
    }
}

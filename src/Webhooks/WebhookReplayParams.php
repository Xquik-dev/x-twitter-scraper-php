<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Webhooks;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\EventType;
use XTwitterScraper\PostEventType;
use XTwitterScraper\WebhookEventType;
use XTwitterScraper\Webhooks\WebhookReplayParams\Status;

/**
 * Replay events for an active signed HTTPS webhook. Choose a window within the last 30 days. Xquik matches the original `occurredAt` time, including `from` and excluding `to`. Choose `exhausted` for deliveries that ended without success. Choose `delivered` for accepted deliveries or `all` for both. Omit `eventTypes` to include every type. Pending deliveries and scheduled retries stay unchanged. Replays use the same delivery ID and restart its attempt count. Xquik sends them oldest first at the usual rate. The signed body includes `replay: true` and the original `occurredAt`, even on retries. Check this marker before repeating an action. Replay does not extend the event's 30 days.
 *
 * @see XTwitterScraper\Services\WebhooksService::replay()
 *
 * @phpstan-type WebhookReplayParamsShape = array{
 *   from: \DateTimeInterface,
 *   to: \DateTimeInterface,
 *   status: Status|value-of<Status>,
 *   eventTypes?: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>|null,
 * }
 */
final class WebhookReplayParams implements BaseModel
{
    /** @use SdkModel<WebhookReplayParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public \DateTimeInterface $from;

    #[Required]
    public \DateTimeInterface $to;

    /** @var value-of<Status> $status */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Event types to deliver, from account, keyword & post monitors.
     *
     * @var list<value-of<EventType>|value-of<PostEventType>>|null $eventTypes
     */
    #[Optional(list: WebhookEventType::class)]
    public ?array $eventTypes;

    /**
     * `new WebhookReplayParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebhookReplayParams::with(from: ..., to: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebhookReplayParams)
     *   ->withFrom(...)
     *   ->withTo(...)
     *   ->withStatus(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Status|value-of<Status> $status
     * @param list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>|null $eventTypes
     */
    public static function with(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        Status|string $status,
        ?array $eventTypes = null,
    ): self {
        $self = new self;

        $self['from'] = $from;
        $self['to'] = $to;
        $self['status'] = $status;

        null !== $eventTypes && $self['eventTypes'] = $eventTypes;

        return $self;
    }

    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }

    /**
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Event types to deliver, from account, keyword & post monitors.
     *
     * @param list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>> $eventTypes
     */
    public function withEventTypes(array $eventTypes): self
    {
        $self = clone $this;
        $self['eventTypes'] = $eventTypes;

        return $self;
    }
}

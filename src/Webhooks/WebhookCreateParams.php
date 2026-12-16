<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Webhooks;

use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\EventType;
use XTwitterScraper\PostEventType;
use XTwitterScraper\WebhookEventType;

/**
 * Create webhook.
 *
 * @see XTwitterScraper\Services\WebhooksService::create()
 *
 * @phpstan-type WebhookCreateParamsShape = array{
 *   eventTypes: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>, url: string
 * }
 */
final class WebhookCreateParams implements BaseModel
{
    /** @use SdkModel<WebhookCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Array of event types to subscribe to.
     *
     * @var list<value-of<EventType>|value-of<PostEventType>> $eventTypes
     */
    #[Required(list: WebhookEventType::class)]
    public array $eventTypes;

    /**
     * HTTPS URL.
     */
    #[Required]
    public string $url;

    /**
     * `new WebhookCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebhookCreateParams::with(eventTypes: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebhookCreateParams)->withEventTypes(...)->withURL(...)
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
     * @param list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>> $eventTypes
     */
    public static function with(array $eventTypes, string $url): self
    {
        $self = new self;

        $self['eventTypes'] = $eventTypes;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Array of event types to subscribe to.
     *
     * @param list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>> $eventTypes
     */
    public function withEventTypes(array $eventTypes): self
    {
        $self = clone $this;
        $self['eventTypes'] = $eventTypes;

        return $self;
    }

    /**
     * HTTPS URL.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}

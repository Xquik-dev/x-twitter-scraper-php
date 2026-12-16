<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Webhooks;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\EventType;
use XTwitterScraper\PostEventType;
use XTwitterScraper\WebhookEventType;

/**
 * @phpstan-type WebhookNewResponseShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   eventTypes: list<EventType|PostEventType|value-of<EventType>|value-of<PostEventType>>,
 *   secret: string,
 *   url: string,
 *   ignoredFields?: list<string>|null,
 * }
 */
final class WebhookNewResponse implements BaseModel
{
    /** @use SdkModel<WebhookNewResponseShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required]
    public \DateTimeInterface $createdAt;

    /**
     * Array of event types to subscribe to.
     *
     * @var list<value-of<EventType>|value-of<PostEventType>> $eventTypes
     */
    #[Required(list: WebhookEventType::class)]
    public array $eventTypes;

    /**
     * Plaintext HMAC signing secret returned only at creation.
     */
    #[Required]
    public string $secret;

    #[Required]
    public string $url;

    /**
     * Fields the request sent that this route does not read, in the order sent. They changed nothing. The answer leaves this out when the route read every field.
     *
     * @var list<string>|null $ignoredFields
     */
    #[Optional(list: 'string')]
    public ?array $ignoredFields;

    /**
     * `new WebhookNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebhookNewResponse::with(
     *   id: ..., createdAt: ..., eventTypes: ..., secret: ..., url: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebhookNewResponse)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withEventTypes(...)
     *   ->withSecret(...)
     *   ->withURL(...)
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
     * @param list<string>|null $ignoredFields
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        array $eventTypes,
        string $secret,
        string $url,
        ?array $ignoredFields = null
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['eventTypes'] = $eventTypes;
        $self['secret'] = $secret;
        $self['url'] = $url;

        null !== $ignoredFields && $self['ignoredFields'] = $ignoredFields;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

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
     * Plaintext HMAC signing secret returned only at creation.
     */
    public function withSecret(string $secret): self
    {
        $self = clone $this;
        $self['secret'] = $secret;

        return $self;
    }

    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Fields the request sent that this route does not read, in the order sent. They changed nothing. The answer leaves this out when the route read every field.
     *
     * @param list<string>|null $ignoredFields
     */
    public function withIgnoredFields(?array $ignoredFields): self
    {
        $self = clone $this;
        $self['ignoredFields'] = $ignoredFields;

        return $self;
    }
}

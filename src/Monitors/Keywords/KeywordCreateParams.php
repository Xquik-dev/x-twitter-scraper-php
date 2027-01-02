<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Monitors\Keywords;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;

/**
 * Creates a keyword monitor. Keyword monitors are unlimited. Active keyword monitors can take an hour or more between checks and cost 60 credits per hour. Events and webhook deliveries are included. Creation requires available credits for the first hourly charge.
 *
 * @see XTwitterScraper\Services\Monitors\KeywordsService::create()
 *
 * @phpstan-type KeywordCreateParamsShape = array{
 *   eventTypes: list<KeywordEventType|EventType|value-of<KeywordEventType>>, query: string,
 *   name?: string|null,
 * }
 */
final class KeywordCreateParams implements BaseModel
{
    /** @use SdkModel<KeywordCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Post events supported by keyword monitors.
     *
     * @var list<value-of<KeywordEventType>> $eventTypes
     */
    #[Required(list: KeywordEventType::class)]
    public array $eventTypes;

    /**
     * X search query to monitor. Whitespace is normalized.
     */
    #[Required]
    public string $query;

    /**
     * Your own label for the keyword monitor. Its events carry it as monitorName.
     */
    #[Optional]
    public ?string $name;

    /**
     * `new KeywordCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * KeywordCreateParams::with(eventTypes: ..., query: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new KeywordCreateParams)->withEventTypes(...)->withQuery(...)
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
     * @param list<KeywordEventType|EventType|value-of<KeywordEventType>> $eventTypes
     */
    public static function with(array $eventTypes, string $query, ?string $name = null): self
    {
        $self = new self;

        $self['eventTypes'] = $eventTypes;
        $self['query'] = $query;

        null !== $name && $self['name'] = $name;

        return $self;
    }

    /**
     * Post events supported by keyword monitors.
     *
     * @param list<KeywordEventType|EventType|value-of<KeywordEventType>> $eventTypes
     */
    public function withEventTypes(array $eventTypes): self
    {
        $self = clone $this;
        $self['eventTypes'] = $eventTypes;

        return $self;
    }

    /**
     * X search query to monitor. Whitespace is normalized.
     */
    public function withQuery(string $query): self
    {
        $self = clone $this;
        $self['query'] = $query;

        return $self;
    }

    /**
     * Your own label for the keyword monitor. Its events carry it as monitorName.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}

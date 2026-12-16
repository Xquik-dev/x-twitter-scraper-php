<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Monitors\Keywords;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\EventType;
use XTwitterScraper\KeywordEventType;

/**
 * Update keyword monitor.
 *
 * @see XTwitterScraper\Services\Monitors\KeywordsService::update()
 *
 * @phpstan-type KeywordUpdateParamsShape = array{
 *   eventTypes?: list<KeywordEventType|EventType|value-of<KeywordEventType>>|null, isActive?: bool|null,
 *   name?: string|null,
 * }
 */
final class KeywordUpdateParams implements BaseModel
{
    /** @use SdkModel<KeywordUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Post events supported by keyword monitors.
     *
     * @var list<value-of<KeywordEventType>>|null $eventTypes
     */
    #[Optional(list: KeywordEventType::class)]
    public ?array $eventTypes;

    #[Optional]
    public ?bool $isActive;

    /**
     * New label for the keyword monitor. Send null to remove it.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<KeywordEventType|EventType|value-of<KeywordEventType>>|null $eventTypes
     */
    public static function with(
        ?array $eventTypes = null,
        ?bool $isActive = null,
        ?string $name = null
    ): self {
        $self = new self;

        null !== $eventTypes && $self['eventTypes'] = $eventTypes;
        null !== $isActive && $self['isActive'] = $isActive;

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

    public function withIsActive(bool $isActive): self
    {
        $self = clone $this;
        $self['isActive'] = $isActive;

        return $self;
    }

    /**
     * New label for the keyword monitor. Send null to remove it.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}

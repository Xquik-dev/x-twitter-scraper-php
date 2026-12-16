<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Drafts;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Saved tweet draft with optional topic and goal.
 *
 * @phpstan-type DraftShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   text: string,
 *   goal?: string|null,
 *   topic?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class Draft implements BaseModel
{
    /** @use SdkModel<DraftShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required]
    public \DateTimeInterface $createdAt;

    #[Required]
    public string $text;

    #[Optional]
    public ?string $goal;

    #[Optional]
    public ?string $topic;

    #[Required]
    public \DateTimeInterface $updatedAt;

    /**
     * `new Draft()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Draft::with(id: ..., createdAt: ..., text: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Draft)->withID(...)->withCreatedAt(...)->withText(...)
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
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        string $text,
        ?string $goal = null,
        ?string $topic = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['text'] = $text;

        null !== $goal && $self['goal'] = $goal;
        null !== $topic && $self['topic'] = $topic;

        $self['updatedAt'] = $updatedAt ?? $createdAt;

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
        if (!isset($self['updatedAt'])) {
            $self['updatedAt'] = $createdAt;
        }

        return $self;
    }

    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    public function withGoal(string $goal): self
    {
        $self = clone $this;
        $self['goal'] = $goal;

        return $self;
    }

    public function withTopic(string $topic): self
    {
        $self = clone $this;
        $self['topic'] = $topic;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}

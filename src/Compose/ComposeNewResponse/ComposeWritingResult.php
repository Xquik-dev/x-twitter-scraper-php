<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse;

use XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult\FallbackReason;
use XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult\Step;
use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Drafts and credit cost for the requested writing step.
 *
 * @phpstan-import-type ComposeOriginalScoresShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeOriginalScores
 * @phpstan-import-type ComposeVerifiedDraftShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeVerifiedDraft
 *
 * @phpstan-type ComposeWritingResultShape = array{
 *   creditsCharged: int,
 *   drafts: list<ComposeVerifiedDraft|ComposeVerifiedDraftShape>,
 *   generated: bool,
 *   step: Step|value-of<Step>,
 *   before?: null|ComposeOriginalScores|ComposeOriginalScoresShape,
 *   fallbackReason?: FallbackReason|value-of<FallbackReason>|null,
 * }
 */
final class ComposeWritingResult implements BaseModel
{
    /** @use SdkModel<ComposeWritingResultShape> */
    use SdkModel;

    #[Required]
    public int $creditsCharged;

    /**
     * Verified posts in reading order. An empty list costs nothing.
     *
     * @var list<ComposeVerifiedDraft> $drafts
     */
    #[Required(list: ComposeVerifiedDraft::class)]
    public array $drafts;

    #[Required]
    public bool $generated;

    /** @var value-of<Step> $step */
    #[Required(enum: Step::class)]
    public string $step;

    /**
     * Scores before the rewrite, for the humanize step.
     */
    #[Optional]
    public ?ComposeOriginalScores $before;

    /** @var value-of<FallbackReason>|null $fallbackReason */
    #[Optional(enum: FallbackReason::class)]
    public ?string $fallbackReason;

    /**
     * `new ComposeWritingResult()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComposeWritingResult::with(
     *   creditsCharged: ...,
     *   drafts: ...,
     *   generated: ...,
     *   step: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComposeWritingResult)
     *   ->withCreditsCharged(...)
     *   ->withDrafts(...)
     *   ->withGenerated(...)
     *   ->withStep(...)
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
     * @param list<ComposeVerifiedDraft|ComposeVerifiedDraftShape> $drafts
     * @param Step|value-of<Step> $step
     * @param ComposeOriginalScores|ComposeOriginalScoresShape|null $before
     * @param FallbackReason|value-of<FallbackReason>|null $fallbackReason
     */
    public static function with(
        int $creditsCharged,
        array $drafts,
        bool $generated,
        Step|string $step,
        ComposeOriginalScores|array|null $before = null,
        FallbackReason|string|null $fallbackReason = null,
    ): self {
        $self = new self;

        $self['creditsCharged'] = $creditsCharged;
        $self['drafts'] = $drafts;
        $self['generated'] = $generated;
        $self['step'] = $step;

        null !== $before && $self['before'] = $before;
        null !== $fallbackReason && $self['fallbackReason'] = $fallbackReason;

        return $self;
    }

    public function withCreditsCharged(int $creditsCharged): self
    {
        $self = clone $this;
        $self['creditsCharged'] = $creditsCharged;

        return $self;
    }

    /**
     * Verified posts in reading order. An empty list costs nothing.
     *
     * @param list<ComposeVerifiedDraft|ComposeVerifiedDraftShape> $drafts
     */
    public function withDrafts(array $drafts): self
    {
        $self = clone $this;
        $self['drafts'] = $drafts;

        return $self;
    }

    public function withGenerated(bool $generated): self
    {
        $self = clone $this;
        $self['generated'] = $generated;

        return $self;
    }

    /**
     * @param Step|value-of<Step> $step
     */
    public function withStep(Step|string $step): self
    {
        $self = clone $this;
        $self['step'] = $step;

        return $self;
    }

    /**
     * Scores before the rewrite, for the humanize step.
     *
     * @param ComposeOriginalScores|ComposeOriginalScoresShape $before
     */
    public function withBefore(ComposeOriginalScores|array $before): self
    {
        $self = clone $this;
        $self['before'] = $before;

        return $self;
    }

    /**
     * @param FallbackReason|value-of<FallbackReason> $fallbackReason
     */
    public function withFallbackReason(FallbackReason|string $fallbackReason): self
    {
        $self = clone $this;
        $self['fallbackReason'] = $fallbackReason;

        return $self;
    }
}

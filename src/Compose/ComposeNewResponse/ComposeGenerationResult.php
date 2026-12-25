<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Verified compose, generate or refine drafts with ranking details. Drafts that fail a check are left out. The request costs 1 credit if you receive any drafts. If every draft fails, drafts is empty and you pay nothing.
 *
 * @phpstan-import-type ComposeVerifiedDraftShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeVerifiedDraft
 *
 * @phpstan-type ComposeGenerationResultShape = array{
 *   creditsCharged: int,
 *   drafts: list<ComposeVerifiedDraft|ComposeVerifiedDraftShape>,
 *   generated: bool,
 *   nextStep: string,
 *   fallbackReason?: string|null,
 * }
 */
final class ComposeGenerationResult implements BaseModel
{
    /** @use SdkModel<ComposeGenerationResultShape> */
    use SdkModel;

    #[Required]
    public int $creditsCharged;

    /** @var list<ComposeVerifiedDraft> $drafts */
    #[Required(list: ComposeVerifiedDraft::class)]
    public array $drafts;

    #[Required]
    public bool $generated;

    #[Required]
    public string $nextStep;

    #[Optional]
    public ?string $fallbackReason;

    /**
     * `new ComposeGenerationResult()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComposeGenerationResult::with(
     *   creditsCharged: ...,
     *   drafts: ...,
     *   generated: ...,
     *   nextStep: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComposeGenerationResult)
     *   ->withCreditsCharged(...)
     *   ->withDrafts(...)
     *   ->withGenerated(...)
     *   ->withNextStep(...)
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
     */
    public static function with(
        int $creditsCharged,
        array $drafts,
        bool $generated,
        string $nextStep,
        ?string $fallbackReason = null,
    ): self {
        $self = new self;

        $self['creditsCharged'] = $creditsCharged;
        $self['drafts'] = $drafts;
        $self['generated'] = $generated;
        $self['nextStep'] = $nextStep;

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

    public function withNextStep(string $nextStep): self
    {
        $self = clone $this;
        $self['nextStep'] = $nextStep;

        return $self;
    }

    public function withFallbackReason(string $fallbackReason): self
    {
        $self = clone $this;
        $self['fallbackReason'] = $fallbackReason;

        return $self;
    }
}

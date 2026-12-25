<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse;

use XTwitterScraper\Compose\ComposeNewResponse\ComposeVerifiedDraft\VoiceGate;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * A draft that passed the voice check and all three detectors.
 *
 * @phpstan-import-type ComposeDetectorScoresShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeDetectorScores
 * @phpstan-import-type VoiceGateShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeVerifiedDraft\VoiceGate
 *
 * @phpstan-type ComposeVerifiedDraftShape = array{
 *   detectorScores: ComposeDetectorScores|ComposeDetectorScoresShape,
 *   humanScore: float,
 *   text: string,
 *   voiceGate: VoiceGate|VoiceGateShape,
 * }
 */
final class ComposeVerifiedDraft implements BaseModel
{
    /** @use SdkModel<ComposeVerifiedDraftShape> */
    use SdkModel;

    /**
     * Each detector gives a score out of 100.
     */
    #[Required]
    public ComposeDetectorScores $detectorScores;

    /**
     * Combined score for the verified draft, from 55 to 100.
     */
    #[Required]
    public float $humanScore;

    #[Required]
    public string $text;

    #[Required]
    public VoiceGate $voiceGate;

    /**
     * `new ComposeVerifiedDraft()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComposeVerifiedDraft::with(
     *   detectorScores: ...,
     *   humanScore: ...,
     *   text: ...,
     *   voiceGate: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComposeVerifiedDraft)
     *   ->withDetectorScores(...)
     *   ->withHumanScore(...)
     *   ->withText(...)
     *   ->withVoiceGate(...)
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
     * @param ComposeDetectorScores|ComposeDetectorScoresShape $detectorScores
     * @param VoiceGate|VoiceGateShape $voiceGate
     */
    public static function with(
        ComposeDetectorScores|array $detectorScores,
        float $humanScore,
        string $text,
        VoiceGate|array $voiceGate,
    ): self {
        $self = new self;

        $self['detectorScores'] = $detectorScores;
        $self['humanScore'] = $humanScore;
        $self['text'] = $text;
        $self['voiceGate'] = $voiceGate;

        return $self;
    }

    /**
     * Each detector gives a score out of 100.
     *
     * @param ComposeDetectorScores|ComposeDetectorScoresShape $detectorScores
     */
    public function withDetectorScores(ComposeDetectorScores|array $detectorScores): self
    {
        $self = clone $this;
        $self['detectorScores'] = $detectorScores;

        return $self;
    }

    /**
     * Combined score for the verified draft, from 55 to 100.
     */
    public function withHumanScore(float $humanScore): self
    {
        $self = clone $this;
        $self['humanScore'] = $humanScore;

        return $self;
    }

    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * @param VoiceGate|VoiceGateShape $voiceGate
     */
    public function withVoiceGate(VoiceGate|array $voiceGate): self
    {
        $self = clone $this;
        $self['voiceGate'] = $voiceGate;

        return $self;
    }
}

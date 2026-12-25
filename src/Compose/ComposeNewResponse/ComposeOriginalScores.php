<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse;

use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Scores before the rewrite, for the humanize step.
 *
 * @phpstan-import-type ComposeDetectorScoresShape from \XTwitterScraper\Compose\ComposeNewResponse\ComposeDetectorScores
 *
 * @phpstan-type ComposeOriginalScoresShape = array{
 *   detectorScores: ComposeDetectorScores|ComposeDetectorScoresShape,
 *   humanScore: float,
 * }
 */
final class ComposeOriginalScores implements BaseModel
{
    /** @use SdkModel<ComposeOriginalScoresShape> */
    use SdkModel;

    /**
     * Each detector gives a score out of 100.
     */
    #[Required]
    public ComposeDetectorScores $detectorScores;

    /**
     * Combined detector score out of 100.
     */
    #[Required]
    public float $humanScore;

    /**
     * `new ComposeOriginalScores()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComposeOriginalScores::with(detectorScores: ..., humanScore: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComposeOriginalScores)->withDetectorScores(...)->withHumanScore(...)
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
     */
    public static function with(
        ComposeDetectorScores|array $detectorScores,
        float $humanScore,
    ): self {
        $self = new self;

        $self['detectorScores'] = $detectorScores;
        $self['humanScore'] = $humanScore;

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
     * Combined detector score out of 100.
     */
    public function withHumanScore(float $humanScore): self
    {
        $self = clone $this;
        $self['humanScore'] = $humanScore;

        return $self;
    }
}

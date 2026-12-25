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
 * Each detector gives a score out of 100.
 *
 * @phpstan-type ComposeDetectorScoresShape = array{
 *   deberta: float,
 *   modernbert: float,
 *   roberta: float,
 * }
 */
final class ComposeDetectorScores implements BaseModel
{
    /** @use SdkModel<ComposeDetectorScoresShape> */
    use SdkModel;

    #[Required]
    public float $deberta;

    #[Required]
    public float $modernbert;

    #[Required]
    public float $roberta;

    /**
     * `new ComposeDetectorScores()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComposeDetectorScores::with(deberta: ..., modernbert: ..., roberta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComposeDetectorScores)
     *   ->withDeberta(...)
     *   ->withModernbert(...)
     *   ->withRoberta(...)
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
        float $deberta,
        float $modernbert,
        float $roberta,
    ): self {
        $self = new self;

        $self['deberta'] = $deberta;
        $self['modernbert'] = $modernbert;
        $self['roberta'] = $roberta;

        return $self;
    }

    public function withDeberta(float $deberta): self
    {
        $self = clone $this;
        $self['deberta'] = $deberta;

        return $self;
    }

    public function withModernbert(float $modernbert): self
    {
        $self = clone $this;
        $self['modernbert'] = $modernbert;

        return $self;
    }

    public function withRoberta(float $roberta): self
    {
        $self = clone $this;
        $self['roberta'] = $roberta;

        return $self;
    }
}

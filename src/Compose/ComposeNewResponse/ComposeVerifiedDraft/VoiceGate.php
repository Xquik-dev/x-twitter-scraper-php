<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse\ComposeVerifiedDraft;

use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * @phpstan-type VoiceGateShape = array{
 *   passed: true,
 *   score: float,
 * }
 */
final class VoiceGate implements BaseModel
{
    /** @use SdkModel<VoiceGateShape> */
    use SdkModel;

    /** @var true $passed */
    #[Required]
    public bool $passed = true;

    #[Required]
    public float $score;

    /**
     * `new VoiceGate()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VoiceGate::with(score: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VoiceGate)->withScore(...)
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
    public static function with(float $score): self
    {
        $self = new self;

        $self['score'] = $score;

        return $self;
    }

    /**
     * @param true $passed
     */
    public function withPassed(bool $passed): self
    {
        $self = clone $this;
        $self['passed'] = $passed;

        return $self;
    }

    public function withScore(float $score): self
    {
        $self = clone $this;
        $self['score'] = $score;

        return $self;
    }
}

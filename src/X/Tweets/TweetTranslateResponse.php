<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\X\Tweets;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\TweetTranslation;

/**
 * @phpstan-type TweetTranslateResponseShape = array{
 *   translation: TweetTranslation|array<string,mixed>|null,
 *   message?: string|null,
 * }
 */
final class TweetTranslateResponse implements BaseModel
{
    /** @use SdkModel<TweetTranslateResponseShape> */
    use SdkModel;

    /**
     * Null when X has no translation for the post or it is already in the requested language.
     */
    #[Required]
    public ?TweetTranslation $translation;

    /**
     * Explains why this post returned a null translation.
     */
    #[Optional]
    public ?string $message;

    /**
     * `new TweetTranslateResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TweetTranslateResponse::with(translation: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TweetTranslateResponse)->withTranslation(...)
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
     * @param TweetTranslation|array<string,mixed>|null $translation
     */
    public static function with(TweetTranslation|array|null $translation, ?string $message = null): self
    {
        $self = new self;

        $self['translation'] = $translation;

        null !== $message && $self['message'] = $message;

        return $self;
    }

    /**
     * Null when X has no translation for the post or it is already in the requested language.
     *
     * @param TweetTranslation|array<string,mixed>|null $translation
     */
    public function withTranslation(TweetTranslation|array|null $translation): self
    {
        $self = clone $this;
        $self['translation'] = $translation;

        return $self;
    }

    /**
     * Explains why this post returned a null translation.
     */
    public function withMessage(?string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }
}

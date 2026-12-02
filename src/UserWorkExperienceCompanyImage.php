<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Company logo image attached to a work experience entry.
 *
 * @phpstan-type UserWorkExperienceCompanyImageShape = array{
 *   mediaID?: string|null,
 *   url?: string|null,
 * }
 */
final class UserWorkExperienceCompanyImage implements BaseModel
{
    /** @use SdkModel<UserWorkExperienceCompanyImageShape> */
    use SdkModel;

    /**
     * X media ID of the company image.
     */
    #[Optional('mediaId')]
    public ?string $mediaID;

    /**
     * Full-size company image URL.
     */
    #[Optional]
    public ?string $url;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $mediaID = null, ?string $url = null): self
    {
        $self = new self;

        null !== $mediaID && $self['mediaID'] = $mediaID;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * X media ID of the company image.
     */
    public function withMediaID(?string $mediaID): self
    {
        $self = clone $this;
        $self['mediaID'] = $mediaID;

        return $self;
    }

    /**
     * Full-size company image URL.
     */
    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}

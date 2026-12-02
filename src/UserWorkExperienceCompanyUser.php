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
 * X account linked to a work experience entry.
 *
 * @phpstan-type UserWorkExperienceCompanyUserShape = array{
 *   id?: string|null,
 *   username?: string|null,
 *   name?: string|null,
 *   profilePicture?: string|null,
 *   profilePictureOriginal?: string|null,
 *   verifiedType?: string|null,
 * }
 */
final class UserWorkExperienceCompanyUser implements BaseModel
{
    /** @use SdkModel<UserWorkExperienceCompanyUserShape> */
    use SdkModel;

    /**
     * X user ID of the linked company account.
     */
    #[Optional]
    public ?string $id;

    /**
     * Username of the linked company account, without the @.
     */
    #[Optional]
    public ?string $username;

    /**
     * Display name of the linked company account.
     */
    #[Optional]
    public ?string $name;

    /**
     * Profile picture URL at 48 px.
     */
    #[Optional]
    public ?string $profilePicture;

    /**
     * Full-size profile picture URL.
     */
    #[Optional]
    public ?string $profilePictureOriginal;

    /**
     * Verification category, such as Business.
     */
    #[Optional]
    public ?string $verifiedType;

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
        ?string $id = null,
        ?string $username = null,
        ?string $name = null,
        ?string $profilePicture = null,
        ?string $profilePictureOriginal = null,
        ?string $verifiedType = null
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $username && $self['username'] = $username;
        null !== $name && $self['name'] = $name;
        null !== $profilePicture && $self['profilePicture'] = $profilePicture;
        null !== $profilePictureOriginal && $self['profilePictureOriginal'] = $profilePictureOriginal;
        null !== $verifiedType && $self['verifiedType'] = $verifiedType;

        return $self;
    }

    /**
     * X user ID of the linked company account.
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Username of the linked company account, without the @.
     */
    public function withUsername(?string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }

    /**
     * Display name of the linked company account.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Profile picture URL at 48 px.
     */
    public function withProfilePicture(?string $profilePicture): self
    {
        $self = clone $this;
        $self['profilePicture'] = $profilePicture;

        return $self;
    }

    /**
     * Full-size profile picture URL.
     */
    public function withProfilePictureOriginal(?string $profilePictureOriginal): self
    {
        $self = clone $this;
        $self['profilePictureOriginal'] = $profilePictureOriginal;

        return $self;
    }

    /**
     * Verification category, such as Business.
     */
    public function withVerifiedType(?string $verifiedType): self
    {
        $self = clone $this;
        $self['verifiedType'] = $verifiedType;

        return $self;
    }
}

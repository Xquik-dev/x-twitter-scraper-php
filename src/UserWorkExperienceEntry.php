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
 * Public work experience entry shown on an X profile.
 *
 * @phpstan-import-type UserWorkExperienceCompanyImageShape from UserWorkExperienceCompanyImage
 * @phpstan-import-type UserWorkExperienceCompanyUserShape from UserWorkExperienceCompanyUser
 *
 * @phpstan-type UserWorkExperienceEntryShape = array{
 *   id?: string|null,
 *   title?: string|null,
 *   companyName?: string|null,
 *   employmentType?: string|null,
 *   location?: string|null,
 *   description?: string|null,
 *   startMonth?: int|null,
 *   startYear?: int|null,
 *   endMonth?: int|null,
 *   endYear?: int|null,
 *   companyImage?: UserWorkExperienceCompanyImage|UserWorkExperienceCompanyImageShape|null,
 *   companyUser?: UserWorkExperienceCompanyUser|UserWorkExperienceCompanyUserShape|null,
 * }
 */
final class UserWorkExperienceEntry implements BaseModel
{
    /** @use SdkModel<UserWorkExperienceEntryShape> */
    use SdkModel;

    /**
     * Entry ID assigned by X.
     */
    #[Optional]
    public ?string $id;

    /**
     * Job title or role.
     */
    #[Optional]
    public ?string $title;

    /**
     * Employer or organization name.
     */
    #[Optional]
    public ?string $companyName;

    /**
     * Employment type reported by X.
     */
    #[Optional]
    public ?string $employmentType;

    /**
     * Job location text.
     */
    #[Optional]
    public ?string $location;

    /**
     * Role summary text.
     */
    #[Optional]
    public ?string $description;

    /**
     * Start month from 1 to 12.
     */
    #[Optional]
    public ?int $startMonth;

    /**
     * Start year.
     */
    #[Optional]
    public ?int $startYear;

    /**
     * End month from 1 to 12. Omitted for current roles.
     */
    #[Optional]
    public ?int $endMonth;

    /**
     * End year. Omitted for current roles.
     */
    #[Optional]
    public ?int $endYear;

    /**
     * Company logo image attached to a work experience entry.
     */
    #[Optional]
    public ?UserWorkExperienceCompanyImage $companyImage;

    /**
     * X account linked to a work experience entry.
     */
    #[Optional]
    public ?UserWorkExperienceCompanyUser $companyUser;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param UserWorkExperienceCompanyImage|UserWorkExperienceCompanyImageShape|null $companyImage
     * @param UserWorkExperienceCompanyUser|UserWorkExperienceCompanyUserShape|null $companyUser
     */
    public static function with(
        ?string $id = null,
        ?string $title = null,
        ?string $companyName = null,
        ?string $employmentType = null,
        ?string $location = null,
        ?string $description = null,
        ?int $startMonth = null,
        ?int $startYear = null,
        ?int $endMonth = null,
        ?int $endYear = null,
        UserWorkExperienceCompanyImage|array|null $companyImage = null,
        UserWorkExperienceCompanyUser|array|null $companyUser = null
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $title && $self['title'] = $title;
        null !== $companyName && $self['companyName'] = $companyName;
        null !== $employmentType && $self['employmentType'] = $employmentType;
        null !== $location && $self['location'] = $location;
        null !== $description && $self['description'] = $description;
        null !== $startMonth && $self['startMonth'] = $startMonth;
        null !== $startYear && $self['startYear'] = $startYear;
        null !== $endMonth && $self['endMonth'] = $endMonth;
        null !== $endYear && $self['endYear'] = $endYear;
        null !== $companyImage && $self['companyImage'] = $companyImage;
        null !== $companyUser && $self['companyUser'] = $companyUser;

        return $self;
    }

    /**
     * Entry ID assigned by X.
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Job title or role.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Employer or organization name.
     */
    public function withCompanyName(?string $companyName): self
    {
        $self = clone $this;
        $self['companyName'] = $companyName;

        return $self;
    }

    /**
     * Employment type reported by X.
     */
    public function withEmploymentType(?string $employmentType): self
    {
        $self = clone $this;
        $self['employmentType'] = $employmentType;

        return $self;
    }

    /**
     * Job location text.
     */
    public function withLocation(?string $location): self
    {
        $self = clone $this;
        $self['location'] = $location;

        return $self;
    }

    /**
     * Role summary text.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Start month from 1 to 12.
     */
    public function withStartMonth(?int $startMonth): self
    {
        $self = clone $this;
        $self['startMonth'] = $startMonth;

        return $self;
    }

    /**
     * Start year.
     */
    public function withStartYear(?int $startYear): self
    {
        $self = clone $this;
        $self['startYear'] = $startYear;

        return $self;
    }

    /**
     * End month from 1 to 12. Omitted for current roles.
     */
    public function withEndMonth(?int $endMonth): self
    {
        $self = clone $this;
        $self['endMonth'] = $endMonth;

        return $self;
    }

    /**
     * End year. Omitted for current roles.
     */
    public function withEndYear(?int $endYear): self
    {
        $self = clone $this;
        $self['endYear'] = $endYear;

        return $self;
    }

    /**
     * Company logo image attached to a work experience entry.
     *
     * @param UserWorkExperienceCompanyImage|UserWorkExperienceCompanyImageShape|null $companyImage
     */
    public function withCompanyImage(UserWorkExperienceCompanyImage|array|null $companyImage): self
    {
        $self = clone $this;
        $self['companyImage'] = $companyImage;

        return $self;
    }

    /**
     * X account linked to a work experience entry.
     *
     * @param UserWorkExperienceCompanyUser|UserWorkExperienceCompanyUserShape|null $companyUser
     */
    public function withCompanyUser(UserWorkExperienceCompanyUser|array|null $companyUser): self
    {
        $self = clone $this;
        $self['companyUser'] = $companyUser;

        return $self;
    }
}

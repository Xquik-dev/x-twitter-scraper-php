<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\X\Communities\Join\JoinDeleteAllResponse;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\UserAffiliateLabel;
use XTwitterScraper\X\Communities\Join\JoinDeleteAllResponse\Target\Type;

/**
 * Existing X resource targeted by the write, when applicable.
 *
 * @phpstan-import-type UserAffiliateLabelShape from UserAffiliateLabel
 *
 * @phpstan-type TargetShape = array{
 *   id: string,
 *   type: Type|value-of<Type>,
 *   affiliatesHighlightedLabel?: UserAffiliateLabel|UserAffiliateLabelShape|null,
 *   isBlueVerified?: bool|null,
 *   name?: string|null,
 *   profilePicture?: string|null,
 *   username?: string|null,
 *   verifiedType?: string|null,
 * }
 */
final class Target implements BaseModel
{
    /** @use SdkModel<TargetShape> */
    use SdkModel;

    #[Required]
    public string $id;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    #[Optional]
    public ?UserAffiliateLabel $affiliatesHighlightedLabel;

    #[Optional]
    public ?bool $isBlueVerified;

    #[Optional]
    public ?string $name;

    #[Optional]
    public ?string $profilePicture;

    #[Optional]
    public ?string $username;

    #[Optional]
    public ?string $verifiedType;

    /**
     * `new Target()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Target::with(id: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Target)->withID(...)->withType(...)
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
     * @param Type|value-of<Type> $type
     * @param UserAffiliateLabel|UserAffiliateLabelShape|null $affiliatesHighlightedLabel
     */
    public static function with(
        string $id,
        Type|string $type,
        UserAffiliateLabel|array|null $affiliatesHighlightedLabel = null,
        ?bool $isBlueVerified = null,
        ?string $name = null,
        ?string $profilePicture = null,
        ?string $username = null,
        ?string $verifiedType = null,
    ): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['type'] = $type;

        null !== $affiliatesHighlightedLabel && $self['affiliatesHighlightedLabel'] = $affiliatesHighlightedLabel;
        null !== $isBlueVerified && $self['isBlueVerified'] = $isBlueVerified;
        null !== $name && $self['name'] = $name;
        null !== $profilePicture && $self['profilePicture'] = $profilePicture;
        null !== $username && $self['username'] = $username;
        null !== $verifiedType && $self['verifiedType'] = $verifiedType;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * @param UserAffiliateLabel|UserAffiliateLabelShape|null $affiliatesHighlightedLabel
     */
    public function withAffiliatesHighlightedLabel(
        UserAffiliateLabel|array|null $affiliatesHighlightedLabel
    ): self {
        $self = clone $this;
        $self['affiliatesHighlightedLabel'] = $affiliatesHighlightedLabel;

        return $self;
    }

    public function withIsBlueVerified(?bool $isBlueVerified): self
    {
        $self = clone $this;
        $self['isBlueVerified'] = $isBlueVerified;

        return $self;
    }

    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withProfilePicture(?string $profilePicture): self
    {
        $self = clone $this;
        $self['profilePicture'] = $profilePicture;

        return $self;
    }

    public function withUsername(?string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }

    public function withVerifiedType(?string $verifiedType): self
    {
        $self = clone $this;
        $self['verifiedType'] = $verifiedType;

        return $self;
    }
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\XWriteActionTarget\Type;

/**
 * @phpstan-import-type UserAffiliateLabelShape from UserAffiliateLabel
 *
 * @phpstan-type XWriteActionTargetShape = array{
 *   type: Type|value-of<Type>,
 *   id: string,
 *   affiliatesHighlightedLabel?: UserAffiliateLabel|UserAffiliateLabelShape|null,
 *   isBlueVerified?: bool|null,
 *   name?: string|null,
 *   profilePicture?: string|null,
 *   username?: string|null,
 *   verifiedType?: string|null,
 * }
 */
final class XWriteActionTarget implements BaseModel
{
    /** @use SdkModel<XWriteActionTargetShape> */
    use SdkModel;

    /**
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    #[Required]
    public string $id;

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
     * `new XWriteActionTarget()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * XWriteActionTarget::with(type: ..., id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new XWriteActionTarget)->withType(...)->withId(...)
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
        Type|string $type,
        string $id,
        UserAffiliateLabel|array|null $affiliatesHighlightedLabel = null,
        ?bool $isBlueVerified = null,
        ?string $name = null,
        ?string $profilePicture = null,
        ?string $username = null,
        ?string $verifiedType = null,
    ): self
    {
        $self = new self;

        $self['type'] = $type;
        $self['id'] = $id;

        null !== $affiliatesHighlightedLabel && $self['affiliatesHighlightedLabel'] = $affiliatesHighlightedLabel;
        null !== $isBlueVerified && $self['isBlueVerified'] = $isBlueVerified;
        null !== $name && $self['name'] = $name;
        null !== $profilePicture && $self['profilePicture'] = $profilePicture;
        null !== $username && $self['username'] = $username;
        null !== $verifiedType && $self['verifiedType'] = $verifiedType;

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

    public function withId(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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

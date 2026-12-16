<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\X\AccountConnectionChallenges;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\X\AccountConnectionChallenges\AccountConnectionChallengeSubmitResponse\Health;
use XTwitterScraper\X\AccountConnectionChallenges\AccountConnectionChallengeSubmitResponse\ObjectModel;

/**
 * The connected account or the next email challenge.
 *
 * @phpstan-type AccountConnectionChallengeSubmitResponseShape = array{
 *   id: string,
 *   createdAt?: \DateTimeInterface|null,
 *   health?: Health|value-of<Health>|null,
 *   status: 'active'|'requires_email_code',
 *   xUserID?: string|null,
 *   xUsername?: string|null,
 *   object?: ObjectModel|value-of<ObjectModel>|null,
 *   expiresAt?: \DateTimeInterface|null,
 *   message?: string|null,
 *   username?: string|null,
 *   challengeID?: string|null,
 * }
 */
final class AccountConnectionChallengeSubmitResponse implements BaseModel
{
    /** @use SdkModel<AccountConnectionChallengeSubmitResponseShape> */
    use SdkModel;

    /** @var 'active'|'requires_email_code' $status */
    #[Required]
    public string $status = 'active';

    #[Required]
    public string $id;

    #[Optional]
    public ?\DateTimeInterface $createdAt;

    /** @var value-of<Health>|null $health */
    #[Optional(enum: Health::class)]
    public ?string $health;

    #[Optional('xUserId')]
    public ?string $xUserID;

    #[Optional]
    public ?string $xUsername;

    /**
     * @var value-of<ObjectModel>|null $object
     */
    #[Optional(enum: ObjectModel::class)]
    public ?string $object;

    #[Optional]
    public ?\DateTimeInterface $expiresAt;

    #[Optional]
    public ?string $message;

    #[Optional]
    public ?string $username;

    #[Optional('challengeId')]
    public ?string $challengeID;

    /**
     * `new AccountConnectionChallengeSubmitResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AccountConnectionChallengeSubmitResponse::with(
     *   id: ..., createdAt: ..., health: ..., xUserID: ..., xUsername: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AccountConnectionChallengeSubmitResponse)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withHealth(...)
     *   ->withXUserID(...)
     *   ->withXUsername(...)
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
     * @param Health|value-of<Health> $health
     * @param ObjectModel|value-of<ObjectModel>|null $object
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        Health|string $health,
        string $xUserID,
        string $xUsername,
        ObjectModel|string|null $object = null,
        ?\DateTimeInterface $expiresAt = null,
        ?string $message = null,
        ?string $username = null,
        ?string $challengeID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['health'] = $health;
        $self['xUserID'] = $xUserID;
        $self['xUsername'] = $xUsername;

        null !== $object && $self['object'] = $object;

        null !== $expiresAt && $self['expiresAt'] = $expiresAt;

        null !== $message && $self['message'] = $message;

        null !== $username && $self['username'] = $username;

        null !== $challengeID && $self['challengeID'] = $challengeID;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param Health|value-of<Health> $health
     */
    public function withHealth(Health|string $health): self
    {
        $self = clone $this;
        $self['health'] = $health;

        return $self;
    }

    /**
     * @param 'active'|'requires_email_code' $status
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withXUserID(string $xUserID): self
    {
        $self = clone $this;
        $self['xUserID'] = $xUserID;

        return $self;
    }

    public function withXUsername(string $xUsername): self
    {
        $self = clone $this;
        $self['xUsername'] = $xUsername;

        return $self;
    }

    /**
     * @param ObjectModel|value-of<ObjectModel>|null $object
     */
    public function withObject(ObjectModel|string|null $object): self
    {
        $self = clone $this;
        $self['object'] = $object;

        return $self;
    }

    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    public function withMessage(?string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    public function withUsername(?string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }

    public function withChallengeID(?string $challengeID): self
    {
        $self = clone $this;
        $self['challengeID'] = $challengeID;

        return $self;
    }
}

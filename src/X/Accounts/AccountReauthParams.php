<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\X\Accounts;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Re-authenticate X account.
 *
 * @see XTwitterScraper\Services\X\AccountsService::reauth()
 *
 * @phpstan-type AccountReauthParamsShape = array{
 *   password: string,
 *   email?: string|null,
 *   totpSecret?: string|null,
 *   connectionAttemptID?: string|null,
 *   manualUnlockConfirmed?: bool|null,
 * }
 */
final class AccountReauthParams implements BaseModel
{
    /** @use SdkModel<AccountReauthParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Updated account password.
     */
    #[Required]
    public string $password;

    /**
     * Email for the X account (updates stored email).
     */
    #[Optional]
    public ?string $email;

    /**
     * Replacement Authenticator App TOTP secret. Omit it to reuse the saved secret.
     */
    #[Optional('totp_secret')]
    public ?string $totpSecret;

    /**
     * An ID you generate to read this reconnect's status, even if the response never reaches you. Leave it out to get one in a pending response.
     */
    #[Optional('connection_attempt_id')]
    public ?string $connectionAttemptID;

    /**
     * Set to true on API-key calls after settling a 429 with reason locked or challenge on x.com.
     */
    #[Optional('manual_unlock_confirmed')]
    public ?bool $manualUnlockConfirmed;

    /**
     * `new AccountReauthParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AccountReauthParams::with(password: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AccountReauthParams)->withPassword(...)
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
        string $password,
        ?string $email = null,
        ?string $totpSecret = null,
        ?string $connectionAttemptID = null,
        ?bool $manualUnlockConfirmed = null,
    ): self {
        $self = new self;

        $self['password'] = $password;

        null !== $email && $self['email'] = $email;
        null !== $totpSecret && $self['totpSecret'] = $totpSecret;
        null !== $connectionAttemptID && $self['connectionAttemptID'] = $connectionAttemptID;
        null !== $manualUnlockConfirmed && $self['manualUnlockConfirmed'] = $manualUnlockConfirmed;

        return $self;
    }

    /**
     * Updated account password.
     */
    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    /**
     * Email for the X account (updates stored email).
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * Replacement Authenticator App TOTP secret. Omit it to reuse the saved secret.
     */
    public function withTotpSecret(string $totpSecret): self
    {
        $self = clone $this;
        $self['totpSecret'] = $totpSecret;

        return $self;
    }

    /**
     * An ID you generate to read this reconnect's status, even if the response never reaches you. Leave it out to get one in a pending response.
     */
    public function withConnectionAttemptID(string $connectionAttemptID): self
    {
        $self = clone $this;
        $self['connectionAttemptID'] = $connectionAttemptID;

        return $self;
    }

    /**
     * Set to true on API-key calls after settling a 429 with reason locked or challenge on x.com.
     */
    public function withManualUnlockConfirmed(bool $manualUnlockConfirmed): self
    {
        $self = clone $this;
        $self['manualUnlockConfirmed'] = $manualUnlockConfirmed;

        return $self;
    }
}

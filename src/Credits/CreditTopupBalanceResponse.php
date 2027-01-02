<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Credits;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;
use XTwitterScraper\Credits\CreditTopupBalanceResponse\Status;
use XTwitterScraper\Currency;

/**
 * @phpstan-type CreditTopupBalanceResponseShape = array{
 *   redirectURL: string, url: string,
 *   chargedCurrency?: Currency|value-of<Currency>|null,
 *   chargedMinorUnits?: int|null,
 *   statusURL?: string|null,
 *   status?: Status|value-of<Status>|null,
 *   pollAfterSeconds?: int|null,
 *   maxPollAttempts?: int|null,
 *   grantVisible?: bool|null,
 * }
 */
final class CreditTopupBalanceResponse implements BaseModel
{
    /** @use SdkModel<CreditTopupBalanceResponseShape> */
    use SdkModel;

    /**
     * Stable Xquik redirect URL for the active checkout.
     */
    #[Required('redirect_url')]
    public string $redirectURL;

    /**
     * Same stable Xquik redirect URL as redirect_url. The response never exposes the hosted checkout URL.
     */
    #[Required]
    public string $url;

    /**
     * Currency the checkout charges.
     *
     * @var value-of<Currency>|null $chargedCurrency
     */
    #[Optional(enum: Currency::class)]
    public ?string $chargedCurrency;

    /**
     * Amount the checkout charges before tax, in the currency's smallest unit. JPY and KRW have no decimals, so 1580 JPY is ¥1,580.
     */
    #[Optional]
    public ?int $chargedMinorUnits;

    /**
     * Authenticated URL to poll for checkout session status.
     */
    #[Optional('status_url')]
    public ?string $statusURL;

    /**
     * Current checkout session status.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Seconds to wait before polling status_url again while processing, or null when terminal.
     */
    #[Optional('poll_after_seconds', nullable: true)]
    public ?int $pollAfterSeconds;

    /**
     * Maximum number of status_url poll attempts while processing, or 0 when terminal.
     */
    #[Optional]
    public ?int $maxPollAttempts;

    /**
     * True only when the paid credit grant for the authenticated account is visible.
     */
    #[Optional]
    public ?bool $grantVisible;

    /**
     * `new CreditTopupBalanceResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditTopupBalanceResponse::with(redirectURL: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditTopupBalanceResponse)->withRedirectURL(...)->withURL(...)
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
     * @param Currency|value-of<Currency>|null $chargedCurrency
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        string $redirectURL,
        string $url,
        Currency|string|null $chargedCurrency = null,
        ?int $chargedMinorUnits = null,
        ?string $statusURL = null,
        Status|string|null $status = null,
        ?int $pollAfterSeconds = null,
        ?int $maxPollAttempts = null,
        ?bool $grantVisible = null,
    ): self {
        $self = new self;

        $self['redirectURL'] = $redirectURL;
        $self['url'] = $url;

        null !== $chargedCurrency && $self['chargedCurrency'] = $chargedCurrency;
        null !== $chargedMinorUnits && $self['chargedMinorUnits'] = $chargedMinorUnits;
        null !== $statusURL && $self['statusURL'] = $statusURL;
        null !== $status && $self['status'] = $status;
        null !== $pollAfterSeconds && $self['pollAfterSeconds'] = $pollAfterSeconds;
        null !== $maxPollAttempts && $self['maxPollAttempts'] = $maxPollAttempts;
        null !== $grantVisible && $self['grantVisible'] = $grantVisible;

        return $self;
    }

    /**
     * Stable Xquik redirect URL for the active checkout.
     */
    public function withRedirectURL(string $redirectURL): self
    {
        $self = clone $this;
        $self['redirectURL'] = $redirectURL;

        return $self;
    }

    /**
     * Same stable Xquik redirect URL as redirect_url. The response never exposes the hosted checkout URL.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Currency the checkout charges.
     *
     * @param Currency|value-of<Currency>|null $chargedCurrency
     */
    public function withChargedCurrency(Currency|string|null $chargedCurrency): self
    {
        $self = clone $this;
        $self['chargedCurrency'] = $chargedCurrency;

        return $self;
    }

    /**
     * Amount the checkout charges before tax, in the currency's smallest unit. JPY and KRW have no decimals, so 1580 JPY is ¥1,580.
     */
    public function withChargedMinorUnits(?int $chargedMinorUnits): self
    {
        $self = clone $this;
        $self['chargedMinorUnits'] = $chargedMinorUnits;

        return $self;
    }

    /**
     * Authenticated URL to poll for checkout session status.
     */
    public function withStatusURL(?string $statusURL): self
    {
        $self = clone $this;
        $self['statusURL'] = $statusURL;

        return $self;
    }

    /**
     * Current checkout session status.
     *
     * @param Status|value-of<Status>|null $status
     */
    public function withStatus(Status|string|null $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Seconds to wait before polling status_url again while processing, or null when terminal.
     */
    public function withPollAfterSeconds(?int $pollAfterSeconds): self
    {
        $self = clone $this;
        $self['pollAfterSeconds'] = $pollAfterSeconds;

        return $self;
    }

    /**
     * Maximum number of status_url poll attempts while processing, or 0 when terminal.
     */
    public function withMaxPollAttempts(?int $maxPollAttempts): self
    {
        $self = clone $this;
        $self['maxPollAttempts'] = $maxPollAttempts;

        return $self;
    }

    /**
     * True only when the paid credit grant for the authenticated account is visible.
     */
    public function withGrantVisible(?bool $grantVisible): self
    {
        $self = clone $this;
        $self['grantVisible'] = $grantVisible;

        return $self;
    }
}

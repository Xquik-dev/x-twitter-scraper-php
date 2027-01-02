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
use XTwitterScraper\Credits\CreditGetTopupStatusResponse\Status;
use XTwitterScraper\Currency;

/**
 * @phpstan-type CreditGetTopupStatusResponseShape = array{
 *   status: Status|value-of<Status>,
 *   amountDollars?: int|null,
 *   credits?: string|null,
 *   chargedCurrency?: Currency|value-of<Currency>|null,
 *   chargedMinorUnits?: int|null,
 *   pollAfterSeconds?: int|null,
 *   maxPollAttempts?: int|null,
 *   grantVisible?: bool|null,
 * }
 */
final class CreditGetTopupStatusResponse implements BaseModel
{
    /** @use SdkModel<CreditGetTopupStatusResponseShape> */
    use SdkModel;

    /** @var value-of<Status> $status */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Dollar amount requested for the top-up.
     */
    #[Optional('amount_dollars', nullable: true)]
    public ?int $amountDollars;

    /**
     * Bigint string credit amount granted or pending.
     */
    #[Optional]
    public ?string $credits;

    /**
     * Currency the checkout charged.
     *
     * @var value-of<Currency>|null $chargedCurrency
     */
    #[Optional(enum: Currency::class)]
    public ?string $chargedCurrency;

    /**
     * Amount the checkout charged before tax, in the currency's smallest unit. JPY and KRW have no decimals, so 1580 JPY is ¥1,580.
     */
    #[Optional]
    public ?int $chargedMinorUnits;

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
     * `new CreditGetTopupStatusResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditGetTopupStatusResponse::with(status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditGetTopupStatusResponse)->withStatus(...)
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
     * @param Status|value-of<Status> $status
     * @param Currency|value-of<Currency>|null $chargedCurrency
     */
    public static function with(
        Status|string $status,
        ?int $amountDollars = null,
        ?string $credits = null,
        Currency|string|null $chargedCurrency = null,
        ?int $chargedMinorUnits = null,
        ?int $pollAfterSeconds = null,
        ?int $maxPollAttempts = null,
        ?bool $grantVisible = null,
    ): self {
        $self = new self;

        $self['status'] = $status;

        null !== $amountDollars && $self['amountDollars'] = $amountDollars;
        null !== $credits && $self['credits'] = $credits;
        null !== $chargedCurrency && $self['chargedCurrency'] = $chargedCurrency;
        null !== $chargedMinorUnits && $self['chargedMinorUnits'] = $chargedMinorUnits;
        null !== $pollAfterSeconds && $self['pollAfterSeconds'] = $pollAfterSeconds;
        null !== $maxPollAttempts && $self['maxPollAttempts'] = $maxPollAttempts;
        null !== $grantVisible && $self['grantVisible'] = $grantVisible;

        return $self;
    }

    /**
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Dollar amount requested for the top-up.
     */
    public function withAmountDollars(?int $amountDollars): self
    {
        $self = clone $this;
        $self['amountDollars'] = $amountDollars;

        return $self;
    }

    /**
     * Bigint string credit amount granted or pending.
     */
    public function withCredits(string $credits): self
    {
        $self = clone $this;
        $self['credits'] = $credits;

        return $self;
    }

    /**
     * Currency the checkout charged.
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
     * Amount the checkout charged before tax, in the currency's smallest unit. JPY and KRW have no decimals, so 1580 JPY is ¥1,580.
     */
    public function withChargedMinorUnits(?int $chargedMinorUnits): self
    {
        $self = clone $this;
        $self['chargedMinorUnits'] = $chargedMinorUnits;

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

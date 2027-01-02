<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Account\AccountGetResponse\MonitorBilling;

use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Hourly credits charged for 1 active monitor of each kind.
 *
 * @phpstan-type CreditsPerMonitorHourShape = array{
 *   account: string,
 *   keyword: string,
 *   post: string,
 * }
 */
final class CreditsPerMonitorHour implements BaseModel
{
    /** @use SdkModel<CreditsPerMonitorHourShape> */
    use SdkModel;

    /**
     * Hourly credits charged for 1 active account monitor.
     */
    #[Required]
    public string $account;

    /**
     * Hourly credits charged for 1 active keyword monitor.
     */
    #[Required]
    public string $keyword;

    /**
     * Hourly credits charged for 1 active post monitor.
     */
    #[Required]
    public string $post;

    /**
     * `new CreditsPerMonitorHour()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditsPerMonitorHour::with(account: ..., keyword: ..., post: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditsPerMonitorHour)->withAccount(...)->withKeyword(...)->withPost(...)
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
        string $account,
        string $keyword,
        string $post,
    ): self {
        $self = new self;

        $self['account'] = $account;
        $self['keyword'] = $keyword;
        $self['post'] = $post;

        return $self;
    }

    /**
     * Hourly credits charged for 1 active account monitor.
     */
    public function withAccount(string $account): self
    {
        $self = clone $this;
        $self['account'] = $account;

        return $self;
    }

    /**
     * Hourly credits charged for 1 active keyword monitor.
     */
    public function withKeyword(string $keyword): self
    {
        $self = clone $this;
        $self['keyword'] = $keyword;

        return $self;
    }

    /**
     * Hourly credits charged for 1 active post monitor.
     */
    public function withPost(string $post): self
    {
        $self = clone $this;
        $self['post'] = $post;

        return $self;
    }
}

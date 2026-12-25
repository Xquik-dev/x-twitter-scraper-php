<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Webhooks;

use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * @phpstan-type WebhookReplayResponseShape = array{
 *   queued: int,
 * }
 */
final class WebhookReplayResponse implements BaseModel
{
    /** @use SdkModel<WebhookReplayResponseShape> */
    use SdkModel;

    #[Required]
    public int $queued;

    /**
     * `new WebhookReplayResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebhookReplayResponse::with(queued: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebhookReplayResponse)->withQueued(...)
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
    public static function with(int $queued): self
    {
        $self = new self;

        $self['queued'] = $queued;

        return $self;
    }

    public function withQueued(int $queued): self
    {
        $self = clone $this;
        $self['queued'] = $queued;

        return $self;
    }
}

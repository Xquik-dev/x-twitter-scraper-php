<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper;

use XTwitterScraper\Core\Concerns\SdkUnion;
use XTwitterScraper\Core\Conversion\Contracts\Converter;
use XTwitterScraper\Core\Conversion\Contracts\ConverterSource;

final class WebhookEventType implements ConverterSource
{
    use SdkUnion;

    /** @return list<string|Converter|ConverterSource> */
    public static function variants(): array
    {
        return [EventType::class, PostEventType::class];
    }
}

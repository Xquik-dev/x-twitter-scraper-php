<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Core\Concerns;

use XTwitterScraper\Core\Conversion;
use XTwitterScraper\Core\Conversion\DumpState;
use XTwitterScraper\RequestOptions;

/**
 * @internal
 */
trait SdkParams
{
    /**
     * @template TOptions of array<string, mixed>|RequestOptions|null
     *
     * @param TOptions $options
     *
     * @return array{array<string, mixed>, TOptions}
     */
    public static function parseRequest(mixed $params, array|RequestOptions|null $options): array
    {
        $converter = self::converter();
        $state = new DumpState;
        $dumped = (array) Conversion::dump($converter, value: $params, state: $state);

        if (!$state->canRetry) {
            $options = $options instanceof RequestOptions ? $options->withMaxRetries(0) : [...$options ?? [], 'maxRetries' => 0];
        }

        // @phpstan-ignore-next-line return.type
        return [$dumped, $options];
    }
}

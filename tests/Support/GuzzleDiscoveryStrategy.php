<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests\Support;

use GuzzleHttp\Client as GuzzleClient;
use Http\Discovery\Strategy\DiscoveryStrategy;
use Psr\Http\Client\ClientInterface;

final class GuzzleDiscoveryStrategy implements DiscoveryStrategy
{
    /**
     * @param string $type
     *
     * @return list<array{class: class-string}>
     */
    public static function getCandidates($type): array
    {
        return ClientInterface::class === $type ? [['class' => GuzzleClient::class]] : [];
    }
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

use Http\Discovery\ClassDiscovery;
use Tests\Support\GuzzleDiscoveryStrategy;

ClassDiscovery::prependStrategy(GuzzleDiscoveryStrategy::class);

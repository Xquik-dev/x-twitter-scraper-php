<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Webhooks\WebhookReplayParams;

enum Status: string
{
    case EXHAUSTED = 'exhausted';

    case DELIVERED = 'delivered';

    case ALL = 'all';
}

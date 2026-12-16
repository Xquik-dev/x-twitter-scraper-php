<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Events\EventDetail;

/**
 * Source monitor type for this detailed event.
 */
enum MonitorType: string
{
    case ACCOUNT = 'account';

    case KEYWORD = 'keyword';

    case POST = 'post';
}

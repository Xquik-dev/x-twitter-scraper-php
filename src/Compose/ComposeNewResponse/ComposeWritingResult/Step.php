<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult;

enum Step: string
{
    case REPLY = 'reply';

    case QUOTE = 'quote';

    case HUMANIZE = 'humanize';

    case THREAD = 'thread';

    case HOOKS = 'hooks';
}

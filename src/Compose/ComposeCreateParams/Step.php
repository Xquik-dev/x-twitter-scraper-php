<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeCreateParams;

enum Step: string
{
    case COMPOSE = 'compose';

    case GENERATE = 'generate';

    case REFINE = 'refine';

    case SCORE = 'score';

    case REPLY = 'reply';

    case QUOTE = 'quote';

    case HUMANIZE = 'humanize';

    case THREAD = 'thread';

    case HOOKS = 'hooks';
}

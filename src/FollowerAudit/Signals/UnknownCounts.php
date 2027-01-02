<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\FollowerAudit\Signals;

enum UnknownCounts: string
{
    case FOLLOWERS = 'followers';

    case FOLLOWING = 'following';

    case LIKES = 'likes';

    case LISTED = 'listed';

    case POSTS = 'posts';
}

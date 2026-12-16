<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper;

enum KeywordEventType: string
{
    case TWEET_NEW = 'tweet.new';

    case TWEET_QUOTE = 'tweet.quote';

    case TWEET_REPLY = 'tweet.reply';

    case TWEET_RETWEET = 'tweet.retweet';

    case TWEET_MEDIA = 'tweet.media';

    case TWEET_LINK = 'tweet.link';

    case TWEET_POLL = 'tweet.poll';

    case TWEET_MENTION = 'tweet.mention';

    case TWEET_HASHTAG = 'tweet.hashtag';

    case TWEET_LONGFORM = 'tweet.longform';
}

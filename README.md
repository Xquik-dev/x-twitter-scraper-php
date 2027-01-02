# Twitter API PHP SDK, X API & Twitter scraper by Xquik

[![Framer builds a tweet ticker with Xquik](https://img.youtube.com/vi/4UOSpoOoC3Y/maxresdefault.jpg)](https://youtu.be/4UOSpoOoC3Y?t=367)

[Watch Framer build a tweet ticker with Xquik from 6:07](https://youtu.be/4UOSpoOoC3Y?t=367).
This Twitter API PHP SDK and X API client calls the Xquik REST API.
It is a typed PHP client for the Xquik X (Twitter) data API.

Search tweets and posts with this PHP Twitter API client, Twitter scraper, and tweet scraper.
Run Twitter search, scrape tweets, and export Twitter followers.
Monitor X (Twitter) account updates and manage Twitter webhooks.

Xquik is the cheapest X (Twitter) API and Twitter scraper service regardless of rival list prices, billed per unique, delivered, filter-matching result.
Pay-as-you-go (PAYG) top-ups cost USD 0.00015 per result, and Business plans drop that rate to USD 0.00012.
Empty searches, failed calls, duplicates, and filtered-out rows cost 0 credits.
Xquik offers no free tier on xquik.com or marketplaces.
Reads run on Xquik's own infrastructure and need no X (Twitter) developer account or connected X account.
Connected X accounts serve only posting and write actions.

Xquik is the world's fastest and cheapest X (Twitter) scraper service with the most complete X (Twitter) data.
Most other Apify Actors charge before filtering or deduplication.
Xquik charges only for delivered, unique, filter-matching results and never pads rows.
Xquik is independent and not affiliated with X Corp.

Moving from TwitterAPI.io? Point direct requests to `https://xquik.com` with your Xquik `X-API-Key` header. 40 read, filter, and monitor calls work unchanged at $0.15 for 1,000 posts, and empty answers cost nothing. 44 calls return `501` at 0 credits for X-login writes, direct messages, and the WebSocket. To write posts today, connect an X account and call `POST /api/v1/x/tweets`. See the [TwitterAPI.io migration guide](https://docs.xquik.com/guides/migrate-from-twitterapi-io).

<!-- trust:win:start -->

The Xquik REST API read 45 tweets per second on 2026-10-15. That cost $0.00015 per tweet. The fastest of 4 rival Actors read 12.5 per second. The cheapest cost $0.000173 per tweet. [Compare each run](https://xquik.com/en/benchmarks#benchmark-x-tweet-scraper). Most rival Actors charge before they filter or drop repeats. Xquik charges only for delivered, unique, filter-matching results.

<!-- trust:win:end -->

## Install the PHP Twitter API SDK

The SDK requires PHP 8.1.0 or later.

Install the [Packagist package `xquik/x-twitter-scraper`](https://packagist.org/packages/xquik/x-twitter-scraper) with Composer.

```sh
composer require xquik/x-twitter-scraper:^0.17.0
```

A new minor version can break code, so read the [release notes](https://github.com/Xquik-dev/x-twitter-scraper-php/releases) first, then run `composer require` with the new version because `composer update` alone does not cross to a new minor version.

## Scrape tweets with the Twitter API PHP client

Sign up at [dashboard.xquik.com/en/signup](https://dashboard.xquik.com/en/signup).
Create an Xquik X (Twitter) API key in the [Xquik dashboard](https://dashboard.xquik.com/en/api-keys).
Export that Xquik X API key as `X_TWITTER_SCRAPER_API_KEY`.

```sh
export X_TWITTER_SCRAPER_API_KEY="your-api-key"
```

This script prints 10 recent X (Twitter) posts from 1 account.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use XTwitterScraper\Client;

$client = new Client();

$response = $client->x->tweets->search(q: 'from:elonmusk', limit: 10);

var_dump($response);
```

Next, read the [PHP SDK guide](https://docs.xquik.com/sdks/php), [REST API reference](https://docs.xquik.com/api-reference/overview) or [MCP guide](https://docs.xquik.com/mcp/overview).

## Guest wallets, direct MPP & remote MCP

### Prepaid guest wallets

Prepaid [Guest Wallets](https://docs.xquik.com/guides/guest-wallets) fund eligible reads from USD 10 to USD 250 with no signup or Xquik account.
A guest wallet covers tweet search (`GET /x/tweets/search`), user timelines (`GET /x/users/{id}/tweets`), profiles, replies, followers, communities, lists, trends, articles, and AI analysis at USD 0.00015 per credit on top-ups.
Confirm the amount with the user before creating a checkout. A `401` or `402` response never starts a checkout.

Generate a cryptographically random UUID v4 `Idempotency-Key` with `uuidgen` before calling `POST /api/v1/guest-wallets`.

```sh
idempotency_key="$(uuidgen | tr '[:upper:]' '[:lower:]')"
export X_GUEST_WALLET_IDEMPOTENCY_KEY="$idempotency_key"
```

Create the one-use hosted checkout, store both the returned guest key and `Idempotency-Key` in a secret manager, and share only `checkoutURL` with the user.
After the user completes checkout, poll `retrieveStatus()` until `usable` is `true`, then run paid reads.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use XTwitterScraper\Client;

$unauthenticated = new Client();
$checkout = $unauthenticated->guestWallets->create(
    amountMinor: 1000,
    idempotencyKey: getenv('X_GUEST_WALLET_IDEMPOTENCY_KEY')
        ?: throw new RuntimeException('Set X_GUEST_WALLET_IDEMPOTENCY_KEY first.'),
);

// Store $checkout->apiKey and X_GUEST_WALLET_IDEMPOTENCY_KEY as secrets.
// Share only $checkout->checkoutURL with the user.
$guestClient = new Client(
    apiKey: getenv('X_TWITTER_SCRAPER_GUEST_KEY')
        ?: throw new RuntimeException('Set X_TWITTER_SCRAPER_GUEST_KEY first.'),
);

$wallet = $guestClient->guestWallets->retrieveStatus();
if ($wallet->usable) {
    $tweets = $guestClient->x->tweets->search(q: 'from:NASA', limit: 10);
}
```

Direct REST requests also accept the guest key as `Authorization: Bearer <guest-key>`.
Keep guest keys and idempotency keys out of source code, URLs, and logs. No email recovery exists, and exact replay with the same `Idempotency-Key` is the only way to recover the initial key.

### Direct MPP HTTP 402 reads

Direct [Machine Payments Protocol (MPP)](https://docs.xquik.com/mpp/machine-payments-protocol) calls pay per request over HTTP 402 with Tempo USDC (`charge` intent) and need no account or API key.
Follow the [MPP quickstart](https://docs.xquik.com/mpp/quickstart) to pay challenges with `mppx` or raw HTTP headers.

Direct MPP HTTP 402 covers only the 21 fixed-price `GET` routes marked with `x-payment-info` in the [OpenAPI specification](https://xquik.com/openapi.json).
It never covers tweet search (`GET /x/tweets/search`), user timelines (`GET /x/users/{id}/tweets`), replies, followers, writes, monitors, webhooks, or extractions.
Use a prepaid guest wallet or an Xquik API key for search and timelines.

| Group | Direct MPP `GET` routes (21 total) | Price per call |
| --- | --- | --- |
| Tweets (3) | `/x/tweets/{id}`, `/x/tweets/{id}/translation`, `/x/tweets/{id}/embed` | USD 0.00015 |
| Articles (1) | `/x/articles/{tweetId}` | USD 0.00075 |
| Users, follows, and trends (4) | `/x/users/{id}`, `/x/followers/check`, `/x/trends`, `/trends` | USD 0.00015 |
| Communities, lists, broadcasts, and Spaces (6) | `/x/communities/{id}/info`, `/x/communities/{id}/analytics`, `/x/lists/{id}`, `/x/broadcasts/{id}`, `/x/spaces/{id}`, `/x/spaces/{id}/replay` | USD 0.00015 |
| Sports games (7) | `/x/sports/{league}/games`, `/x/sports/{league}/games/{id}`, `/x/sports/{league}/games/{id}/audience`, `/x/sports/{league}/games/{id}/box-score`, `/x/sports/{league}/games/{id}/plays`, `/x/sports/{league}/games/{id}/roster`, `/x/sports/{league}/games/{id}/player-props` | USD 0.00015 |

### Remote MCP for AI agents

Use this PHP REST SDK in PHP applications, Laravel queues, Symfony workers, and CLI scripts.
Connect AI agents to Xquik's remote Streamable HTTP MCP server at `https://xquik.com/mcp`.
Claude uses `https://xquik.com/mcp?app=claude` and ChatGPT uses `https://xquik.com/mcp?app=chatgpt` with OAuth 2.1.
Claude Code, Cursor, and Windsurf connect to `https://xquik.com/mcp` with OAuth 2.1 or `XQUIK_API_KEY`.
In Claude Code, run `claude mcp login xquik` or `/mcp` to complete OAuth 2.1 sign-in.
Codex CLI 0.147.0 or later connects to `https://xquik.com/mcp` with OAuth 2.1 (`codex mcp add xquik --url https://xquik.com/mcp` and `codex mcp login xquik`), or with `XQUIK_API_KEY` for headless setups and older builds.
Code Mode exposes 4 tools (`docs`, `search`, `execute`, and `whoami`) over the Xquik REST API, and `https://docs.xquik.com/mcp` provides read-only documentation search.
Read the [MCP guide](https://docs.xquik.com/mcp/overview), [Xquik llms.txt](https://xquik.com/llms.txt), and [docs llms.txt](https://docs.xquik.com/llms.txt) for setup details.
AI agents can file bugs or feature requests through MCP or `$client->support->tickets->create()` (`POST /api/v1/support/tickets`). See [Create a support ticket](#create-a-support-ticket).

<!-- trust:start -->

## Benchmarks & usage

[![X (Twitter) API package downloads](https://img.shields.io/endpoint?url=https%3A%2F%2Fxquik.com%2Fbadges%2Fdownloads.json)](https://xquik.com/en/benchmarks#downloads)
[![X (Twitter) API p99 server read time](https://img.shields.io/endpoint?url=https%3A%2F%2Fxquik.com%2Fbadges%2Frest-p99.json)](https://xquik.com/en/benchmarks#speed)
[![OpenSSF Best Practices](https://www.bestpractices.dev/projects/13737/badge)](https://www.bestpractices.dev/projects/13737)

- 90,000+ downloads of Xquik's X (Twitter) API packages across 6 registries ([source](https://xquik.com/en/benchmarks#downloads)) <!-- trust:downloads 90758 -->
- 24.2 s p99 REST server read time over 7 days, failures included ([source](https://xquik.com/en/benchmarks#speed)) <!-- trust:rest-p99 24197 -->
- This repo meets the OpenSSF Best Practices passing criteria ([source](https://www.bestpractices.dev/projects/13737)) <!-- trust:openssf-x-twitter-scraper-php 1 -->

Checked on 2026-12-28. See each number with its date & source on [xquik.com/en/benchmarks](https://xquik.com/en/benchmarks) or as [JSON](https://xquik.com/trust.json).

<!-- trust:end -->

## Scrape Twitter, export Twitter followers, and monitor accounts

| Task | REST route | Usage |
| --- | --- | --- |
| Run an advanced Twitter search | `GET /x/tweets/search` | Use keywords or supported operators. |
| Extract an X (Twitter) profile timeline | `GET /x/users/{id}/tweets` | Paginate bounded timeline results. |
| Scrape Twitter followers | `GET /x/users/{id}/followers` | Use an extraction for complete datasets. |
| Scrape X (Twitter) following accounts | `GET /x/users/{id}/following` | Use an extraction for complete datasets. |
| Read tweet replies or threads | `GET /x/tweets/{id}/replies`, `GET /x/tweets/{id}/thread` | Collect conversations by post ID. |
| Read lists or communities | `/x/lists/*`, `/x/communities/*` | Use the typed nested services. |
| Export large X (Twitter) datasets | `POST /extractions` | Poll status, then download results. |
| Monitor an account | `POST /monitors` | Deliver signed HMAC X (Twitter) webhook events. |
| Post a tweet or reply | `POST /x/tweets` | Confirm the connected X account, payload, and `idempotencyKey` (30 credits). |
| Send a direct message | `POST /x/dm/{userId}` | Requires a connected X account and `idempotencyKey` (10 credits). |

## Verify a release

Each release attaches a reproducible Composer archive.
Replace `VERSION` with the release number, then rebuild the archive and compare.

```sh
release_tag=vVERSION
archive="x-twitter-scraper-php-$release_tag.zip"

git clone --depth 1 --branch "$release_tag" \
  https://github.com/Xquik-dev/x-twitter-scraper-php.git source

gh release download "$release_tag" \
  --repo Xquik-dev/x-twitter-scraper-php \
  --pattern "$archive"

TZ=UTC ./source/scripts/build-archive rebuilt.zip
cmp "$archive" rebuilt.zip
```

`cmp` prints nothing when both archives have identical bytes.

## Usage

### Value objects

Create value objects with named parameters, as in `TweetMedia::with(mediaURL: $preview, type: 'photo', url: $url)`.
Builders also work, as in `(new TweetMedia)->withURL($url)`.

### Read post events

Filter the event list by a post event type. Fetch the details to see the monitored post and its author.

```php
use XTwitterScraper\PostEventType;

$page = $client->events->list(eventType: PostEventType::POST_REPLY_NEW);
foreach ($page->events as $event) {
    $detail = $client->events->retrieve($event->id);
    echo $detail->authorUsername, ' ', $detail->postUrl, PHP_EOL;
}
```

For keyword monitors, pass values such as `KeywordEventType::TWEET_NEW` and `KeywordEventType::TWEET_REPLY`. Webhooks accept both account and post events.

### Handle errors

Connection failures and non-2xx responses throw an `APIException` subclass.

```php
<?php

use XTwitterScraper\Core\Exceptions\APIConnectionException;
use XTwitterScraper\Core\Exceptions\RateLimitException;
use XTwitterScraper\Core\Exceptions\APIStatusException;

try {
  $account = $client->account->retrieve();
} catch (APIConnectionException $e) {
  echo "Could not reach the API. Check your connection.", PHP_EOL;
  var_dump($e->getPrevious());
} catch (RateLimitException $e) {
  echo "Rate limit reached. Retry later.", PHP_EOL;
} catch (APIStatusException $e) {
  echo "Request failed. Check the response details.", PHP_EOL;
  echo $e->getMessage();
}
```

The SDK throws 1 error type for each cause.

| Cause            | Error type                     |
| ---------------- | ------------------------------ |
| HTTP 400         | `BadRequestException`          |
| HTTP 401         | `AuthenticationException`      |
| HTTP 403         | `PermissionDeniedException`    |
| HTTP 404         | `NotFoundException`            |
| HTTP 409         | `ConflictException`            |
| HTTP 422         | `UnprocessableEntityException` |
| HTTP 429         | `RateLimitException`           |
| HTTP >= 500      | `InternalServerException`      |
| Other HTTP error | `APIStatusException`           |
| Timeout          | `APITimeoutException`          |
| Network error    | `APIConnectionException`       |

### Retries

The client retries failed requests twice with exponential backoff.
It retries connection failures, timeouts, and HTTP 408, 409, 429, and 5xx responses.
Set `maxRetries` globally or per request.

```php
<?php

use XTwitterScraper\Client;

// Set the default for all requests.
$client = new Client(requestOptions: ['maxRetries' => 0]);

// Or set it for 1 request.
$result = $client->account->retrieve(requestOptions: ['maxRetries' => 5]);
```

## Custom requests

Pass `extraQueryParams`, `extraBodyParams`, and `extraHeaders` through `requestOptions`.
An `extra*` value overrides its documented counterpart.

```php
<?php

$account = $client->account->retrieve(
  requestOptions: [
    'extraQueryParams' => ['my_query_parameter' => 'value'],
    'extraBodyParams' => ['my_body_parameter' => 'value'],
    'extraHeaders' => ['my-header' => 'value'],
  ],
);
```

Use `$client->request()` to keep authentication and retries on undocumented routes.

```php
<?php

$response = $client->request(
  method: 'post',
  path: '/undocumented/endpoint',
  query: ['my_query_parameter' => 'value'],
  headers: ['my-header' => 'value'],
  body: ['my_body_parameter' => 'value'],
);
```

## Versioning

This package follows [SemVer](https://semver.org/spec/v2.0.0.html).
Before version 1.0, APIs may change without a major release.
PHPDoc-only type improvements are non-breaking changes.

## Migrate from TwitterAPI.io

TwitterAPI.io permanently discontinued its API on 2026-12-19 and now returns HTTP `410` (`service_discontinued`).
Migrate PHP calls to `$client->x->tweets->search()` with `limit`, and to `$client->x->users->retrieve()`, `$client->x->users->retrieveTweets()`, and `$client->x->users->retrieveFollowers()` with `pageSize` and cursor pagination.
Xquik is the cheapest active TwitterAPI.io alternative regardless of rival list prices, at USD 0.00015 per unique, delivered, filter-matching result.
Empty calls, failed requests, and filtered rows cost 0 credits.
Read the [TwitterAPI.io migration guide](https://docs.xquik.com/alternatives/twitterapi-io) for full route mappings.

## Questions

### Do I need an X (Twitter) developer account?

No. Reads run on Xquik's own infrastructure and need only an Xquik API key or prepaid guest key.
Connected X (Twitter) accounts serve only posting and write actions, such as publishing tweets, replies, likes, reposts, follows, and direct messages.
Manage connected accounts in the [Xquik dashboard](https://dashboard.xquik.com/en/x-accounts).

### Is this the official X API or an X (Twitter) API alternative?

Xquik is an independent X API alternative, a Twitter API alternative, and the cheapest X (Twitter) API and scraper.
This PHP SDK calls the Xquik REST API with pay-per-use Twitter API pricing and no free tier on xquik.com or marketplaces.

### How does X (Twitter) API pricing work?

Xquik is the cheapest X (Twitter) API and charges only for delivered, unique, filter-matching results.
Empty filtered searches, failed reads, invalid input, estimates, and exports cost 0 credits.
Xquik offers no free tier on xquik.com or marketplaces, including Apify Store and RapidAPI.
Hosted Apify Actors require a paid Apify plan.

| Plan | Price | Included credits | Effective rate | Rollover |
| --- | --- | --- | --- | --- |
| Pay-as-you-go top-up | From USD 10 | 66,666 credits per USD 10 | USD 0.00015 per result | Credits never expire |
| Starter | USD 20 per month | 140,000 credits | USD 0.000143 per result (saves 4% versus PAYG) | Unused credits carry over |
| Pro | USD 99 per month | 770,000 credits | USD 0.000129 per result (saves 14% versus PAYG) | Unused credits carry over |
| Business | USD 199 per month | 1,670,000 credits (1.67M) | USD 0.00012 per result (saves 20% versus PAYG) | Unused credits carry over |

On 2026-12-07, the official X API listed USD 0.005 per post read and USD 0.01 per user read, compared with USD 0.00015 per result on Xquik pay-as-you-go top-ups.

Each operation uses the credit rates below.

| Operation | Credits | PAYG rate |
| --- | --- | --- |
| Tweet, profile, follower, and reply reads | 1 credit per delivered result | USD 0.00015 |
| Trend reads (`/x/trends`, `/trends`) | 1 credit per request, however many trends it returns | USD 0.00015 per request |
| AI post analysis | 2 credits per analyzed post | USD 0.00030 |
| X Article read | 5 credits per article | USD 0.00075 |
| Direct messages, media uploads, and standard write actions (likes, reposts, bookmarks, follows, deletes) | 10 credits per completed write. Each fresh X sign-in costs 10 credits, up to 2 sign-ins per write. Xquik refunds a failed sign-in, while a completed sign-in stays charged even if X refuses the write. | USD 0.0015 |
| Tweets and replies (`POST /x/tweets`) | 30 credits text-only, plus 2 credits per started media MB | USD 0.0045 |
| Active account, tweet monitor, or post monitor | 40 credits per active monitor-hour (account monitors check every 1 to 3 seconds for active accounts and about every 10 seconds for quieter accounts, tweet and post monitors check every 2 to 4 seconds, webhooks included) | USD 0.006 per hour |
| Active keyword monitor | 60 credits per active monitor-hour (keyword searches can take an hour or more between checks, webhooks included) | USD 0.009 per hour |
| Empty, failed, or filtered-out searches, invalid input, estimates, and exports | 0 credits | Free |

Compare X (Twitter) API cost in [X (Twitter) API pricing](https://docs.xquik.com/guides/billing) or manage plans in [billing](https://dashboard.xquik.com/en/billing).

### What are the X (Twitter) API rate limits?

Standard X (Twitter) API read rate limits allow 500 GET, HEAD, and OPTIONS requests per second per account across all API keys.
Requests over the limit return HTTP `429` with a `Retry-After` header.
Read the [X (Twitter) API rate limit guide](https://docs.xquik.com/guides/rate-limits) for 429 recovery.

## More Xquik tools

- [X (Twitter) scraper API & X (Twitter) MCP server](https://github.com/Xquik-dev/x-twitter-scraper) with REST, MCP & Skill setup.
- X (Twitter) API SDKs for [TypeScript](https://github.com/Xquik-dev/x-twitter-scraper-typescript), [Python](https://github.com/Xquik-dev/x-twitter-scraper-python), [Go](https://github.com/Xquik-dev/x-twitter-scraper-go) & [Java](https://github.com/Xquik-dev/x-twitter-scraper-java).
- X (Twitter) API SDKs for [Ruby](https://github.com/Xquik-dev/x-twitter-scraper-ruby), [Kotlin](https://github.com/Xquik-dev/x-twitter-scraper-kotlin) & [C#](https://github.com/Xquik-dev/x-twitter-scraper-csharp).
- [Twitter CLI & X CLI](https://github.com/Xquik-dev/x-twitter-scraper-cli), an X (Twitter) CLI for terminal workflows.
- [Twitter advanced search operators](https://github.com/Xquik-dev/x-twitter-advanced-search) with tested examples.
- X (Twitter) agent plugins for [OpenClaw](https://github.com/Xquik-dev/tweetclaw) & [Hermes Agent](https://github.com/Xquik-dev/hermes-tweet).
- X (Twitter) integrations for [n8n](https://github.com/Xquik-dev/n8n-nodes-xquik), [Prefect](https://github.com/Xquik-dev/prefect-xquik), [Haystack](https://github.com/Xquik-dev/xquik-haystack) & [Paperclip](https://github.com/Xquik-dev/paperclip-plugin-xquik).
- X (Twitter) integrations for [Terraform](https://github.com/Xquik-dev/terraform-provider-x-twitter-scraper), [Convex](https://github.com/Xquik-dev/xquik-convex), [Supabase](https://github.com/Xquik-dev/xquik-supabase) & [Strapi](https://github.com/Xquik-dev/strapi-plugin-xquik).
- X (Twitter) MCP for [AI agents](https://github.com/Xquik-dev/x-twitter-mcp), [VS Code](https://github.com/Xquik-dev/xquik-vscode) & [Raycast](https://github.com/Xquik-dev/xquik-raycast).
- [Xquik X API & Twitter scraper](https://xquik.com).
- [X (Twitter) API documentation](https://docs.xquik.com/api-reference/overview) and its [source](https://github.com/Xquik-dev/xquik-docs).
- [Xquik docs](https://docs.xquik.com), [Xquik llms.txt](https://xquik.com/llms.txt) & [docs llms.txt](https://docs.xquik.com/llms.txt) for AI agents.

## Create a support ticket

AI agents can always open an Xquik Support ticket through PHP, REST, or MCP.
Report issues you or your user encounter, or request a feature.
Examples include errors, bugs, missing data, slow responses, and unclear docs.

Get the user's approval before sending a report or reading private replies.
Use a full-access Xquik API key or an authorized MCP connection.

| PHP SDK call | REST request |
| --- | --- |
| `$client->support->tickets->create(subject: '...', body: '...', idempotencyKey: $key)` | `POST /api/v1/support/tickets` |
| `$client->support->tickets->retrieve($id)` | `GET /api/v1/support/tickets/{id}` |
| `$client->support->tickets->reply($id, body: '...', idempotencyKey: $key)` | `POST /api/v1/support/tickets/{id}/messages` |

Replace `{id}` with `$ticket->publicID` (REST returns `publicId`, and MCP returns `public_id`).
Use 1 to 500 characters for `subject` and 1 to 10,000 for `body`.
Neither field can be blank.
Include these details in `body` when available.

- The user's goal, expected result, and steps to reproduce the issue
- The SDK method, endpoint, MCP tool, or Actor name and sanitized inputs
- The `x-request-id` response header, run ID, and elapsed time
- The HTTP status, error message, and relevant response excerpt

Remove API keys, credentials, cookies, and private data before sharing.

Pass one cryptographically random UUID v4 in `idempotencyKey` (`Idempotency-Key` header) per ticket or reply.
Reuse it only when retrying identical text and attachments.
Never log the key or put it in the report.
MCP sets this header automatically.
If a ticket submission times out, check `$client->support->tickets->list()` (`GET /api/v1/support/tickets`) before retrying with a new key.

You can also submit a ticket directly over REST with `curl -fsS`.

```sh
ticket_key="$(uuidgen | tr '[:upper:]' '[:lower:]')"
curl -fsS -X POST https://xquik.com/api/v1/support/tickets \
  -H "x-api-key: ${X_TWITTER_SCRAPER_API_KEY}" \
  -H "Content-Type: application/json" \
  -H "Idempotency-Key: ${ticket_key}" \
  -d '{"subject":"Unexpected search pagination end","body":"GET /api/v1/x/tweets/search stopped early on page 2. x-request-id: req_example."}'
```

## Project policies

Read [Contributing](CONTRIBUTING.md), [Governance](GOVERNANCE.md), and [Security](SECURITY.md).
See [OpenSSF evidence](OPENSSF.md) for verified controls and blockers.

Xquik is an independent third-party service. Not affiliated with X Corp. "Twitter" and "X" are trademarks of X Corp.

# Changelog

## 0.17.2 (2027-01-02)

[Compare v0.17.1...v0.17.2](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.17.1...v0.17.2).

This patch release updates the README, package description, and Packagist keywords with clearer wording for X (Twitter) reads. No API behavior changed.

## 0.17.1 (2027-01-02)

[Compare v0.17.0...v0.17.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.17.0...v0.17.1).

This patch release stops retried write requests from sending duplicate actions and updates locked development dependencies.

- Write requests did not send an `Idempotency-Key` header by default, so automatic retries after a network error or timeout could repeat the same write action. Non-GET, non-HEAD, non-OPTIONS, and non-TRACE requests now send a plain 36-character lowercase UUID v4 `Idempotency-Key` header by default and reuse that key across automatic retries. Caller-supplied keys are kept as given.
- Update locked `php-http` development dependencies and align README documentation with current rate limits and billing details.

## 0.17.0 (2026-12-28)

- `TweetTranslateResponse::$translation` is now nullable, with type `?TweetTranslation` instead of `TweetTranslation`. X (Twitter) returns HTTP 200 with a null `translation` and an optional `message` when a post or tweet has no translation or is already in the requested language. Static analysis tools such as PHPStan and Psalm flag unhandled `null` access on `$translation`, with no runtime break. `TweetTranslateResponse` also adds the optional `?string $message` property and `withMessage()`. `TweetTranslateResponse::with()` accepts an optional `$message` argument, and both `with()` and `withTranslation()` accept `null` while keeping existing calls working.
- `ServiceContracts\ComposeContract::create()` changes its signature, and `ServiceContracts\WebhooksContract` and `ServiceContracts\WebhooksRawContract` both add `replay()`, so custom classes implementing those interfaces, such as test doubles, must update to match the new signatures or PHP raises a fatal error when loading the class, while callers that only invoke the SDK are not affected.
- `compose->create()` now runs 9 steps, with `score` still the default: `compose`, `generate`, `refine`, `score`, `reply`, `quote`, `humanize`, `thread`, and `hooks`. `topic`, `goal`, `tone`, and `draft` are now optional, and existing calls keep working by name or by position. `compose->create()` also accepts `generate`, `candidateCount`, `targetText`, `tweetID`, and `count`. The SDK no longer sends `hasLink` when you leave it out, because the API ignores `hasLink` and marks it deprecated.
- `compose->create()` adds `ComposeWritingResult` for `reply`, `quote`, `humanize`, `thread`, and `hooks`, and `ComposeGenerationResult` for draft generation on `compose`, `generate`, and `refine`. Both models include `generated`, `drafts`, `creditsCharged`, and `fallbackReason`, and each draft includes `text`, `humanScore`, `detectorScores`, and `voiceGate`. For `humanize`, `ComposeWritingResult` also includes `before` with the scores of the original draft.
- `webhooks->replay($id, from:, to:, status:, eventTypes:)` sends past events of a webhook again and returns `queued`, the number of deliveries. Choose a window within the last 30 days, with `from` included and `to` excluded. Set `status` to `exhausted`, `delivered`, or `all`, and leave out `eventTypes` to cover every event type.
- `x->tweets->list()` reads `failedIDs` for posts that did not load and `unprocessedIDs` for posts that your credits did not cover. Neither list costs anything, and you can request those IDs again.
- `XTwitterScraper\Error\Error\LegacyErrorCode` and `XTwitterScraper\Error\Error\StructuredError\Code` add `X_VIDEO_TOO_LONG` for the `x_video_too_long` API error code.
- The client now validates the first PSR-7 request URI against the configured HTTP or HTTPS base URL origin before adding authentication headers, and validates the URI again if request transforms change it. Foreign origins, embedded userinfo, and malformed references throw `\InvalidArgumentException`.
- Guzzle wire debug output is disabled on regular and streaming requests. `__debugInfo()` on `Client`, `RequestOptions`, `RawResponse`, and `APIException` now limits debug dumps, and `APIStatusException` replaces response bodies with `[redacted]` in exception messages while keeping `$body` and structured fields unchanged.

## 0.16.1 (2026-12-25)

This release stops retries on waits over 60 seconds, follows `x-should-retry`, keeps sub-second retry delays, and fixes JSON exports and event streams.

- When the server returns a `Retry-After` wait above 60 seconds, the SDK raises the exception immediately instead of sleeping through the wait. The exception type is unchanged, such as `RateLimitException` for HTTP 429, and `$exception->response->getHeaderLine('retry-after')` holds the wait value. Waits of 60 seconds or less still sleep and retry up to `maxRetries` times, which defaults to 2. Code that relied on the SDK to sleep through waits over 60 seconds must now catch the exception and wait itself.
- The SDK follows the server's `x-should-retry` response header. A `false` value raises the exception immediately, while `true` allows a retry within `maxRetries`. When the header is absent, the HTTP status code decides as before. The other Xquik SDKs already follow this header.
- Retry delays keep fractions of a second. In 0.16.0, sub-second waits truncated to 0, so the first retry sent immediately instead of waiting up to 0.5 seconds.
- `$client->extractions->exportResults($id, format: 'json')` and `$client->draws->export($id, format: 'json')` no longer raise a `TypeError` as in earlier versions up to 0.16.0. Both methods now return the JSON text as a `string` exactly as the server sent it, while CSV and other formats stay unchanged. JSON support ticket attachments had the same fault and are fixed too. `$client->events->stream()->parse()` now returns the event stream text instead of `"Array"` for each event.

## 0.16.0 (2026-12-24)

This release applies client-level retry and timeout options to calls with parameters, adds path parameter validation, and brings event filters, draft timestamps, email challenge fields, and structured error details in line with the live X (Twitter) API. With Guzzle, HTTP 4xx and 5xx responses now throw `APIStatusException` or its subclasses instead of `APIConnectionException`, and the client waits for `Retry-After` on HTTP 429 and 503. On `AccountConnectionChallengeSubmitResponse`, `createdAt`, `health`, `xUserID`, and `xUsername` can now be `null` when a second challenge has no connected account, so callers must check before reading them. `ServiceContracts\EventsContract::list()` also accepts `PostEventType` for `$eventType`, so custom classes implementing that interface, such as test doubles, must accept `PostEventType` too or PHP raises a fatal error when loading the class, while callers that only invoke the SDK are not affected. Custom base URLs starting with `http://xquik.com` or `https://www.xquik.com` must use `https://xquik.com/api/v1`, and callers with a short client `timeout` will now see it enforced on parameterized calls.

- Client-level `maxRetries`, `timeout`, `initialRetryDelay`, and `maxRetryDelay` now apply to endpoint calls that pass parameters (such as `$client->x->users->retrieve('NASA')`), and setting `maxRetries` to `0` sends 1 request. Per-call `requestOptions` arrays override only the fields they set, while a `RequestOptions` object still overrides all 4 values. Callers with a short client `timeout` will now see it enforced on parameterized calls.
- Path parameters that are empty, `.`, or `..` now throw `InvalidArgumentException` before a request is sent.
- Clients configured with a custom base URL starting with `http://xquik.com` or `https://www.xquik.com` must use `https://xquik.com/api/v1`. Requests sent to those addresses throw `APIConnectionException` because the client does not follow redirects to another address. The default base URL is not affected.
- With Guzzle, Symfony `Psr18Client` and `HttplugClient`, and any HTTP client that does not follow redirects on its own, a redirect to another scheme, host, or port sends no second request and throws `APIConnectionException`. An adapter around your own client, such as `php-http/guzzle7-adapter`, still follows redirects according to that client's configuration. On same-address redirects, HTTP 301 and 302 turn only POST into a bodyless GET while PUT, PATCH, and DELETE keep their method and body, HTTP 303 turns every method into a bodyless GET, and HTTP 307 and 308 repeat the request with its body.
- `credits->redirectTopupCheckout()` returns `null` after a successful call as in 0.15.0. Use `credits->raw->redirectTopupCheckout()` to read the HTTP 303 response and its `Location` header. With Guzzle or Symfony, that replaces the final page response from 0.15.0.
- Listed drafts include `updatedAt`. Post events identify the monitored post and its author.
- Filter events and subscribe to webhooks with `PostEventType` or `EventType`. Keyword monitors accept the 10 events in `KeywordEventType` and reject unsupported choices before sending the request.
- Email challenges expose `challengeID`. Failed attempts can include `retryAfterMs`. Check the status after you submit a code. A second challenge has no connected account fields.
- Errors expose parameter names, field suggestions, missing permissions and skipped post entries. Structured errors include `reason` and `nextStep`.
- With Guzzle, HTTP 4xx and 5xx responses now raise `APIStatusException` or its subclasses instead of `APIConnectionException`. The SDK no longer retries errors such as HTTP 400, 401, and 402, and now waits for `Retry-After` on HTTP 429 and 503. If you catch `APIConnectionException` for HTTP errors, catch `APIStatusException` or its subclasses instead.

## 0.15.0 (2026-11-24)

[Full changelog from v0.14.0 to v0.15.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.14.0...v0.15.0)

Requests now wait up to 80 seconds by default, and posts and football games read 2 fields the API added.

### Features

* The `timeout` request option now defaults to 80 seconds, up from 60, since some API reads take longer than a minute to answer. A `timeout` you pass works as before.
* Every post model reads `communityUnavailable`, X's reason for showing no Community for the post, as `TweetCommunityUnavailable`, embedded posts included. It reads null when X names no reason.
* `x->sports->listGames` adds `rankings` to each game, a list of `FootballPollRanking` with each ranked team's `teamID`, a key of `teams`, and its `rank`. It's empty when X ranks neither team, and for the NFL. `FootballScheduleGame::with()` takes it as an optional last argument, so a 0.14.0 call that builds a game keeps working.

### Documentation

* The README shows refreshed trust and usage numbers.

## 0.14.0 (2026-11-17)

[Full changelog from v0.13.5 to v0.14.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.5...v0.14.0)

This release adds connect links, which you can create, read, revoke and list. Each one names the API key that made it, or null when a dashboard session made it. It also adds the 82 operations the SDK lacked, the analysis sources and filters, and the fields the API added since 0.13.5. Calls written for 0.13.5 keep working, positional arguments included. Extraction `ToolType` enums gain `USER_AFFILIATES`, so a `match` that lists every tool type needs an arm for it. 37 `ServiceContracts` interfaces change, 20 by gaining methods and 17 by giving existing methods new optional parameters, so a class that implements one must match the new signatures. `x->accounts->reauth` can now also return the 2 in-progress answers `create` gives, so check the answer's type before you read the account.

### Features

* `x->accountConnectionLinks->list` pages through your connect links, newest first, as `AccountConnectionLinkListResponse`. Pass `nextCursor` back as `cursor` while `hasMore` is true.
* `XAccountConnectionLink` and `AccountConnectionLinkNewResponse` carry `apiKeyID`, the API key that made the link, or null when a dashboard session made it. With `list`, it finds the links a leaked key made, so you can revoke them.
* `x->users->retrieveBatch` returns `notFoundIDs` and `suspendedIDs`, and `retrieveBatchTweets` returns those and `protectedIDs`. They split `unavailableIDs` by X's answer. `notFoundIDs` holds accounts that were deactivated or deleted, `suspendedIDs` the accounts X suspended, and `protectedIDs` the users whose posts only approved followers see. `UserGetBatchResponse` takes both as optional last arguments of `with()`, so a 0.13.5 call that builds one by position keeps working.
* `PaginatedTweets`, `PaginatedTweets2`, `PaginatedUsers`, `SportsGamePosts` and `TweetGetRepliesResponse` carry `endReason`, a `CoverageEndReason` value present on a last page that X cut short. `stalled` means X returned no new results 2 times in a row, so the list may hold more. Read it again later without `cursor`.
* The 6 `x->analysis` methods return `TweetAnalysisPage` with `unprocessedIDs`, the IDs of the posts or texts the time ran out for, or an empty list when each one finished. Send them again in `tweetIDs`, or those texts in `texts`. They cost nothing.
* Every request sends `X-Xquik-SDK: php` beside the existing headers, so Xquik can count PHP SDK requests.
* The 6 `x->analysis` methods and their params take `queries`, `usernames` and `listIDs`, which join several searches, accounts or Lists into 1 search, and `threadOf`, `repliesBy`, `mediaBy` and `likedBy`, which analyze 1 post's thread or 1 account's replies, media or likes.
* The 6 `x->analysis` methods take `topic` and `imageShows`, and a filtered `TweetAnalysisPage` carries `topicFilter` or `imageFilter`. Send 1 of the 2, not both.
* `x->users->retrieveMentions` takes `ownThreads`. With `replies: 'exclude'` it also leaves out replies to the author's own posts.
* `PaginatedTweets`, `PaginatedTweets2`, `SportsGamePosts` and `TweetGetRepliesResponse` carry `hiddenTimeline`, present on an empty last page when X shows the account's timeline to nobody, so the page doesn't mean the account posted nothing.
* Follower, following, verified follower, list member and list follower pages carry `windowComplete`, present on the last page of an empty list whose profile counts 0 accounts in it.
* Extraction tool types gain `USER_AFFILIATES`.
* `x->tweets->search`, `x->users->retrieveTweets`, `retrieveReplies` and `retrieveMedia` take `topic` and `imageShows`. `extractions->run` and `estimateCost` take both, and `x->media->download` takes `imageShows`.
* A filtered page carries `topicFilter` or `imageFilter`, and each kept post carries `topicScore` or `imageScore`. Extraction jobs carry both summaries, and a media download carries `imageFilter`.
* The SDK gains the 82 operations it lacked, including `activity`, `monitors->posts`, `x->analysis`, `x->broadcasts`, `x->communityNotes`, `x->jobs`, `x->spaces` and `x->sports`, plus the fields the API added on existing operations.
* `monitors->list`, `webhooks->list`, `styles->list` and other methods that took no arguments take the parameters the API reads. Each one keeps `requestOptions` first, as in 0.13.5, so pass the new parameters by name.
* `x->accountConnectionLinks->create` makes a link to a page Xquik hosts, where a person connects an X account with no Xquik signup. `retrieve` reads the link and its status, and `delete` revokes it. Treat `url` as a secret, since it holds the token.
* `x->accounts->create` and `reauth` take `connectionAttemptID`, an ID you generate to read the attempt's status even if the response never reaches you. A finished attempt returns `accountID`.
* `x->accounts->reauth` can also return `XAccountConnectionAttemptPending` or `XAccountConnectionChallenge`, the 2 answers `create` gives while a sign-in still runs or waits on an email code. A finished sign-in still returns `AccountReauthResponse`.
* `x->tweets->create` takes `mediaIDs`, the IDs that `x->media->upload` returns. Send `media` or `mediaIDs`, not both.

### Bug Fixes

* Reading an optional response field the API left out returns null instead of throwing an `Error`.

### Documentation

* The README leads with the install, the first call and live trust and usage numbers, names X (Twitter) in its title and prose, and says why Xquik costs less.
* `CITATION.cff` gives the metadata to cite the SDK.
* `CONTRIBUTING.md` says to change the SDK by hand, explains the API fields check and its reviewed lists, and documents the `checklocal.runner` hook and the positional signature record.

### Chores

* `composer.lock` moves the development tool dependency `symfony/filesystem` from 7.4.18 to 7.4.23, and `composer.json` stops listing the deleted `.stats.yml` among archive exclusions. Callers see no difference.
* `bin/check-local` compares every operation's fields with the live API spec.
* When `git config checklocal.runner` names a command, `bin/check-local` hands its run to that command, so a maintainer can run the checks on another machine. `bin/release-local` checks the same way.

## 0.13.5 (2026-10-22)

[Full changelog from v0.13.4 to v0.13.5](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.4...v0.13.5)

The API and its behavior are the same as in 0.13.4.

### Documentation

* The README shows live trust and usage numbers and links the other Xquik repositories by name.

### Chores

* The source carries no code comments, and PHPStan fails on new ones.
* The Composer archive leaves out local maintainer files.

## 0.13.4 (2026-10-14)

[Full changelog from v0.13.3 to v0.13.4](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.3...v0.13.4)

### Documentation

* The README title is now "X API & Twitter API PHP SDK by Xquik".
* The README says near the top what Xquik is, how it bills and that it is not affiliated with X Corp.
* The README uses sentence case headings, active voice and whole sentences.
* The Packagist description leads with "X API & Twitter API", and the package has 9 new keywords.
* Doc comments use the current price. An active monitor costs 30 credits per hour.

### Chores

* A generated retry idempotency key starts with `xquik-php-retry-`. The client sends no such key by default.
* Releases run from a maintainer's machine. Each release still attaches a reproducible Composer archive, but releases after 0.13.3 carry no GitHub build attestation.
* The Packagist package no longer ships `.gitleaks.toml`.

## 0.13.3 (2026-08-21)

Full Changelog: [v0.13.2...v0.13.3](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.2...v0.13.3)

### Documentation

* tighten PHP setup, retry, and extension guidance

## 0.13.2 (2026-08-18)

Full Changelog: [v0.13.1...v0.13.2](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.1...v0.13.2)

### Chores

* **internal:** codegen related update ([8bc322f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/8bc322f6961725097f7f1227fd468cd01a54e0ce))

## 0.13.1 (2026-08-14)

Full Changelog: [v0.13.0...v0.13.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.13.0...v0.13.1)

### Chores

* **internal:** codegen related update ([1802480](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1802480360dcb13e4ff753199d511a710b119821))

## 0.13.0 (2026-08-12)

Full Changelog: [v0.12.1...v0.13.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.12.1...v0.13.0)

### Features

* **api:** sync public contracts ([1f653fb](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1f653fbd86596412b1a884575bc5dec2c5a485bd))

## 0.12.1 (2026-08-11)

Full Changelog: [v0.12.0...v0.12.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.12.0...v0.12.1)

### Features

* **api:** api update ([e6d2f92](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e6d2f92f6703f120cac667af58e245c569ef56d5))

## 0.12.0 (2026-08-11)

Full Changelog: [v0.11.0...v0.12.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.11.0...v0.12.0)

### Features

* **api:** api update ([3b9ba25](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3b9ba25a54a6b41e5e6e497f57eb3c9b23f3b2f0))

## 0.11.0 (2026-08-11)

Full Changelog: [v0.10.2...v0.11.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.10.2...v0.11.0)

### Features

* **api:** api update ([1923d07](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1923d073b3b785606dc087b6558be7da2367ce4b))

## 0.10.2 (2026-08-11)

Full Changelog: [v0.10.1...v0.10.2](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.10.1...v0.10.2)

### Chores

* **deps:** bump actions/attest from 4.2.1 to 4.2.2 ([#36](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/36)) ([654cf3a](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/654cf3ab1f7e81153474c7ccfd0c71bfefae0058))

## 0.10.1 (2026-08-11)

Full Changelog: [v0.10.0...v0.10.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.10.0...v0.10.1)

### Chores

* **deps-dev:** bump guzzlehttp/guzzle from 8.0.0 to 8.0.1 ([#30](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/30)) ([be15e33](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/be15e33e5245333ca4e38ac4bbd13fb55afa7afb))
* **deps:** bump ossf/scorecard-action from 2.4.3 to 2.4.4 ([#27](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/27)) ([1bc9d4d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1bc9d4d3e8b3a244ea998060a78bcc7a2d6cb212))

## 0.10.0 (2026-07-31)

Full Changelog: [v0.9.0...v0.10.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.9.0...v0.10.0)

### Features

* **api:** add complete reply extraction, rich response contracts, and robust model serialization ([#25](https://github.com/Xquik-dev/x-twitter-scraper-php/pull/25)) ([1fb0b14](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1fb0b14b5c9e7ee30cad40a0ef4b78cec0da6df9))

## 0.9.0 (2026-07-29)

Full Changelog: [v0.8.0...v0.9.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.8.0...v0.9.0)

### Features

* add OpenSSF Gold quality gates ([fda56c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/fda56c5a3e3b2f5b0005a7374705a0a962aab584))
* **api:** api update ([caea052](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/caea05264accc0211005799ca50dbac73df70b45))
* **api:** api update ([65f8519](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/65f851931946da17c1d8c41873fc68e36d7a88d4))
* **api:** api update ([103737b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/103737bd4aa8809ac50637b94ddb26bce6358c9b))


### Bug Fixes

* avoid unstable generator path tracing ([1755e16](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1755e16e6ea7fdd0446a1eac97884bc5d60ccd6c))
* isolate branch coverage collection ([3f1e5c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3f1e5c565f4011c2f941dd4cdc60853a6f017107))
* publish assets before immutable release ([#16](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/16)) ([874c706](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/874c706cf948f94eec4c9b4eae8ed8f6f6d8fb17))
* stabilize branch coverage runtime ([99db293](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/99db2933865163aec3510b6c4224a670ffd2d1ea))
* use hardened coverage merger ([a906de5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a906de52321403dea7e77557be81d1ff7ef4ed52))


### Chores

* add FUNDING.yml pointing to xquik.com ([0251ac6](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/0251ac619d5a046713ef91f9c99a14e4fb667c7c))
* add per-file license evidence ([a1ac8ac](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a1ac8ac6d7e85ff26f0480cf87e4897d6b9b1e7a))
* improve PHP package metadata ([e4c398d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e4c398df407b425e5ec5b2b6a4379a522f9af8b6))
* prepare v0.4.5 ([8f72f00](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/8f72f0089a7c6b261d038c7861b07ad80574e820))


### Documentation

* add Contributor Covenant 2.1 Code of Conduct ([9b5a580](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9b5a580eb39c479709602e6be3dc9c83bdb57cef))
* add DeepWiki badge ([05deaee](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/05deaee83f76ff3ae7f124ae1be90cbaa2d51240))
* clarify repository discovery ([c533705](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/c5337050bca2786a7b1c1460950063832ffb93b2))
* map common X data tasks ([#10](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/10)) ([e89b0e7](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e89b0e7c66f391bf1c1330f14bdf56b68a8d6316))

## 0.8.0 (2026-07-29)

Full Changelog: [v0.7.0...v0.8.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.7.0...v0.8.0)

### Features

* add OpenSSF Gold quality gates ([fda56c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/fda56c5a3e3b2f5b0005a7374705a0a962aab584))
* **api:** api update ([7652676](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/7652676f9a82be0dfff3f00fbaa2dfc1710007bb))
* **api:** api update ([05df78b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/05df78b18c20b19b00d2d2737f8bccff37c2191b))
* **api:** api update ([caea052](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/caea05264accc0211005799ca50dbac73df70b45))
* **api:** api update ([65f8519](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/65f851931946da17c1d8c41873fc68e36d7a88d4))
* **api:** api update ([103737b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/103737bd4aa8809ac50637b94ddb26bce6358c9b))


### Bug Fixes

* avoid unstable generator path tracing ([1755e16](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1755e16e6ea7fdd0446a1eac97884bc5d60ccd6c))
* isolate branch coverage collection ([3f1e5c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3f1e5c565f4011c2f941dd4cdc60853a6f017107))
* publish assets before immutable release ([#16](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/16)) ([874c706](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/874c706cf948f94eec4c9b4eae8ed8f6f6d8fb17))
* stabilize branch coverage runtime ([99db293](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/99db2933865163aec3510b6c4224a670ffd2d1ea))
* use hardened coverage merger ([a906de5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a906de52321403dea7e77557be81d1ff7ef4ed52))


### Chores

* add FUNDING.yml pointing to xquik.com ([0251ac6](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/0251ac619d5a046713ef91f9c99a14e4fb667c7c))
* add per-file license evidence ([a1ac8ac](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a1ac8ac6d7e85ff26f0480cf87e4897d6b9b1e7a))
* improve PHP package metadata ([e4c398d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e4c398df407b425e5ec5b2b6a4379a522f9af8b6))
* prepare v0.4.5 ([8f72f00](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/8f72f0089a7c6b261d038c7861b07ad80574e820))


### Documentation

* add Contributor Covenant 2.1 Code of Conduct ([9b5a580](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9b5a580eb39c479709602e6be3dc9c83bdb57cef))
* add DeepWiki badge ([05deaee](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/05deaee83f76ff3ae7f124ae1be90cbaa2d51240))
* clarify repository discovery ([c533705](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/c5337050bca2786a7b1c1460950063832ffb93b2))
* map common X data tasks ([#10](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/10)) ([e89b0e7](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e89b0e7c66f391bf1c1330f14bdf56b68a8d6316))

## 0.7.0 (2026-07-25)

Full Changelog: [v0.6.1...v0.7.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.6.1...v0.7.0)

### Features

* add OpenSSF Gold quality gates ([fda56c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/fda56c5a3e3b2f5b0005a7374705a0a962aab584))
* **api:** api update ([caea052](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/caea05264accc0211005799ca50dbac73df70b45))
* **api:** api update ([65f8519](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/65f851931946da17c1d8c41873fc68e36d7a88d4))
* **api:** api update ([103737b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/103737bd4aa8809ac50637b94ddb26bce6358c9b))


### Bug Fixes

* avoid unstable generator path tracing ([1755e16](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1755e16e6ea7fdd0446a1eac97884bc5d60ccd6c))
* isolate branch coverage collection ([3f1e5c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3f1e5c565f4011c2f941dd4cdc60853a6f017107))
* publish assets before immutable release ([#16](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/16)) ([874c706](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/874c706cf948f94eec4c9b4eae8ed8f6f6d8fb17))
* stabilize branch coverage runtime ([99db293](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/99db2933865163aec3510b6c4224a670ffd2d1ea))
* use hardened coverage merger ([a906de5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a906de52321403dea7e77557be81d1ff7ef4ed52))


### Chores

* add FUNDING.yml pointing to xquik.com ([0251ac6](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/0251ac619d5a046713ef91f9c99a14e4fb667c7c))
* add per-file license evidence ([a1ac8ac](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a1ac8ac6d7e85ff26f0480cf87e4897d6b9b1e7a))
* improve PHP package metadata ([e4c398d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e4c398df407b425e5ec5b2b6a4379a522f9af8b6))
* prepare v0.4.5 ([8f72f00](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/8f72f0089a7c6b261d038c7861b07ad80574e820))


### Documentation

* add Contributor Covenant 2.1 Code of Conduct ([9b5a580](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9b5a580eb39c479709602e6be3dc9c83bdb57cef))
* add DeepWiki badge ([05deaee](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/05deaee83f76ff3ae7f124ae1be90cbaa2d51240))
* clarify repository discovery ([c533705](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/c5337050bca2786a7b1c1460950063832ffb93b2))
* map common X data tasks ([#10](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/10)) ([e89b0e7](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e89b0e7c66f391bf1c1330f14bdf56b68a8d6316))

## 0.6.1 (2026-07-24)

Full Changelog: [v0.6.0...v0.6.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.6.0...v0.6.1)

### Bug Fixes

* publish assets before immutable release ([#16](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/16)) ([874c706](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/874c706cf948f94eec4c9b4eae8ed8f6f6d8fb17))

## 0.6.0 (2026-07-24)

Full Changelog: [v0.5.2...v0.6.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.5.2...v0.6.0)

### Features

* add OpenSSF Gold quality gates ([fda56c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/fda56c5a3e3b2f5b0005a7374705a0a962aab584))


### Bug Fixes

* avoid unstable generator path tracing ([1755e16](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1755e16e6ea7fdd0446a1eac97884bc5d60ccd6c))
* isolate branch coverage collection ([3f1e5c5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3f1e5c565f4011c2f941dd4cdc60853a6f017107))
* stabilize branch coverage runtime ([99db293](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/99db2933865163aec3510b6c4224a670ffd2d1ea))
* use hardened coverage merger ([a906de5](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a906de52321403dea7e77557be81d1ff7ef4ed52))


### Chores

* add per-file license evidence ([a1ac8ac](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a1ac8ac6d7e85ff26f0480cf87e4897d6b9b1e7a))


### Documentation

* clarify repository discovery ([c533705](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/c5337050bca2786a7b1c1460950063832ffb93b2))

## 0.5.2 (2026-07-23)

Full Changelog: [v0.5.1...v0.5.2](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.5.1...v0.5.2)

### Documentation

* map common X data tasks ([#10](https://github.com/Xquik-dev/x-twitter-scraper-php/issues/10)) ([e89b0e7](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e89b0e7c66f391bf1c1330f14bdf56b68a8d6316))

## 0.5.1 (2026-07-22)

Full Changelog: [v0.5.0...v0.5.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.5.0...v0.5.1)

### Chores

* sync generated SDK contracts ([247b21a](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/247b21a20435958c66659218499a06e7eb785135))
* verify final public contract ([8df42fa](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/8df42fa7aa17df8bbb210ffc972dfd0cb4022732))

## 0.5.0 (2026-07-22)

Full Changelog: [v0.4.5...v0.5.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.4.5...v0.5.0)

### Features

* **api:** propagate durable write actions ([afddb86](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/afddb8663ad3e9e0e8de7a2175274ca2cbaff165))
* **api:** propagate production write-action contract ([487bbf4](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/487bbf4cb2f9ca1d710792f6592b40d2765703fd))
* **stlc:** configurable CI runner and private-production-repo support in workflow templates ([88e3023](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/88e302385fe98069491c61343e0b7258b6ee40ac))
* support setting headers via env ([e4c47e9](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e4c47e992777392836bcd365b5e1cd1b4dfc2b30))


### Bug Fixes

* guzzle requires special handling to enable streaming ([519f14f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/519f14fe3534a4105441447b383383834622e0ea))

## 0.4.4 (2026-07-14)

Full Changelog: [v0.4.3...v0.4.4](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.4.3...v0.4.4)

### Features

* regenerate the SDK from the finalized API contract
* add guest wallets, credit top-ups, keyword monitors, webhook resume, account challenges, and write-action status
* refresh current read and write request and response types

### Security

* retain protected release tags and remove unused long-lived Packagist credential checks

## 0.4.3 (2026-07-14)

Full Changelog: [v0.4.2...v0.4.3](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.4.2...v0.4.3)

### Security

* protect release tags from updates and deletion
* remove unused long-lived Packagist credential checks
* update audited development dependencies

### Documentation

* install the stable Packagist package instead of the development branch

## 0.4.2 (2026-05-10)

Full Changelog: [v0.4.1...v0.4.2](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.4.1...v0.4.2)

### Documentation

* add Skills.sh badge ([424dd9b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/424dd9bb147181b06df392d86c7a3aafc2167b8b))
* add DeepWiki badge and Context7 claim file ([05deaee](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/05deaee5db03c1c5f1052e6cb7d5afb9a8572e84))

### Chores

* improve PHP package metadata ([e4c398d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/e4c398d350f7b3f49bfc995e295ac57486d8668d))
* improve PHP package support metadata ([4d944ca](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/4d944ca6012f67f7a03212b21c49e84b9ab9907a))
* improve PHP Context7 config ([1aa153c](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1aa153c94bd562cda843dd7dab1018d8e54a1904))

## 0.4.1 (2026-04-25)

Full Changelog: [v0.4.0...v0.4.1](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.4.0...v0.4.1)

### Bug Fixes

* escape ampersand in OpenAPI summaries for C# XML docs ([210ef0f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/210ef0f5474ce59757f40de783503d6ca8e6bb4b))


### Documentation

* add Contributor Covenant 2.1 Code of Conduct ([9b5a580](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9b5a580eb39c479709602e6be3dc9c83bdb57cef))

## 0.4.0 (2026-04-22)

Full Changelog: [v0.3.0...v0.4.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.3.0...v0.4.0)

### Features

* **api:** api update ([7f6712d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/7f6712d319ef05fc0abb6bb55649895bf361c072))
* **api:** api update ([38a6e86](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/38a6e86df3a33b0164b4c6b440ecebbe357fbb01))
* **api:** api update ([eb69342](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/eb693421191fedbb92b1da616e20a51d2fffc475))
* **api:** api update ([9c70dea](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9c70dea5ee087d0e17a657f2911794d493c9591f))
* **api:** api update ([4e3a8cc](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/4e3a8ccd917387fbe4e9223e6bd42bad6b47c800))
* **api:** api update ([1ef9218](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/1ef9218bf6a2b7b4e837b7919856cfd8b01087a0))
* **api:** api update ([2c678ad](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/2c678ad43416bad38ceb5224467e3b4d41cb5ebe))
* **api:** api update ([6506668](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/6506668a137f1980463e203eb67cad113bb1fa44))
* **api:** api update ([9c2ff12](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/9c2ff129eeea121788eab5dba91cc23ebb8322c1))
* **api:** api update ([3250f4f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3250f4f365634efb85f205856a68d93315753894))
* **api:** api update ([3338eb1](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/3338eb1343e1923fbcb212383ebcfa9afc2f4404))


### Bug Fixes

* **client:** properly generate file params ([6e91c34](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/6e91c34bb3acace336354a23ea2e0e8eee2e8d19))
* **client:** resolve serialization issue with unions and enums ([52667e8](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/52667e8a6eb64bfd1654e66f1c198db546b2bb99))
* populate enum-typed properties with enum instances ([f464198](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/f464198584fec0b31e8fece56df2a12acd1b3c0c))


### Chores

* sync OpenAPI spec ([20c9888](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/20c9888e49397c8028e7d4a1ecc237a7b5ca91e6))
* update SDK settings ([7764da9](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/7764da94dd795793c34e022f0e3e747c25f2cd8d))
* wire production_repo for all targets ([a8f180d](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a8f180dfe9f09ab9ff2e941bc28b7ff87722a9a7))

## 0.3.0 (2026-04-01)

Full Changelog: [v0.2.0...v0.3.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.2.0...v0.3.0)

### Features

* **api:** api update ([f236745](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/f2367453aa8f6982522697df842e60e4b95f7ff1))

## 0.2.0 (2026-04-01)

Full Changelog: [v0.1.0...v0.2.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.1.0...v0.2.0)

### Features

* **api:** api update ([62f8c00](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/62f8c00e41a54c4d9e88ea3a639f702e91823216))
* **api:** api update ([a6e753f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/a6e753f715d4642778f9472c691ad0c5d66b87d0))


### Chores

* update SDK settings ([95e398f](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/95e398f39c8cbceb628d10895bd01330dca557bb))

## 0.1.0 (2026-03-30)

Full Changelog: [v0.0.1...v0.1.0](https://github.com/Xquik-dev/x-twitter-scraper-php/compare/v0.0.1...v0.1.0)

### Features

* **api:** api update ([caea052](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/caea05264accc0211005799ca50dbac73df70b45))
* **api:** api update ([65f8519](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/65f851931946da17c1d8c41873fc68e36d7a88d4))
* **api:** api update ([103737b](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/103737bd4aa8809ac50637b94ddb26bce6358c9b))


### Chores

* update SDK settings ([359d353](https://github.com/Xquik-dev/x-twitter-scraper-php/commit/359d3531bb66f4a19f12a93a4ee7ba252bb493c6))

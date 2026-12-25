<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose;

use XTwitterScraper\Compose\ComposeCreateParams\Goal;
use XTwitterScraper\Compose\ComposeCreateParams\MediaType;
use XTwitterScraper\Compose\ComposeCreateParams\Step;
use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Concerns\SdkParams;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * Uses xai-org/x-algorithm facts to compose and refine text. The score step checks text. It never predicts reach or engagement. Use reply or quote with targetText or a saved tweetId. Compose checks your gallery & monitor events first and never fetches from X. Use humanize to rewrite a draft. Use thread for 2 to 7 posts or hooks for 3 to 5 openings. Set generate to true on compose or refine to request drafts. Otherwise they return free guidance. Each post must pass the voice check. It must also score at least 55 of 100 on all 3 detectors & combined. Compose, generate & refine drop failing drafts and return the rest. Reply, quote, humanize, thread and hooks return every post or none. A request costs 1 credit if you receive any drafts. If no draft passes or the service fails, drafts is empty & free.
 *
 * @see XTwitterScraper\Services\ComposeService::create()
 *
 * @phpstan-type ComposeCreateParamsShape = array{
 *   step: Step|value-of<Step>,
 *   topic?: string|null,
 *   goal?: Goal|value-of<Goal>|null,
 *   styleUsername?: string|null,
 *   tone?: string|null,
 *   additionalContext?: string|null,
 *   callToAction?: string|null,
 *   mediaType?: null|MediaType|value-of<MediaType>,
 *   draft?: string|null,
 *   hasLink?: bool|null,
 *   hasMedia?: bool|null,
 *   generate?: bool|null,
 *   candidateCount?: int|null,
 *   targetText?: string|null,
 *   tweetID?: string|null,
 *   count?: int|null,
 * }
 */
final class ComposeCreateParams implements BaseModel
{
    /** @use SdkModel<ComposeCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Choose the step to run: `compose`, `generate`, `refine`, `score`, `reply`, `quote`, `humanize`, `thread`, or `hooks`. The default is `score`.
     *
     * @var value-of<Step> $step
     */
    #[Required(enum: Step::class)]
    public string $step = 'score';

    /**
     * Send the subject for the post. The `compose`, `generate`, `refine`, `thread`, and `hooks` steps require `topic`.
     */
    #[Optional]
    public ?string $topic;

    /**
     * Set the editorial goal for the guidance. The `refine` step requires `goal`.
     *
     * @var value-of<Goal>|null $goal
     */
    #[Optional(enum: Goal::class)]
    public ?string $goal;

    /**
     * Username from a style analysis saved to this account.
     */
    #[Optional]
    public ?string $styleUsername;

    /**
     * Specify the tone for the post. The `refine` step requires `tone`.
     */
    #[Optional]
    public ?string $tone;

    /**
     * Audience, constraints, sources, or other writing context.
     */
    #[Optional]
    public ?string $additionalContext;

    /**
     * Specific action the draft should request.
     */
    #[Optional]
    public ?string $callToAction;

    /**
     * Planned media type.
     *
     * @var value-of<MediaType>|null $mediaType
     */
    #[Optional(enum: MediaType::class)]
    public ?string $mediaType;

    /**
     * Send the full post text. The `score` and `humanize` steps require `draft`.
     */
    #[Optional]
    public ?string $draft;

    /**
     * @deprecated Accepted for backward compatibility. No guidance uses it.
     */
    #[Optional]
    public ?bool $hasLink;

    /**
     * @deprecated Ignored. Remove this field. Use hasLink for a separate link card.
     *
     * Accepted for backward compatibility. Text checks ignore this field.
     */
    #[Optional]
    public ?bool $hasMedia;

    /**
     * With `compose` or `refine`, pass `true` to ask for drafts, or pass `false` or omit `generate` for free guidance. The `generate` step always asks for drafts.
     */
    #[Optional]
    public ?bool $generate;

    /**
     * Set the maximum number of drafts that `compose`, `generate`, and `refine` return, from 1 to 8, with an API default of 4. The API leaves out drafts that fail a check.
     */
    #[Optional]
    public ?int $candidateCount;

    /**
     * Send the text of the post to answer or quote, up to 1,000 characters. The `reply` and `quote` steps require `targetText` or `tweetID`, not both.
     */
    #[Optional]
    public ?string $targetText;

    /**
     * Pass the ID of a post in your gallery or monitor events for `reply` or `quote`, and omit `targetText`. For other posts, send the text in `targetText`.
     */
    #[Optional('tweetId')]
    public ?string $tweetID;

    /**
     * Request 2 to 7 posts for `thread`, or 3 to 5 openings for `hooks`. The API default is 3 for both.
     */
    #[Optional]
    public ?int $count;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Goal|value-of<Goal>|null $goal
     * @param MediaType|value-of<MediaType>|null $mediaType
     * @param Step|value-of<Step>|null $step
     */
    public static function with(
        ?string $topic = null,
        Goal|string|null $goal = null,
        ?string $tone = null,
        ?string $draft = null,
        ?string $styleUsername = null,
        ?string $additionalContext = null,
        ?string $callToAction = null,
        MediaType|string|null $mediaType = null,
        ?bool $hasLink = null,
        ?bool $hasMedia = null,
        ?bool $generate = null,
        ?int $candidateCount = null,
        ?string $targetText = null,
        ?string $tweetID = null,
        ?int $count = null,
        Step|string|null $step = null,
    ): self {
        $self = new self;

        null !== $topic && $self['topic'] = $topic;
        null !== $goal && $self['goal'] = $goal;
        null !== $tone && $self['tone'] = $tone;
        null !== $draft && $self['draft'] = $draft;
        null !== $styleUsername && $self['styleUsername'] = $styleUsername;
        null !== $additionalContext && $self['additionalContext'] = $additionalContext;
        null !== $callToAction && $self['callToAction'] = $callToAction;
        null !== $mediaType && $self['mediaType'] = $mediaType;
        null !== $hasLink && $self['hasLink'] = $hasLink;
        null !== $hasMedia && $self['hasMedia'] = $hasMedia;
        null !== $generate && $self['generate'] = $generate;
        null !== $candidateCount && $self['candidateCount'] = $candidateCount;
        null !== $targetText && $self['targetText'] = $targetText;
        null !== $tweetID && $self['tweetID'] = $tweetID;
        null !== $count && $self['count'] = $count;
        null !== $step && $self['step'] = $step;

        return $self;
    }

    /**
     * Choose the step to run: `compose`, `generate`, `refine`, `score`, `reply`, `quote`, `humanize`, `thread`, or `hooks`. The default is `score`.
     *
     * @param Step|value-of<Step> $step
     */
    public function withStep(Step|string $step): self
    {
        $self = clone $this;
        $self['step'] = $step;

        return $self;
    }

    /**
     * Send the subject for the post. The `compose`, `generate`, `refine`, `thread`, and `hooks` steps require `topic`.
     */
    public function withTopic(string $topic): self
    {
        $self = clone $this;
        $self['topic'] = $topic;

        return $self;
    }

    /**
     * Set the editorial goal for the guidance. The `refine` step requires `goal`.
     *
     * @param Goal|value-of<Goal> $goal
     */
    public function withGoal(Goal|string $goal): self
    {
        $self = clone $this;
        $self['goal'] = $goal;

        return $self;
    }

    /**
     * Username from a style analysis saved to this account.
     */
    public function withStyleUsername(string $styleUsername): self
    {
        $self = clone $this;
        $self['styleUsername'] = $styleUsername;

        return $self;
    }

    /**
     * Specify the tone for the post. The `refine` step requires `tone`.
     */
    public function withTone(string $tone): self
    {
        $self = clone $this;
        $self['tone'] = $tone;

        return $self;
    }

    /**
     * Audience, constraints, sources, or other writing context.
     */
    public function withAdditionalContext(string $additionalContext): self
    {
        $self = clone $this;
        $self['additionalContext'] = $additionalContext;

        return $self;
    }

    /**
     * Specific action the draft should request.
     */
    public function withCallToAction(string $callToAction): self
    {
        $self = clone $this;
        $self['callToAction'] = $callToAction;

        return $self;
    }

    /**
     * Planned media type.
     *
     * @param MediaType|value-of<MediaType> $mediaType
     */
    public function withMediaType(MediaType|string $mediaType): self
    {
        $self = clone $this;
        $self['mediaType'] = $mediaType;

        return $self;
    }

    /**
     * Send the full post text. The `score` and `humanize` steps require `draft`.
     */
    public function withDraft(string $draft): self
    {
        $self = clone $this;
        $self['draft'] = $draft;

        return $self;
    }

    /**
     * Accepted for backward compatibility. No guidance uses it.
     */
    public function withHasLink(bool $hasLink): self
    {
        $self = clone $this;
        $self['hasLink'] = $hasLink;

        return $self;
    }

    /**
     * Accepted for backward compatibility. Text checks ignore this field.
     */
    public function withHasMedia(bool $hasMedia): self
    {
        $self = clone $this;
        $self['hasMedia'] = $hasMedia;

        return $self;
    }

    /**
     * With `compose` or `refine`, pass `true` to ask for drafts, or pass `false` or omit `generate` for free guidance. The `generate` step always asks for drafts.
     */
    public function withGenerate(bool $generate): self
    {
        $self = clone $this;
        $self['generate'] = $generate;

        return $self;
    }

    /**
     * Set the maximum number of drafts that `compose`, `generate`, and `refine` return, from 1 to 8, with an API default of 4. The API leaves out drafts that fail a check.
     */
    public function withCandidateCount(int $candidateCount): self
    {
        $self = clone $this;
        $self['candidateCount'] = $candidateCount;

        return $self;
    }

    /**
     * Send the text of the post to answer or quote, up to 1,000 characters. The `reply` and `quote` steps require `targetText` or `tweetID`, not both.
     */
    public function withTargetText(string $targetText): self
    {
        $self = clone $this;
        $self['targetText'] = $targetText;

        return $self;
    }

    /**
     * Pass the ID of a post in your gallery or monitor events for `reply` or `quote`, and omit `targetText`. For other posts, send the text in `targetText`.
     */
    public function withTweetID(string $tweetID): self
    {
        $self = clone $this;
        $self['tweetID'] = $tweetID;

        return $self;
    }

    /**
     * Request 2 to 7 posts for `thread`, or 3 to 5 openings for `hooks`. The API default is 3 for both.
     */
    public function withCount(int $count): self
    {
        $self = clone $this;
        $self['count'] = $count;

        return $self;
    }
}

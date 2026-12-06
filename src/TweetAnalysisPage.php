<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ImageFilterSummaryShape from ImageFilterSummary
 * @phpstan-import-type TopicFilterSummaryShape from TopicFilterSummary
 *
 * @phpstan-type TweetAnalysisPageShape = array{
 *   results: list<TweetAnalysisResult|array<string,mixed>>,
 *   unanalyzed: list<UnanalyzedTweet|array<string,mixed>>,
 *   unprocessedIDs: list<string>,
 *   analysisSummary: TweetAnalysisSummary|array<string,mixed>,
 *   hasNextPage: bool,
 *   nextCursor: string,
 *   imageFilter?: null|ImageFilterSummary|ImageFilterSummaryShape,
 *   topicFilter?: null|TopicFilterSummary|TopicFilterSummaryShape,
 *   nextStep?: string|null,
 * }
 */
final class TweetAnalysisPage implements BaseModel
{
    /** @use SdkModel<TweetAnalysisPageShape> */
    use SdkModel;

    /**
     * Each analyzed post with its answers.
     *
     * @var list<TweetAnalysisResult> $results
     */
    #[Required(list: TweetAnalysisResult::class)]
    public array $results;

    /**
     * Each post without an analysis, by ID & reason. These cost nothing.
     *
     * @var list<UnanalyzedTweet> $unanalyzed
     */
    #[Required(list: UnanalyzedTweet::class)]
    public array $unanalyzed;

    /**
     * IDs of the posts or texts the time ran out for. Send them again in tweetIds, or those texts in texts. They cost nothing.
     *
     * @var list<string> $unprocessedIDs
     */
    #[Required('unprocessed_ids', list: 'string')]
    public array $unprocessedIDs;

    /**
     * Totals of the answers across the analyzed posts.
     */
    #[Required]
    public TweetAnalysisSummary $analysisSummary;

    /**
     * Whether the search has more posts. Send next_cursor as cursor.
     */
    #[Required('has_next_page')]
    public bool $hasNextPage;

    /**
     * Cursor of the search's next page, else empty.
     */
    #[Required('next_cursor')]
    public string $nextCursor;

    /**
     * What the image filter asked & how many posts it kept. Present when you send imageShows.
     */
    #[Optional]
    public ?ImageFilterSummary $imageFilter;

    /**
     * What the topic filter asked & how many posts it kept. Present when you send topic.
     */
    #[Optional]
    public ?TopicFilterSummary $topicFilter;

    /**
     * What to do next. Only a page with more pages has it, and a final page leaves it out.
     */
    #[Optional('next_step')]
    public ?string $nextStep;

    /**
     * `new TweetAnalysisPage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TweetAnalysisPage::with(results: ..., unanalyzed: ..., analysisSummary: ..., hasNextPage: ..., nextCursor: ..., unprocessedIDs: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TweetAnalysisPage)->withResults(...)->withUnanalyzed(...)->withAnalysisSummary(...)->withHasNextPage(...)->withNextCursor(...)->withUnprocessedIDs(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<TweetAnalysisResult|array<string,mixed>> $results
     * @param list<UnanalyzedTweet|array<string,mixed>> $unanalyzed
     * @param TweetAnalysisSummary|array<string,mixed> $analysisSummary
     * @param list<string> $unprocessedIDs
     * @param ImageFilterSummary|ImageFilterSummaryShape|null $imageFilter
     * @param TopicFilterSummary|TopicFilterSummaryShape|null $topicFilter
     */
    public static function with(
        array $results,
        array $unanalyzed,
        TweetAnalysisSummary|array $analysisSummary,
        bool $hasNextPage,
        string $nextCursor,
        array $unprocessedIDs,
        ImageFilterSummary|array|null $imageFilter = null,
        TopicFilterSummary|array|null $topicFilter = null,
        ?string $nextStep = null
    ): self {
        $self = new self;

        $self['results'] = $results;
        $self['unanalyzed'] = $unanalyzed;
        $self['analysisSummary'] = $analysisSummary;
        $self['hasNextPage'] = $hasNextPage;
        $self['nextCursor'] = $nextCursor;
        $self['unprocessedIDs'] = $unprocessedIDs;

        null !== $imageFilter && $self['imageFilter'] = $imageFilter;
        null !== $topicFilter && $self['topicFilter'] = $topicFilter;

        null !== $nextStep && $self['nextStep'] = $nextStep;

        return $self;
    }

    /**
     * Each analyzed post with its answers.
     *
     * @param list<TweetAnalysisResult|array<string,mixed>> $results
     */
    public function withResults(array $results): self
    {
        $self = clone $this;
        $self['results'] = $results;

        return $self;
    }

    /**
     * Each post without an analysis, by ID & reason. These cost nothing.
     *
     * @param list<UnanalyzedTweet|array<string,mixed>> $unanalyzed
     */
    public function withUnanalyzed(array $unanalyzed): self
    {
        $self = clone $this;
        $self['unanalyzed'] = $unanalyzed;

        return $self;
    }

    /**
     * IDs of the posts or texts the time ran out for. Send them again in tweetIds, or those texts in texts. They cost nothing.
     *
     * @param list<string> $unprocessedIDs
     */
    public function withUnprocessedIDs(array $unprocessedIDs): self
    {
        $self = clone $this;
        $self['unprocessedIDs'] = $unprocessedIDs;

        return $self;
    }

    /**
     * Totals of the answers across the analyzed posts.
     *
     * @param TweetAnalysisSummary|array<string,mixed> $analysisSummary
     */
    public function withAnalysisSummary(TweetAnalysisSummary|array $analysisSummary): self
    {
        $self = clone $this;
        $self['analysisSummary'] = $analysisSummary;

        return $self;
    }

    /**
     * Whether the search has more posts. Send next_cursor as cursor.
     */
    public function withHasNextPage(bool $hasNextPage): self
    {
        $self = clone $this;
        $self['hasNextPage'] = $hasNextPage;

        return $self;
    }

    /**
     * Cursor of the search's next page, else empty.
     */
    public function withNextCursor(string $nextCursor): self
    {
        $self = clone $this;
        $self['nextCursor'] = $nextCursor;

        return $self;
    }

    /**
     * What the image filter asked & how many posts it kept. Present when you send imageShows.
     *
     * @param ImageFilterSummary|ImageFilterSummaryShape $imageFilter
     */
    public function withImageFilter(ImageFilterSummary|array $imageFilter): self
    {
        $self = clone $this;
        $self['imageFilter'] = $imageFilter;

        return $self;
    }

    /**
     * What the topic filter asked & how many posts it kept. Present when you send topic.
     *
     * @param TopicFilterSummary|TopicFilterSummaryShape $topicFilter
     */
    public function withTopicFilter(TopicFilterSummary|array $topicFilter): self
    {
        $self = clone $this;
        $self['topicFilter'] = $topicFilter;

        return $self;
    }

    /**
     * What to do next. Only a page with more pages has it, and a final page leaves it out.
     */
    public function withNextStep(?string $nextStep): self
    {
        $self = clone $this;
        $self['nextStep'] = $nextStep;

        return $self;
    }
}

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
use XTwitterScraper\Error\Error\LegacyErrorCode;
use XTwitterScraper\Error\Error\StructuredError;
use XTwitterScraper\Error\FieldError;
use XTwitterScraper\PaginatedTweets\Skipped;

/**
 * Error response. Default v1 returns a legacy string error code. Send `xquik-api-contract: 2026-04-29` to receive the structured best-practice error object.
 *
 * @phpstan-import-type FieldErrorShape from FieldError
 * @phpstan-import-type SkippedShape from Skipped
 * @phpstan-import-type ErrorVariants from \XTwitterScraper\Error\Error
 * @phpstan-import-type ErrorShape from \XTwitterScraper\Error\Error as ErrorShape1
 *
 * @phpstan-type ErrorShape = array{
 *   error: ErrorShape1,
 *   message?: string|null,
 *   reason?: string|null,
 *   retryAfter?: int|null,
 *   retryAfterMs?: int|null,
 *   nextStep?: string|null,
 *   parameter?: string|null,
 *   requiredPermission?: string|null,
 *   requiredScope?: string|null,
 *   required?: list<string>|null,
 *   allowedFields?: list<string>|null,
 *   fieldErrors?: list<FieldError|FieldErrorShape>|null,
 *   skipped?: list<Skipped|SkippedShape>|null,
 * }
 */
final class Error implements BaseModel
{
    /** @use SdkModel<ErrorShape> */
    use SdkModel;

    /** @var ErrorVariants $error */
    #[Required(union: Error\Error::class)]
    public StructuredError|string $error;

    /**
     * Human-readable error guidance.
     */
    #[Optional]
    public ?string $message;

    /**
     * Machine-readable reason for the failure.
     */
    #[Optional]
    public ?string $reason;

    /**
     * Seconds until the next permitted request.
     */
    #[Optional]
    public ?int $retryAfter;

    /**
     * Required wait in milliseconds.
     */
    #[Optional]
    public ?int $retryAfterMs;

    /**
     * What to do next. Every JSON error answer has one, except 499 when the caller already hung up. A temporary error says to wait, then send the same request again. Retry-After names the wait when sent. Any other error names the change it needs and says the same request fails the same way.
     */
    #[Optional('next_step')]
    public ?string $nextStep;

    #[Optional]
    public ?string $parameter;

    #[Optional]
    public ?string $requiredPermission;

    #[Optional]
    public ?string $requiredScope;

    /** @var list<string>|null $required */
    #[Optional(list: 'string')]
    public ?array $required;

    /** @var list<string>|null $allowedFields */
    #[Optional(list: 'string')]
    public ?array $allowedFields;

    /** @var list<FieldError>|null $fieldErrors */
    #[Optional(list: FieldError::class)]
    public ?array $fieldErrors;

    /** @var list<Skipped>|null $skipped */
    #[Optional(list: Skipped::class)]
    public ?array $skipped;

    /**
     * `new Error()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Error::with(error: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Error)->withError(...)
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
     * @param ErrorShape1 $error
     * @param list<string>|null $required
     * @param list<string>|null $allowedFields
     * @param list<FieldError|FieldErrorShape>|null $fieldErrors
     * @param list<Skipped|SkippedShape>|null $skipped
     */
    public static function with(
        LegacyErrorCode|StructuredError|array|string $error,
        ?string $message = null,
        ?string $reason = null,
        ?int $retryAfter = null,
        ?int $retryAfterMs = null,
        ?string $nextStep = null,
        ?string $parameter = null,
        ?string $requiredPermission = null,
        ?string $requiredScope = null,
        ?array $required = null,
        ?array $allowedFields = null,
        ?array $fieldErrors = null,
        ?array $skipped = null,
    ): self {
        $self = new self;

        $self['error'] = $error;

        null !== $message && $self['message'] = $message;
        null !== $reason && $self['reason'] = $reason;
        null !== $retryAfter && $self['retryAfter'] = $retryAfter;
        null !== $retryAfterMs && $self['retryAfterMs'] = $retryAfterMs;

        null !== $nextStep && $self['nextStep'] = $nextStep;

        null !== $parameter && $self['parameter'] = $parameter;
        null !== $requiredPermission && $self['requiredPermission'] = $requiredPermission;
        null !== $requiredScope && $self['requiredScope'] = $requiredScope;
        null !== $required && $self['required'] = $required;
        null !== $allowedFields && $self['allowedFields'] = $allowedFields;
        null !== $fieldErrors && $self['fieldErrors'] = $fieldErrors;
        null !== $skipped && $self['skipped'] = $skipped;

        return $self;
    }

    /**
     * @param ErrorShape1 $error
     */
    public function withError(
        LegacyErrorCode|StructuredError|array|string $error
    ): self {
        $self = clone $this;
        $self['error'] = $error;

        return $self;
    }

    /**
     * Human-readable error guidance.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * Machine-readable reason for the failure.
     */
    public function withReason(string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * Seconds until the next permitted request.
     */
    public function withRetryAfter(int $retryAfter): self
    {
        $self = clone $this;
        $self['retryAfter'] = $retryAfter;

        return $self;
    }

    /**
     * Required wait in milliseconds.
     */
    public function withRetryAfterMs(int $retryAfterMs): self
    {
        $self = clone $this;
        $self['retryAfterMs'] = $retryAfterMs;

        return $self;
    }

    /**
     * What to do next. Every JSON error answer has one, except 499 when the caller already hung up. A temporary error says to wait, then send the same request again. Retry-After names the wait when sent. Any other error names the change it needs and says the same request fails the same way.
     */
    public function withNextStep(?string $nextStep): self
    {
        $self = clone $this;
        $self['nextStep'] = $nextStep;

        return $self;
    }

    public function withParameter(?string $parameter): self
    {
        $self = clone $this;
        $self['parameter'] = $parameter;

        return $self;
    }

    public function withRequiredPermission(?string $requiredPermission): self
    {
        $self = clone $this;
        $self['requiredPermission'] = $requiredPermission;

        return $self;
    }

    public function withRequiredScope(?string $requiredScope): self
    {
        $self = clone $this;
        $self['requiredScope'] = $requiredScope;

        return $self;
    }

    /** @param list<string>|null $required */
    public function withRequired(?array $required): self
    {
        $self = clone $this;
        $self['required'] = $required;

        return $self;
    }

    /** @param list<string>|null $allowedFields */
    public function withAllowedFields(?array $allowedFields): self
    {
        $self = clone $this;
        $self['allowedFields'] = $allowedFields;

        return $self;
    }

    /** @param list<FieldError|FieldErrorShape>|null $fieldErrors */
    public function withFieldErrors(?array $fieldErrors): self
    {
        $self = clone $this;
        $self['fieldErrors'] = $fieldErrors;

        return $self;
    }

    /** @param list<Skipped|SkippedShape>|null $skipped */
    public function withSkipped(?array $skipped): self
    {
        $self = clone $this;
        $self['skipped'] = $skipped;

        return $self;
    }
}

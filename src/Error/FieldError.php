<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Error;

use XTwitterScraper\Core\Attributes\Optional;
use XTwitterScraper\Core\Attributes\Required;
use XTwitterScraper\Core\Concerns\SdkModel;
use XTwitterScraper\Core\Contracts\BaseModel;

/**
 * @phpstan-type FieldErrorShape = array{
 *   code: 'unknown_field',
 *   field: string,
 *   message: string,
 *   path: 'query.fields'|'query.omit',
 *   suggestion?: string|null,
 * }
 */
final class FieldError implements BaseModel
{
    /** @use SdkModel<FieldErrorShape> */
    use SdkModel;

    /** @var 'unknown_field' $code */
    #[Required]
    public string $code = 'unknown_field';

    #[Required]
    public string $field;

    #[Required]
    public string $message;

    /** @var 'query.fields'|'query.omit' $path */
    #[Required]
    public string $path;

    #[Optional]
    public ?string $suggestion;

    public function __construct()
    {
        $this->initialize();
    }

    /** @param 'query.fields'|'query.omit' $path */
    public static function with(string $field, string $message, string $path, ?string $suggestion = null): self
    {
        $self = new self;
        $self['field'] = $field;
        $self['message'] = $message;
        $self['path'] = $path;
        null !== $suggestion && $self['suggestion'] = $suggestion;

        return $self;
    }
}

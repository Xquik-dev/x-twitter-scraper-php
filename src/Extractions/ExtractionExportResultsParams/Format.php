<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Extractions\ExtractionExportResultsParams;

/**
 * Export file format.
 */
enum Format: string
{
    case CSV = 'csv';

    case HTML = 'html';

    case JSON = 'json';

    case MD = 'md';

    case MD_DOCUMENT = 'md-document';

    case PDF = 'pdf';

    case TXT = 'txt';

    case XLSX = 'xlsx';
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Compose\ComposeNewResponse\ComposeWritingResult;

enum FallbackReason: string
{
    case UNCONFIGURED = 'unconfigured';

    case INFERENCE_UNAVAILABLE = 'inference_unavailable';

    case DETECTOR_UNAVAILABLE = 'detector_unavailable';

    case VOICE_GATE_UNAVAILABLE = 'voice_gate_unavailable';

    case ALL_CANDIDATES_REJECTED = 'all_candidates_rejected';
}

<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

$uri = $_SERVER['REQUEST_URI'] ?? '';
$uri = is_string($uri) ? $uri : '';

file_put_contents('php://stdout', json_encode([
    'method' => $_SERVER['REQUEST_METHOD'] ?? '',
    'uri' => $uri,
    'apiKey' => $_SERVER['HTTP_X_API_KEY'] ?? '',
    'body' => file_get_contents('php://input'),
], JSON_THROW_ON_ERROR)."\n");

header('Content-Type: application/json');

if (str_starts_with($uri, '/debug/')) {
    header('X-Private-Response: private-response-header');
    if (str_starts_with($uri, '/debug/events/stream')) {
        header('Content-Type: text/event-stream');
        echo "data: private-event\n\n";

        return;
    }
    if (str_starts_with($uri, '/debug/error')) {
        http_response_code(400);
    } elseif ('0' === ($_SERVER['HTTP_X_STAINLESS_RETRY_COUNT'] ?? null)) {
        http_response_code(503);
    }
    echo '{"value":"private-response"}';

    return;
}

if (1 === preg_match('#^/(same|other)-origin/(\d{3})#', $uri, $match)) {
    $origin = 'other' === $match[1] ? getenv('OTHER_ORIGIN') : '';
    header("Location: {$origin}/final?page=2", true, (int) $match[2]);
}

echo '{}';

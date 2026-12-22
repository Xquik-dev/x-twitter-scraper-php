<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace Tests\Support;

/**
 * @phpstan-type ReceivedRequest = array{method: string, uri: string, apiKey: string, body: string}
 */
final class RedirectServer
{
    public readonly string $origin;

    /** @var resource */
    private $process;

    /** @var resource */
    private $output;

    public function __construct(string $otherOrigin = '')
    {
        $process = proc_open(
            'exec php -S 127.0.0.1:0 tests/Support/redirect-router.php 2>&1',
            [['file', '/dev/null', 'r'], ['pipe', 'w']],
            $pipes,
            dirname(__DIR__, 2),
            [...getenv(), 'OTHER_ORIGIN' => $otherOrigin],
        );
        if (false === $process) {
            throw new \RuntimeException('The redirect server did not start.');
        }
        $this->process = $process;
        $this->output = $pipes[1];

        do {
            $line = fgets($this->output);
            if (false === $line) {
                throw new \RuntimeException('The redirect server stopped before it was ready.');
            }
        } while (1 !== preg_match('#\((http://127\.0\.0\.1:\d+)\) started#', $line, $match));

        $this->origin = $match[1];
        stream_set_blocking($this->output, false);
    }

    /**
     * @return list<ReceivedRequest>
     */
    public function takeRequests(): array
    {
        $requests = [];
        foreach (explode("\n", (string) stream_get_contents($this->output)) as $line) {
            if (str_starts_with($line, '{')) {
                /** @var ReceivedRequest $request */
                $request = json_decode($line, true, flags: JSON_THROW_ON_ERROR);
                $requests[] = $request;
            }
        }

        return $requests;
    }

    public function stop(): void
    {
        proc_terminate($this->process);
        fclose($this->output);
        proc_close($this->process);
    }
}

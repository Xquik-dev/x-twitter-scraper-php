<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Core;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriInterface;
use XTwitterScraper\Core\Contracts\BasePage;
use XTwitterScraper\Core\Contracts\BaseResponse;
use XTwitterScraper\Core\Contracts\BaseStream;
use XTwitterScraper\Core\Conversion\Contracts\Converter;
use XTwitterScraper\Core\Conversion\Contracts\ConverterSource;
use XTwitterScraper\Core\Exceptions\APIConnectionException;
use XTwitterScraper\Core\Exceptions\APIStatusException;
use XTwitterScraper\Core\Implementation\RawResponse;
use XTwitterScraper\Core\Implementation\StreamingHttpClient;
use XTwitterScraper\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \XTwitterScraper\RequestOptions
 *
 * @phpstan-type NormalizedRequest = array{
 *   method: string,
 *   path: string,
 *   query: array<string,mixed>,
 *   headers: array<string,string|null|list<string>>,
 *   body: mixed,
 * }
 */
abstract class BaseClient
{
    private const MAX_RETRY_AFTER_SECONDS = 60.0;

    protected UriInterface $baseUrl;

    private bool $followSeeOther = true;

    /**
     * @internal
     *
     * @param array<string,string|int|list<string|int>|null> $headers
     */
    public function __construct(
        protected array $headers,
        string $baseUrl,
        protected ?string $idempotencyHeader = null,
        protected RequestOptions $options = new RequestOptions,
    ) {
        assert(!is_null($this->options->uriFactory));
        $this->baseUrl = $this->options->uriFactory->createUri($baseUrl);
    }

    /** @return array<string,int|float> */
    public function __debugInfo(): array
    {
        return $this->options->__debugInfo();
    }

    /**
     * Returns a copy of the client whose requests end with an HTTP 303 response.
     *
     * @internal
     */
    public function endingWithSeeOther(): static
    {
        $client = clone $this;
        $client->followSeeOther = false;

        return $client;
    }

    /**
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param string|int|list<string|int>|null $unwrap
     * @param class-string<BasePage<mixed>>|null $page
     * @param class-string<BaseStream<mixed>>|null $stream
     * @param array{apiKey?: bool, oauthBearer?: bool}|null $security
     * @param RequestOptions|array<string,mixed>|null $options
     *
     * @return BaseResponse<mixed>
     */
    public function request(
        string $method,
        string|array $path,
        array $query = [],
        array $headers = [],
        mixed $body = null,
        string|int|array|null $unwrap = null,
        string|Converter|ConverterSource|null $convert = null,
        ?string $page = null,
        ?string $stream = null,
        ?array $security = null,
        RequestOptions|array|null $options = [],
    ): BaseResponse {
        [$req, $opts] = $this->buildRequest(
            method: $method,
            // @phpstan-ignore argument.type
            path: $path,
            query: $query,
            // @phpstan-ignore argument.type
            headers: $headers,
            body: $body,
            security: $security,
            // @phpstan-ignore argument.type
            opts: $options,
        );
        ['method' => $method, 'path' => $uri, 'headers' => $headers, 'body' => $data] = $req;
        assert(!is_null($opts->requestFactory));

        $request = $opts->requestFactory->createRequest($method, uri: $uri);
        $destination = $request->getUri();
        $this->assertRequestUri($destination);
        $request = Util::withSetHeaders($request, headers: $headers);
        $request = $this->transformRequest($request);
        if ($request->getUri() !== $destination) {
            $this->assertRequestUri($request->getUri());
        }

        // @phpstan-ignore-next-line argument.type
        $rsp = $this->sendRequest($opts, req: $request, data: $data, redirectCount: 0, retryCount: 0);

        // @phpstan-ignore-next-line argument.type
        return new RawResponse(client: $this, request: $request, response: $rsp, options: $opts, requestInfo: $req, unwrap: $unwrap, stream: $stream, page: $page, convert: $convert ?? 'null');
    }

    /**
     * @internal
     */
    protected function generateIdempotencyKey(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    /**
     * @param array<string,mixed> $headers
     */
    private function hasHeaderCaseInsensitive(array $headers, string $name): bool
    {
        $target = strtolower($name);
        foreach ($headers as $key => $value) {
            if (strtolower($key) === $target && null !== $value) {
                return true;
            }
        }

        return false;
    }

    /**
     * @internal
     *
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     * @param array{apiKey?: bool, oauthBearer?: bool}|null $security
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
        ?array $security = null,
    ): array {
        $options = RequestOptions::parse($this->options, $opts);

        $parsedPath = Util::parsePath($path);

        /** @var array<string,mixed> $mergedQuery */
        $mergedQuery = array_merge_recursive($query, $options->extraQueryParams ?? []);
        $uri = Util::joinUri($this->baseUrl, path: $parsedPath, query: $mergedQuery)->__toString();
        $upperMethod = strtoupper($method);
        $body = Util::mergeBody($body, extraBody: $options->extraBodyParams);
        if (!Util::bodyCanRetry($body)) {
            $options = $options->withMaxRetries(0);
        }

        /** @var array<string,string|list<string>|null> $mergedHeaders */
        $mergedHeaders = [
            ...$this->headers,
            ...$headers,
            ...($options->extraHeaders ?? []),
        ];
        if (
            null !== $this->idempotencyHeader
            && '' !== $this->idempotencyHeader
            && !in_array($upperMethod, ['GET', 'HEAD', 'OPTIONS', 'TRACE'], true)
            && !$this->hasHeaderCaseInsensitive($mergedHeaders, $this->idempotencyHeader)
        ) {
            $mergedHeaders[$this->idempotencyHeader] = $this->generateIdempotencyKey();
        }

        $req = ['method' => $upperMethod, 'path' => $uri, 'query' => $mergedQuery, 'headers' => $mergedHeaders, 'body' => $body];

        return [$req, $options];
    }

    protected function transformRequest(
        RequestInterface $request
    ): RequestInterface {
        return $request;
    }

    /**
     * @internal
     */
    protected function followRedirect(
        ResponseInterface $rsp,
        RequestInterface $req
    ): RequestInterface {
        $location = $rsp->getHeaderLine('Location');
        if (!$location) {
            throw new APIConnectionException($req, message: 'Redirection without Location header');
        }

        if (false === parse_url($location)) {
            throw new APIConnectionException($req, message: 'Redirection with an invalid Location header');
        }

        $uri = Util::resolveUri($req->getUri(), reference: $location);
        if (!$this->sameOrigin($req->getUri(), $uri) || $req->getUri()->getUserInfo() !== $uri->getUserInfo()) {
            throw new APIConnectionException($req, message: 'Cross-origin redirect blocked');
        }

        $method = $req->getMethod();
        $becomesGet = match ($rsp->getStatusCode()) {
            301, 302 => 'POST' === $method,
            303 => !in_array($method, ['GET', 'HEAD'], true),
            default => false,
        };
        $req = $req->withUri($uri);
        if ($becomesGet) {
            assert(!is_null($this->options->streamFactory));

            return $req
                ->withMethod('GET')
                ->withBody($this->options->streamFactory->createStream())
                ->withoutHeader('Content-Length')
                ->withoutHeader('Content-Type')
                ->withoutHeader('Transfer-Encoding')
            ;
        }

        try {
            $req->getBody()->rewind();
        } catch (\RuntimeException $e) {
            throw new APIConnectionException($req, message: 'Redirect needs a request body that can be sent again', previous: $e);
        }

        return $req;
    }

    /**
     * @internal
     */
    protected function sameOrigin(UriInterface $left, UriInterface $right): bool
    {
        $leftScheme = strtolower($left->getScheme());
        $rightScheme = strtolower($right->getScheme());
        $defaultPort = static fn (string $scheme): ?int => match ($scheme) {
            'http' => 80,
            'https' => 443,
            default => null,
        };

        return $leftScheme === $rightScheme
            && strtolower($left->getHost()) === strtolower($right->getHost())
            && ($left->getPort() ?? $defaultPort($leftScheme)) === ($right->getPort() ?? $defaultPort($rightScheme));
    }

    /**
     * @internal
     */
    protected function shouldRetry(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): bool {
        if ($retryCount >= $opts->maxRetries) {
            return false;
        }

        if (($this->retryAfter($rsp) ?? 0.0) > self::MAX_RETRY_AFTER_SECONDS) {
            return false;
        }

        $asked = strtolower($rsp?->getHeaderLine('x-should-retry') ?? '');
        if ('true' === $asked || 'false' === $asked) {
            return 'true' === $asked;
        }

        $code = $rsp?->getStatusCode();
        if (is_null($code) || 408 == $code || 409 == $code || 429 == $code || $code >= 500) {
            return true;
        }

        return false;
    }

    /**
     * @internal
     */
    protected function retryDelay(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): float {
        $named = $this->retryAfter($rsp);
        if (null !== $named) {
            return $named;
        }

        $scale = 2 ** $retryCount;
        $jitter = 1 - (0.25 * mt_rand() / mt_getrandmax());
        $naive = $opts->initialRetryDelay * $scale * $jitter;

        return max(0.0, min($naive, $opts->maxRetryDelay));
    }

    /**
     * @internal
     */
    protected function httpErrorResponse(ClientExceptionInterface $exception): ?ResponseInterface
    {
        $rsp = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;

        return $rsp instanceof ResponseInterface && $rsp->getStatusCode() >= 400 ? $rsp : null;
    }

    /**
     * @internal
     */
    protected function pause(float $seconds): void
    {
        $floor = floor($seconds);
        time_nanosleep((int) $floor, nanoseconds: (int) (($seconds - $floor) * 10 ** 9));
    }

    /**
     * @internal
     *
     * @param bool|int|float|string|resource|StreamInterface|\Traversable<mixed,>|array<string,mixed>|null $data
     */
    protected function sendRequest(
        RequestOptions $opts,
        RequestInterface $req,
        mixed $data,
        int $retryCount,
        int $redirectCount,
    ): ResponseInterface {
        assert(null !== $opts->streamFactory && null !== $opts->transporter);

        /** @var RequestInterface */
        $req = $req->withHeader('X-Stainless-Retry-Count', strval($retryCount));
        $req = Util::withSetBody($opts->streamFactory, req: $req, body: $data);

        $transporter = Util::isStreamingRequest($req)
            ? ($opts->streamingTransporter ?? $opts->transporter)
            : $opts->transporter;

        $rsp = null;
        $err = null;

        try {
            if ($transporter instanceof StreamingHttpClient) {
                $rsp = $transporter->sendRequest($req, timeout: $opts->timeout);
            } elseif (is_a($transporter, '\GuzzleHttp\Client')) {
                $rsp = $transporter->send($req, ['allow_redirects' => false, 'http_errors' => false, 'debug' => false, 'timeout' => $opts->timeout]);
            } else {
                $rsp = Util::withoutRedirects($transporter)->sendRequest($req);
            }
        } catch (ClientExceptionInterface $e) {
            $err = $e;
            $rsp = $this->httpErrorResponse($e);
        }

        $code = $rsp?->getStatusCode();

        if ($code >= 300 && $code < 400 && ($this->followSeeOther || 303 !== $code)) {
            if ($redirectCount >= 20) {
                throw new APIConnectionException($req, message: 'Maximum redirects exceeded');
            }

            $req = $this->followRedirect($rsp, req: $req);

            return $this->sendRequest($opts, req: $req, data: $req->getBody(), retryCount: $retryCount, redirectCount: ++$redirectCount);
        }

        if ($code >= 400 || is_null($rsp)) {
            if (!$this->shouldRetry($opts, retryCount: $retryCount, rsp: $rsp)) {
                $exn = is_null($rsp) ? new APIConnectionException($req, previous: $err) : APIStatusException::from(request: $req, response: $rsp);

                throw $exn;
            }

            $this->pause($this->retryDelay($opts, retryCount: $retryCount, rsp: $rsp));

            return $this->sendRequest($opts, req: $req, data: $data, retryCount: ++$retryCount, redirectCount: $redirectCount);
        }

        return $rsp;
    }

    private function assertRequestUri(UriInterface $uri): void
    {
        if (!in_array(strtolower($uri->getScheme()), ['http', 'https'], true)
            || '' === $uri->getHost()
            || 0 === $uri->getPort()
            || '' !== $uri->getUserInfo()
            || !$this->sameOrigin($this->baseUrl, $uri)
        ) {
            throw new \InvalidArgumentException(Util::INVALID_REQUEST_URI);
        }
    }

    private function retryAfter(?ResponseInterface $rsp): ?float
    {
        if (empty($header = $rsp?->getHeaderLine('retry-after'))) {
            return null;
        }

        if (is_numeric($header)) {
            return floatval($header);
        }

        try {
            $date = new \DateTimeImmutable($header);

            return max(0.0, $date->getTimestamp() - time());
        } catch (\Exception) {
            return null;
        }
    }
}

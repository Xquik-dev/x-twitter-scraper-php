<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Services\X;

use XTwitterScraper\Client;
use XTwitterScraper\Core\Contracts\BaseResponse;
use XTwitterScraper\Core\Exceptions\APIException;
use XTwitterScraper\RequestOptions;
use XTwitterScraper\ServiceContracts\X\AccountsRawContract;
use XTwitterScraper\X\Accounts\AccountBulkRetryParams;
use XTwitterScraper\X\Accounts\AccountBulkRetryResponse;
use XTwitterScraper\X\Accounts\AccountCreateParams;
use XTwitterScraper\X\Accounts\AccountDeleteResponse;
use XTwitterScraper\X\Accounts\AccountListParams;
use XTwitterScraper\X\Accounts\AccountListResponse;
use XTwitterScraper\X\Accounts\AccountNewResponse;
use XTwitterScraper\X\Accounts\AccountNewResponse\SanitizedXAccount;
use XTwitterScraper\X\Accounts\AccountNewResponse\XAccountConnectionAttemptPending;
use XTwitterScraper\X\Accounts\AccountNewResponse\XAccountConnectionChallenge;
use XTwitterScraper\X\Accounts\AccountReauthParams;
use XTwitterScraper\X\Accounts\AccountReauthResponse;
use XTwitterScraper\X\Accounts\AccountReauthResponseUnion;
use XTwitterScraper\X\Accounts\XAccountDetail;

/**
 * Connected X account management.
 *
 * @phpstan-import-type RequestOpts from RequestOptions
 */
final class AccountsRawService implements AccountsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Connect X account
     *
     * @param array{
     *   email: string,
     *   password: string,
     *   totpSecret: string,
     *   username: string,
     *   connectionAttemptID?: string,
     * }|AccountCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SanitizedXAccount|XAccountConnectionAttemptPending|XAccountConnectionChallenge,>
     *
     * @throws APIException
     */
    public function create(
        array|AccountCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccountCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'x/accounts',
            body: (object) $parsed,
            options: $options,
            convert: AccountNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Get X account details
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<XAccountDetail>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['x/accounts/%1$s', $id],
            options: $requestOptions,
            convert: XAccountDetail::class,
        );
    }

    /**
     * @api
     *
     * List connected X accounts
     *
     * @param RequestOpts|null $requestOptions
     * @param array<string,mixed>|AccountListParams $params
     *
     * @return BaseResponse<AccountListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null,
        array|AccountListParams $params = []
    ): BaseResponse {
        [$parsed, $options] = AccountListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'x/accounts',
            query: $parsed,
            options: $options,
            convert: AccountListResponse::class,
        );
    }

    /**
     * @api
     *
     * Disconnect X account
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AccountDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['x/accounts/%1$s', $id],
            options: $requestOptions,
            convert: AccountDeleteResponse::class,
        );
    }

    /**
     * @api
     *
     * Clears loginFailedAt and loginFailureReason for all accounts with transient or automated failure reasons, making them eligible for retry on next use.
     *
     * @param RequestOpts|null $requestOptions
     * @param array<string,mixed>|AccountBulkRetryParams $params
     *
     * @return BaseResponse<AccountBulkRetryResponse>
     *
     * @throws APIException
     */
    public function bulkRetry(
        RequestOptions|array|null $requestOptions = null,
        array|AccountBulkRetryParams $params = []
    ): BaseResponse {
        [$parsed, $options] = AccountBulkRetryParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'x/accounts/bulk-retry',
            body: [] === $parsed ? null : (object) $parsed,
            options: $options,
            convert: AccountBulkRetryResponse::class,
        );
    }

    /**
     * @api
     *
     * Re-authenticate X account
     *
     * @param string $id resource ID returned by the matching create or list endpoint
     * @param array{
     *   password: string,
     *   email?: string,
     *   totpSecret?: string,
     *   connectionAttemptID?: string,
     *   manualUnlockConfirmed?: bool,
     * }|AccountReauthParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AccountReauthResponse|XAccountConnectionAttemptPending|XAccountConnectionChallenge>
     *
     * @throws APIException
     */
    public function reauth(
        string $id,
        array|AccountReauthParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccountReauthParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['x/accounts/%1$s/reauth', $id],
            body: (object) $parsed,
            options: $options,
            convert: AccountReauthResponseUnion::class,
        );
    }
}

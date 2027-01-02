<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

namespace XTwitterScraper\Error\Error\StructuredError;

enum Code: string
{
    case INTERNAL_ERROR = 'internal_error';

    case ACCOUNT_ALREADY_CONNECTED = 'account_already_connected';

    case ACCOUNT_NEEDS_REAUTH = 'account_needs_reauth';

    case ACCOUNT_NOT_FOUND = 'account_not_found';

    case ACCOUNT_REQUIRED = 'account_required';

    case ACCOUNT_RESTRICTED = 'account_restricted';

    case API_KEY_LIMIT_REACHED = 'api_key_limit_reached';

    case ARTICLE_NOT_FOUND = 'article_not_found';

    case DM_NOT_PERMITTED = 'dm_not_permitted';

    case INVALID_FORMAT = 'invalid_format';

    case INVALID_ID = 'invalid_id';

    case INVALID_INPUT = 'invalid_input';

    case INVALID_PARAMS = 'invalid_params';

    case INVALID_TOOL_TYPE = 'invalid_tool_type';

    case INVALID_TWEET_ID = 'invalid_tweet_id';

    case INVALID_TWEET_URL = 'invalid_tweet_url';

    case INVALID_USER_ID = 'invalid_user_id';

    case INVALID_USER_IDS = 'invalid_user_ids';

    case INVALID_USERNAME = 'invalid_username';

    case INVALID_JSON = 'invalid_json';

    case INVALID_LANGUAGE = 'invalid_language';

    case INVALID_LEAGUE = 'invalid_league';

    case INVALID_GAME_ID = 'invalid_game_id';

    case UNSUPPORTED_LEAGUE = 'unsupported_league';

    case GAME_NOT_FOUND = 'game_not_found';

    case INSUFFICIENT_CREDITS = 'insufficient_credits';

    case LOGIN_COOLDOWN = 'login_cooldown';

    case LOGIN_FAILED = 'login_failed';

    case MEDIA_DOWNLOAD_FAILED = 'media_download_failed';

    case MISSING_PARAMS = 'missing_params';

    case MISSING_QUERY = 'missing_query';

    case MONITOR_ALREADY_EXISTS = 'monitor_already_exists';

    case MONITOR_PROFILE_UNAVAILABLE = 'monitor_profile_unavailable';

    case NO_MEDIA = 'no_media';

    case NO_CREDITS = 'no_credits';

    case NO_SUBSCRIPTION = 'no_subscription';

    case NOT_FOUND = 'not_found';

    case PAYMENT_FAILED = 'payment_failed';

    case RATE_LIMIT_EXCEEDED = 'rate_limit_exceeded';

    case SERVICE_UNAVAILABLE = 'service_unavailable';

    case STYLE_NOT_FOUND = 'style_not_found';

    case SUBSCRIPTION_INACTIVE = 'subscription_inactive';

    case TWEET_NOT_FOUND = 'tweet_not_found';

    case UNAUTHENTICATED = 'unauthenticated';

    case UNSUPPORTED_FIELD = 'unsupported_field';

    case USER_NOT_FOUND = 'user_not_found';

    case BODY_TOO_LARGE = 'body_too_large';

    case CHECKOUT_UNAVAILABLE = 'checkout_unavailable';

    case CONNECTION_CHALLENGE_EXPIRED = 'connection_challenge_expired';

    case CONNECTION_CHALLENGE_INACTIVE = 'connection_challenge_inactive';

    case COVERAGE_CURSOR_GONE = 'coverage_cursor_gone';

    case COVERAGE_CURSOR_UNAVAILABLE = 'coverage_cursor_unavailable';

    case DRAFT_NOT_FOUND = 'draft_not_found';

    case FAVORITERS_UNAVAILABLE = 'favoriters_unavailable';

    case FORBIDDEN = 'forbidden';

    case GUEST_WALLET_UNAVAILABLE = 'guest_wallet_unavailable';

    case GUEST_WALLETS_DISABLED = 'guest_wallets_disabled';

    case GUEST_WALLETS_UNAVAILABLE = 'guest_wallets_unavailable';

    case IDEMPOTENCY_CONFLICT = 'idempotency_conflict';

    case IDEMPOTENCY_KEY_CONFLICT = 'idempotency_key_conflict';

    case INVALID_COMMUNITY_ID = 'invalid_community_id';

    case INVALID_COMPLETE_REPLIES_REQUEST = 'invalid_complete_replies_request';

    case INVALID_COVERAGE_CURSOR = 'invalid_coverage_cursor';

    case INVALID_COVERAGE_REQUEST = 'invalid_coverage_request';

    case INVALID_IDEMPOTENCY_KEY = 'invalid_idempotency_key';

    case INVALID_LIST_ID = 'invalid_list_id';

    case INVALID_OUTPUT_OPTIONS = 'invalid_output_options';

    case INVALID_PAYMENT_AMOUNT = 'invalid_payment_amount';

    case INVALID_RANGE = 'invalid_range';

    case INVALID_REPLY_OPTIONS = 'invalid_reply_options';

    case LOGIN_RATE_LIMITED = 'login_rate_limited';

    case LOGIN_SERVICE_UNAVAILABLE = 'login_service_unavailable';

    case MISSING_IDEMPOTENCY_KEY = 'missing_idempotency_key';

    case MISSING_IDS = 'missing_ids';

    case NO_CACHED_STYLE = 'no_cached_style';

    case PASSKEY_REQUIRED = 'passkey_required';

    case RATE_LIMITED = 'rate_limited';

    case READ_REQUEST_TIMEOUT = 'read_request_timeout';

    case REPLIES_INCOMPLETE = 'replies_incomplete';

    case SUPPORT_MEDIA_RATE_LIMIT = 'support_media_rate_limit';

    case SUPPORT_REQUEST_RATE_LIMIT = 'support_request_rate_limit';

    case TOO_MANY_IDS = 'too_many_ids';

    case TOO_MANY_TWEETS = 'too_many_tweets';

    case UNKNOWN_FIELD = 'unknown_field';

    case UNSUPPORTED_MEDIA_TYPE = 'unsupported_media_type';

    case WEBHOOK_INACTIVE = 'webhook_inactive';

    case WRITE_TRACKING_UNAVAILABLE = 'write_tracking_unavailable';

    case X_WRITE_UNCONFIRMED = 'x_write_unconfirmed';

    case X_ACCOUNT_FEATURE_REQUIRED = 'x_account_feature_required';

    case X_ACCOUNT_PROTECTED = 'x_account_protected';

    case X_ACCOUNT_SUSPENDED = 'x_account_suspended';

    case X_API_RATE_LIMITED = 'x_api_rate_limited';

    case X_API_UNAVAILABLE = 'x_api_unavailable';

    case X_API_UNAUTHORIZED = 'x_api_unauthorized';

    case X_AUTH_FAILURE = 'x_auth_failure';

    case X_CONTENT_TOO_LONG = 'x_content_too_long';

    case X_DAILY_LIMIT = 'x_daily_limit';

    case X_DM_NOT_ALLOWED = 'x_dm_not_allowed';

    case X_DUPLICATE_ACTION = 'x_duplicate_action';

    case X_LOGIN_AUTH_FAILED = 'x_login_auth_failed';

    case X_LOGIN_CHALLENGE = 'x_login_challenge';

    case X_LOGIN_DENIED = 'x_login_denied';

    case X_LOGIN_FAILED = 'x_login_failed';

    case X_LOGIN_PROXY_ERROR = 'x_login_proxy_error';

    case X_LOGIN_RATE_LIMITED = 'x_login_rate_limited';

    case X_LOGIN_SERVICE_UNAVAILABLE = 'x_login_service_unavailable';

    case X_LOGIN_SUSPENDED = 'x_login_suspended';

    case X_RATE_LIMITED = 'x_rate_limited';

    case X_REJECTED = 'x_rejected';

    case X_TARGET_NOT_FOUND = 'x_target_not_found';

    case X_TRANSIENT_ERROR = 'x_transient_error';

    case X_USER_LOOKUP_FAILED = 'x_user_lookup_failed';

    case X_WRITE_AMBIGUOUS = 'x_write_ambiguous';

    case X_WRITE_FAILED = 'x_write_failed';

    case X_ACCOUNT_CONNECT_PERMISSION_REQUIRED = 'x_account_connect_permission_required';

    case X_ACCOUNT_MISMATCH = 'x_account_mismatch';

    case API_KEY_EXPIRED = 'api_key_expired';

    case API_KEY_PAUSED = 'api_key_paused';

    case API_KEY_BUDGET_REACHED = 'api_key_budget_reached';

    case API_KEY_REVOKED = 'api_key_revoked';

    case IP_NOT_ALLOWED = 'ip_not_allowed';

    case CLOSED = 'closed';

    case INVALID_MEDIA_URL = 'invalid_media_url';

    case INVALID_MESSAGE_ID = 'invalid_message_id';

    case INSUFFICIENT_SCOPE = 'insufficient_scope';

    case JOB_NOT_FOUND = 'job_not_found';

    case MEDIA_NOT_UPLOADED = 'media_not_uploaded';

    case MEDIA_TOO_LARGE = 'media_too_large';

    case MEDIA_UNAVAILABLE = 'media_unavailable';

    case X_USERNAME_TAKEN = 'x_username_taken';

    case EXTRACTION_TERMINAL = 'extraction_terminal';

    case POST_UNAVAILABLE = 'post_unavailable';

    case PRICE_CHANGED = 'price_changed';

    case SESSION_REQUIRED = 'session_required';

    case BOOKMARK_FOLDERS_UNAVAILABLE = 'bookmark_folders_unavailable';

    case BROADCAST_NOT_FOUND = 'broadcast_not_found';

    case CONTRIBUTOR_NOT_FOUND = 'contributor_not_found';

    case CURSOR_ACCOUNT_UNAVAILABLE = 'cursor_account_unavailable';

    case DRAW_TOO_LARGE = 'draw_too_large';

    case EXPIRED = 'expired';

    case IDEMPOTENCY_IN_PROGRESS = 'idempotency_in_progress';

    case INVALID_BROADCAST_ID = 'invalid_broadcast_id';

    case INVALID_COMMUNITY_TOPIC = 'invalid_community_topic';

    case INVALID_CONTRIBUTOR_ALIAS = 'invalid_contributor_alias';

    case INVALID_CURSOR = 'invalid_cursor';

    case INVALID_JOB_FILTER = 'invalid_job_filter';

    case INVALID_JOB_ID = 'invalid_job_id';

    case INVALID_NEWS_ID = 'invalid_news_id';

    case INVALID_SPACE_ID = 'invalid_space_id';

    case LIKES_UNAVAILABLE = 'likes_unavailable';

    case LIST_NOT_FOUND = 'list_not_found';

    case MISSING_URL = 'missing_url';

    case NEWS_NOT_FOUND = 'news_not_found';

    case PAGINATION_STALLED = 'pagination_stalled';

    case REPLAY_UNAVAILABLE = 'replay_unavailable';

    case RETWEETERS_INCOMPLETE = 'retweeters_incomplete';

    case SEARCH_UNAVAILABLE = 'search_unavailable';

    case SPACE_CANCELED = 'space_canceled';

    case SPACE_NOT_ENDED = 'space_not_ended';

    case TELEGRAM_UNAVAILABLE = 'telegram_unavailable';

    case TOO_MANY_STREAMS = 'too_many_streams';

    case TOPUP_IN_PROGRESS = 'topup_in_progress';

    case UNSUPPORTED_CURSOR_PARAMETER = 'unsupported_cursor_parameter';

    case UNSUPPORTED_MEDIA_COMBINATION = 'unsupported_media_combination';

    case X_AUTOMATION_REFUSED = 'x_automation_refused';

    case X_COMMUNITY_CREATION_CLOSED = 'x_community_creation_closed';

    case X_COMMUNITY_NOT_JOINED = 'x_community_not_joined';

    case X_COMMUNITY_NOT_SELECTABLE = 'x_community_not_selectable';

    case X_COMMUNITY_POST_PUBLIC = 'x_community_post_public';

    case X_COMMUNITY_POST_REMOVED = 'x_community_post_removed';

    case X_DM_NOT_DELETED = 'x_dm_not_deleted';

    case X_DM_NOT_SENT = 'x_dm_not_sent';

    case X_IMAGE_INVALID = 'x_image_invalid';

    case X_MEDIA_REJECTED = 'x_media_rejected';

    case X_POST_NOT_SENT = 'x_post_not_sent';

    case X_REPLY_NOT_ALLOWED = 'x_reply_not_allowed';

    case X_REPLY_TARGET_UNAVAILABLE = 'x_reply_target_unavailable';

    case X_VIDEO_TOO_LARGE = 'x_video_too_large';

    case X_VIDEO_TOO_LONG = 'x_video_too_long';

    case WINDOW_UNREAD = 'window_unread';

    case X_DM_ENCRYPTION_REQUIRED = 'x_dm_encryption_required';

    case X_DM_PASSCODE_REQUIRED = 'x_dm_passcode_required';

    case X_NO_FREE_CONNECTION = 'x_no_free_connection';
}

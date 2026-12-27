<?php

// HiTechCloud Status Page: configuration of hitechcloud/status-page-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-status-page-config

return [
    // API base URL; empty uses the SDK default (https://status-page.hitechcloud.vn).
    'base_url' => env('HITECHCLOUD_STATUS_PAGE_URL'),

    // Webhook signing secret and maximum age of the signed timestamp in seconds (0 disables the age check).
    'webhook_secret' => env('HITECHCLOUD_STATUS_PAGE_WEBHOOK_SECRET'),
    'webhook_tolerance' => (int) env('HITECHCLOUD_STATUS_PAGE_WEBHOOK_TOLERANCE', 300),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_STATUS_PAGE_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_STATUS_PAGE_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_STATUS_PAGE_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];

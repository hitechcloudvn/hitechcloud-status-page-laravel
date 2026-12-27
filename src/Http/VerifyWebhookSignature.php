<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Http;

use HiTechCloud\Laravel\Core\ConfigRepository;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use HiTechCloud\StatusPage\Webhook;

/**
 * Verifies HiTechCloud Status Page webhook signatures (alias `hitechcloud.status-page.webhook`).
 * The decoded event is available as $request->attributes->get('hitechcloud_webhook').
 */
final class VerifyWebhookSignature extends WebhookMiddleware
{
    protected function secret(): ?string
    {
        return ConfigRepository::string((array) config('hitechcloud-status-page'), 'webhook_secret');
    }

    protected function verify(string $payload, array $headers, string $secret): mixed
    {
        $tolerance = config('hitechcloud-status-page.webhook_tolerance');

        return Webhook::verify($payload, self::flattenHeaders($headers), $secret, $tolerance === null ? null : (int) $tolerance);
    }
}

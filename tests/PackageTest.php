<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Tests;

use HiTechCloud\Laravel\StatusPage\Console\EndpointsCommand;
use HiTechCloud\Laravel\StatusPage\Facades\StatusPage;
use HiTechCloud\StatusPage\StatusPageClient;
use HiTechCloud\StatusPage\Exception\NotFoundError;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(StatusPageClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-status-page'));
        self::assertSame($client, StatusPage::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        StatusPage::request('GET', '/anything');
        self::assertSame('/v1/anything', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        StatusPage::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(4, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:status-page:endpoints')
            ->expectsOutputToContain('/{slug}/status.json')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:status-page:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/status-page-laravel')->assertExitCode(0);
    }

    /** @return array<string, string> server variables carrying the signed headers */
    private static function signedServer(): array
    {
        return [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HITECHCLOUD_SIGNATURE' => 'sha256=5970dc6e90d336b62f6e6153dfc629dea96d752b885a64a4b96e7428880f5c5f',
        ];
    }

    private function webhookRoute(): void
    {
        Route::post('/webhooks/status-page', static fn (Request $request) => response()->json([
            'event' => $request->attributes->get(WebhookMiddleware::ATTRIBUTE),
        ]))->middleware('hitechcloud.status-page.webhook');
    }

    public function testWebhookMiddlewareAcceptsSignedDelivery(): void
    {
        $this->webhookRoute();
        $body = '{"event":"test.event","data":{"id":1}}';
        $this->call('POST', '/webhooks/status-page', [], [], [], self::signedServer(), $body)
            ->assertOk()
            ->assertJson(['event' => json_decode($body, true)]);
    }

    public function testWebhookMiddlewareRejectsTamperedDelivery(): void
    {
        $this->webhookRoute();
        $body = str_replace('1', '2', '{"event":"test.event","data":{"id":1}}');
        $this->call('POST', '/webhooks/status-page', [], [], [], self::signedServer(), $body)
            ->assertStatus(401)
            ->assertJson(['ok' => false, 'error' => 'invalid_signature']);
    }
}

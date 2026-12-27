<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\StatusPage\Facades\StatusPage;
use HiTechCloud\Laravel\StatusPage\StatusPageServiceProvider;
use HiTechCloud\StatusPage\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\StatusPage\StatusPageClient::class);
        StatusPage::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, StatusPageServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudStatusPage' => StatusPage::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-status-page.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-status-page.webhook_secret', 'whsec_test');
        // The signing vector uses a fixed timestamp, so the age check is disabled in tests.
        $app['config']->set('hitechcloud-status-page.webhook_tolerance', 0);
    }
}

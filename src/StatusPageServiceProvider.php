<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\StatusPage\StatusPageClient;
use HiTechCloud\StatusPage\HttpSender;

/** Registers the HiTechCloud Status Page client, facade alias, commands and webhook middleware. */
final class StatusPageServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-status-page';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-status-page.php';
    }

    protected function clientClass(): string
    {
        return StatusPageClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/status-page-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new StatusPageClient($options);
    }

    public function boot(): void
    {
        parent::boot();
        $this->app->make('router')->aliasMiddleware('hitechcloud.status-page.webhook', Http\VerifyWebhookSignature::class);
    }
}

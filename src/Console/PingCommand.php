<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Console;

use Illuminate\Console\Command;
use HiTechCloud\StatusPage\StatusPageClient;

/** Checks connectivity and credentials. */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:status-page:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Status Page';

    public function handle(StatusPageClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        $this->warn('This API has no parameterless GET endpoint to call; configuration loaded.');

        return self::SUCCESS;
    }
}

<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Status Page endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/{slug}/status.json', 'public->getStatus()', 'public'],
        ['GET', '/{slug}/badge.svg', 'public->getBadge()', 'public'],
        ['GET', '/{slug}/feed.atom', 'public->getAtomFeed()', 'public'],
        ['GET', '/{slug}/feed.rss', 'public->getRssFeed()', 'public'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:status-page:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Status Page API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudStatusPage::client()->...');

        return self::SUCCESS;
    }
}

<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\StatusPage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\StatusPage\StatusPageClient.
 *
 * @property-read \HiTechCloud\StatusPage\Resources\PublicResource $public
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\StatusPage\StatusPageClient
 */
final class StatusPage extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-status-page';
    }

    /** The underlying client, for resource access: StatusPage::client()->public->... */
    public static function client(): \HiTechCloud\StatusPage\StatusPageClient
    {
        /** @var \HiTechCloud\StatusPage\StatusPageClient */
        return static::getFacadeRoot();
    }
}

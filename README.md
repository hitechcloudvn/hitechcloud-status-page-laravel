# HiTechCloud Status Page for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Status Page PHP SDK](https://github.com/hitechcloudvn/hitechcloud-status-page-sdk) (`hitechcloud/status-page-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-status-page-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-status-page-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/status-page-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-status-page-config
```

The service provider and the `HiTechCloudStatusPage` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_STATUS_PAGE_URL` | API base URL (default `https://status-page.hitechcloud.vn`) |
| `HITECHCLOUD_STATUS_PAGE_WEBHOOK_SECRET` | Webhook signing secret |
| `HITECHCLOUD_STATUS_PAGE_WEBHOOK_TOLERANCE` | Maximum webhook age in seconds (default 300) |
| `HITECHCLOUD_STATUS_PAGE_TIMEOUT`, `HITECHCLOUD_STATUS_PAGE_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\StatusPage\StatusPageClient;
use HiTechCloud\Laravel\StatusPage\Facades\StatusPage;

$client = app(StatusPageClient::class);
```

Errors are `HiTechCloud\StatusPage\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhooks

```php
Route::post('/webhooks/status-page', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.status-page.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

## Artisan

```bash
php artisan hitechcloud:status-page:ping        # check configuration and connectivity
php artisan hitechcloud:status-page:endpoints   # list the 4 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\StatusPage\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

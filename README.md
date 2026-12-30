<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Status Page for Laravel: Show service status and receive verified incident webhooks in Laravel"></p>

# HiTechCloud Status Page for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Status Page. It registers the PHP client `hitechcloud/status-page-sdk` in the container and adds a config file, a facade, webhook middleware and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12; the API itself needs no key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-status-page-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-status-page-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Status as JSON; SVG badge; Client from the container; One config file; Webhook middleware; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Receive events"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/status-page-laravel)](https://packagist.org/packages/hitechcloud/status-page-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/status-page-sdk`](https://github.com/hitechcloudvn/hitechcloud-status-page-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/status-page-laravel) and is discovered automatically by Laravel:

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

Other keys in `config/hitechcloud-status-page.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\StatusPage\StatusPageClient;
use HiTechCloud\Laravel\StatusPage\Facades\StatusPage;

$client = app(StatusPageClient::class);
```

Errors are `HiTechCloud\StatusPage\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `public` | 4 | Machine-readable page status; SVG status badge; Atom feed of active and recent incidents; RSS feed of active and recent incidents |

Each group is a property of the client, for example `StatusPage::client()->public`. `php artisan hitechcloud:status-page:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-status-page-sdk#readme).

## Webhooks

```php
Route::post('/webhooks/status-page', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.status-page.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

Events: `incident.created`, `incident.updated`, `incident.resolved`, `maintenance.scheduled`.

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)

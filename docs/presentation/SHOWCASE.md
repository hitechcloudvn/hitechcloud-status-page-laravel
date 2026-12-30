<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Status Page for Laravel"></p>

# HiTechCloud Status Page for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Show service status and receive verified incident webhooks in Laravel.

Download: [PowerPoint](hitechcloud-status-page-laravel-en.pptx) · [PDF](hitechcloud-status-page-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Incident mail is forwarded to the team by hand | The webhook route notifies the team through Laravel |
| Each webhook route repeats the signature check | The middleware rejects a wrong signature before your code runs |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Status as JSON; SVG badge; Client from the container; One config file; Webhook middleware; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Receive events">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/status-page-laravel | This package: provider, facade, config file and commands |
| hitechcloud/status-page-sdk | PHP client with 4 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-status-page.php | Published configuration, every value can come from .env |
| hitechcloud.status-page.webhook | Route middleware that verifies webhook signatures |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the webhook secret to .env if you receive webhooks
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/status-page-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-status-page-config

# .env
HITECHCLOUD_STATUS_PAGE_WEBHOOK_SECRET=...

php artisan hitechcloud:status-page:ping
php artisan hitechcloud:status-page:endpoints
```

## Before you deploy

- **Webhooks carry no timestamp.** Only the body is signed: store the event ID and ignore repeats
- **Cached for 20 seconds.** The public answers may be up to 20 seconds old
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-status-page-laravel-en.pdf)

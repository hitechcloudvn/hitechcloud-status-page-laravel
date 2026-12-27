# Changelog

All notable changes to `hitechcloud/status-page-laravel` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [0.1.0] - 2026-12-27

### Added
- Service provider with auto-discovery, configuration file `config/hitechcloud-status-page.php` and `HiTechCloudStatusPage` facade.
- Artisan commands `hitechcloud:status-page:ping` and `hitechcloud:status-page:endpoints` (4 endpoints).
- Webhook signature middleware `hitechcloud.status-page.webhook`.
- Support for Laravel 10, 11 and 12 on PHP 8.2+.

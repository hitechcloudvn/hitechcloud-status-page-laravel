<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Status Page cho Laravel: Hiện trạng thái dịch vụ và nhận webhook sự cố đã kiểm chữ ký trong Laravel"></p>

# HiTechCloud Status Page cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Status Page. Gói đăng ký client PHP `hitechcloud/status-page-sdk` vào container, kèm tệp cấu hình, facade, middleware webhook và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12; bản thân API không cần khoá.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-status-page-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-status-page-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Trạng thái JSON; Huy hiệu SVG; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/status-page-laravel)](https://packagist.org/packages/hitechcloud/status-page-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/status-page-sdk`](https://github.com/hitechcloudvn/hitechcloud-status-page-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/status-page-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/status-page-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-status-page-config
```

Service provider và facade `HiTechCloudStatusPage` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_STATUS_PAGE_URL` | Địa chỉ API (mặc định `https://status-page.hitechcloud.vn`) |
| `HITECHCLOUD_STATUS_PAGE_WEBHOOK_SECRET` | Secret ký webhook |
| `HITECHCLOUD_STATUS_PAGE_WEBHOOK_TOLERANCE` | Độ trễ tối đa của webhook, giây (mặc định 300) |
| `HITECHCLOUD_STATUS_PAGE_TIMEOUT`, `HITECHCLOUD_STATUS_PAGE_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Các mục khác trong `config/hitechcloud-status-page.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\StatusPage\StatusPageClient;
use HiTechCloud\Laravel\StatusPage\Facades\StatusPage;

$client = app(StatusPageClient::class);
```

Lỗi là lớp con của `HiTechCloud\StatusPage\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `public` | 4 | Trạng thái trang dạng JSON; Huy hiệu trạng thái SVG; Nguồn Atom sự cố đang mở và gần đây; Nguồn RSS sự cố đang mở và gần đây |

Mỗi nhóm là một thuộc tính của client, ví dụ `StatusPage::client()->public`. `php artisan hitechcloud:status-page:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-status-page-sdk/blob/main/README.vi.md).

## Webhook

```php
Route::post('/webhooks/status-page', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.status-page.webhook');
```

Bỏ route này khỏi kiểm tra CSRF. Chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}` và code của bạn không chạy.

Sự kiện: `incident.created`, `incident.updated`, `incident.resolved`, `maintenance.scheduled`.

## Lệnh Artisan

```bash
php artisan hitechcloud:status-page:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:status-page:endpoints   # liệt kê 4 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\StatusPage\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)

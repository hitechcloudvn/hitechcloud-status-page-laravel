<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Status Page cho Laravel"></p>

# Showcase: HiTechCloud Status Page cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Hiện trạng thái dịch vụ và nhận webhook sự cố đã kiểm chữ ký trong Laravel.

Tải về: [PowerPoint](hitechcloud-status-page-laravel-vi.pptx) · [PDF](hitechcloud-status-page-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Thư báo sự cố được chuyển tiếp bằng tay | Route webhook báo cho đội qua hệ thống thông báo của Laravel |
| Route webhook nào cũng phải tự kiểm chữ ký | Middleware chặn chữ ký sai trước khi code của bạn chạy |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Trạng thái JSON; Huy hiệu SVG; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/status-page-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/status-page-sdk | Client PHP với 4 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-status-page.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| hitechcloud.status-page.webhook | Middleware cho route, kiểm chữ ký webhook |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm secret webhook vào .env nếu có nhận webhook
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/status-page-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-status-page-config

# .env
HITECHCLOUD_STATUS_PAGE_WEBHOOK_SECRET=...

php artisan hitechcloud:status-page:ping
php artisan hitechcloud:status-page:endpoints
```

## Trước khi triển khai

- **Webhook không có timestamp.** Chỉ thân được ký: hãy lưu mã sự kiện và bỏ qua lần lặp
- **Lưu đệm 20 giây.** Phản hồi công khai có thể cũ tối đa 20 giây
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-status-page-laravel-vi.pdf)

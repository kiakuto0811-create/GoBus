# GoBus - Hệ thống đặt vé xe khách

GoBus là ứng dụng web hỗ trợ hành khách tra cứu tuyến xe và gửi yêu cầu đặt vé trực tuyến. Quản trị viên có thể quản lý tuyến xe, theo dõi booking và cập nhật trạng thái xử lý.

## Tổng quan

Ứng dụng được xây dựng theo mô hình MVC bằng PHP:

- Giao diện: HTML, CSS, JavaScript và PHP templates
- Backend: PHP, PDO và REST API
- Cơ sở dữ liệu: MySQL / MariaDB
- Xác thực: JWT và session

Dữ liệu vé xe được tổ chức qua các bảng `bus_routes`, `buses`, `bus_seats`, `bus_trips`, `bus_bookings`, `bus_booking_seats` và `bus_payments`.

## Chức năng

### Hành khách

- Xem các tuyến xe và tìm tuyến theo điểm đến
- Gửi yêu cầu đặt vé theo ngày khởi hành và số hành khách
- Theo dõi trạng thái yêu cầu trong khu vực tài khoản

### Quản trị viên

- Thêm tuyến xe và bật/tắt tuyến
- Xem danh sách và chi tiết yêu cầu đặt vé
- Cập nhật trạng thái booking và ghi chú quản trị
- Theo dõi tổng quan booking, tuyến, xe và chuyến

Tìm chuyến theo giờ chạy, quản lý lịch xe, chọn ghế và thanh toán trực tuyến là các chức năng đang tiếp tục phát triển. Yêu cầu đặt vé hiện tại chưa được gán xe hoặc ghế.

## Công nghệ

- PHP 8.x
- MySQL / MariaDB
- Apache / XAMPP
- Composer
- Firebase JWT
- PDO và prepared statements

## Cấu trúc dự án

```text
.
├── admin/                  # giao diện quản trị
├── api/                    # REST API và controllers
├── app/                    # controllers, models và views
├── core/                   # thành phần MVC dùng chung
├── database.sql            # schema cơ sở dữ liệu nền
├── database/migrations/    # schema bổ sung cho đặt vé xe
├── includes/               # cấu hình và thành phần giao diện
├── public/                 # entry point, CSS và JavaScript
├── composer.json
└── composer.lock
```

## Cài đặt và chạy local

### Yêu cầu

- XAMPP hoặc môi trường PHP + MySQL/MariaDB tương đương
- Composer
- Apache có bật `mod_rewrite` và cho phép `.htaccess`

### Cài đặt

```bash
git clone <repo-url>
cd GoBus
composer install
```

1. Tạo database tên `webdulich`.
2. Import `database.sql`.
3. Chạy lần lượt các migration trong `database/migrations/`:
   - `001_bus_ticketing.sql`
   - `002_bus_booking_admin_notes.sql`
   - `003_bus_booking_requests.sql`
4. Cấu hình kết nối database trong môi trường chạy. Mặc định local là `localhost`, user `root`, mật khẩu rỗng, database `webdulich`.
5. Đặt dự án trong `C:\xampp\htdocs\tour1` hoặc tạo junction `tour1` trỏ tới thư mục dự án. Bật Apache và MySQL, sau đó truy cập:

```text
http://localhost/tour1/
```

Nếu dùng tên thư mục khác, thay `tour1` trong URL bằng tên thư mục đó.

## Tài khoản quản trị

Đăng nhập bằng tài khoản quản trị được cấu hình trong database của môi trường đang chạy. Không dùng tài khoản mẫu trên môi trường công khai.

## Kiểm tra PHP

```bash
php -l api/controllers/AuthController.php
php -l api/controllers/UserBookingController.php
php -l api/controllers/AdminBookingController.php
```

## Quy trình Git

Stage riêng các file thuộc thay đổi và kiểm tra trước khi commit:

```bash
git status --short
git add <file-path>
git diff --cached --check
git commit -m "type(scope): describe change"
```

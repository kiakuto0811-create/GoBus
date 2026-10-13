# GoTravel Bus Booking

Dự án này là phiên bản chuyển đổi từ hệ thống du lịch sang hệ thống đặt vé xe khách theo mô hình web bán vé trực tuyến. Mục tiêu chính là quản lý tuyến đường, xe, chuyến đi, chỗ ngồi và đặt vé cho khách hàng với giao diện web quản trị và giao diện người dùng đơn giản, dễ mở rộng.

## 1. Tổng quan

Hệ thống đang phát triển theo hướng MVC PHP với:
- Frontend: HTML, CSS, JavaScript, template PHP
- Backend: PHP + PDO
- Database: MySQL / MariaDB
- Auth: JWT + session
- Cấu trúc dự án: MVC + API controller riêng

Dự án vẫn giữ lại cấu trúc ban đầu của hệ thống du lịch nhưng đã bổ sung các bảng dữ liệu mới cho mô hình đặt vé xe:
- `bus_routes`
- `buses`
- `bus_seats`
- `bus_trips`
- `bus_bookings`
- `bus_booking_seats`
- `bus_payments`

## 2. Tính năng chính

### Quản trị viên
- Quản lý tuyến đường (điểm đi, điểm đến)
- Quản lý xe khách / nhà xe
- Quản lý chuyến đi theo tuyến và thời gian
- Xem danh sách đặt vé
- Xem chi tiết booking
- Cập nhật trạng thái booking
- Ghi chú admin cho đơn hàng

### Khách hàng
- Tìm kiếm chuyến đi theo điểm đi - điểm đến
- Chọn chuyến và ghế ngồi
- Đặt vé
- Xem thông tin đơn hàng
- Quản lý liên hệ và xác nhận thanh toán

## 3. Công nghệ sử dụng

- PHP 8.x
- MySQL / MariaDB
- Apache / XAMPP
- Composer
- Firebase JWT
- PDO, prepared statements
- MVC architecture

## 4. Cấu trúc thư mục

```text
.
├── admin/                  # giao diện quản trị
├── api/                    # API backend
│   ├── controllers/
│   ├── core/
│   └── models/
├── app/                    # app frontend MVC
│   ├── controllers/
│   ├── models/
│   └── views/
├── core/                   # core framework
├── database.sql            # schema cũ của dự án gốc
├── database/
│   └── migrations/         # migration cho bus ticketing
├── public/                 # entry point web
├── includes/               # config chung
├── composer.json
├── Dockerfile
├── docker-compose.yml
├── index.php
├── readme.md
└── vendor/                 # thư viện Composer
```

## 5. Cài đặt môi trường

### Yêu cầu
- XAMPP / WAMP / PHP + MySQL
- Composer
- Apache hoặc PHP built-in server

### Bước 1: Clone project

```bash
git clone <repo-url>
cd tourdulich-main
```

### Bước 2: Cài đặt dependency

```bash
composer install
```

### Bước 3: Khởi động MySQL và Apache

- Mở XAMPP
- Start Apache
- Start MySQL

### Bước 4: Import database

- Import file `database.sql` vào database `webdulich`
- Sau đó chạy các migration trong thư mục `database/migrations/` nếu cần bổ sung schema mới cho đặt vé xe

Các file migration quan trọng:
- `database/migrations/001_bus_ticketing.sql`
- `database/migrations/002_bus_booking_admin_notes.sql`

## 6. Chạy ứng dụng

### Local trên XAMPP

- Copy thư mục dự án vào `htdocs`
- Truy cập:

```text
http://localhost/tourdulich-main/public/
```

Nếu đang chạy trong thư mục gốc khác, điều chỉnh đường dẫn tương ứng.

## 7. Tài khoản mặc định

Dự án gốc vẫn có dữ liệu admin cũ từ hệ thống tour du lịch. Trong phiên bản hiện tại, hệ thống đã hỗ trợ login admin tương thích với password legacy để vẫn chạy ổn định trên dữ liệu cũ.

Tài khoản admin thường dùng:
- Username: `admin`
- Password: `admin`

## 8. Lưu ý kỹ thuật

- Dự án này đang trong quá trình chuyển đổi từ mô hình du lịch sang mô hình đặt vé xe.
- Không nên xóa dữ liệu cũ quá sớm vì nhiều component vẫn còn dùng schema `tour` cũ.
- Các mô hình mới được bổ sung theo kiểu additive để đảm bảo hệ thống không bị vỡ.
- Đối với feature tối ưu, cần tiếp tục hoàn thiện các phần:
  1. Quản lý tuyến đường
  2. Quản lý xe và chuyến đi
  3. Tìm kiếm chuyến đi phía khách hàng
  4. Chọn ghế và đặt vé
  5. Thanh toán và xác nhận đặt chỗ

## 9. Môi trường phát triển khuyến nghị

Nên dùng:
- XAMPP trên Windows hoặc Linux
- PHP 8.x
- MySQL 8 / MariaDB 10.4+
- Browser Chrome / Edge

## 10. Ghi chú

README này đang được cập nhật để phản ánh đúng hướng phát triển của dự án: từ hệ thống du lịch sang ứng dụng đặt vé xe khách, nhưng vẫn giữ lại cấu trúc cũ để tương thích với phần mềm quản trị và API hiện có.

## 11. Một số lệnh hữu ích

```bash
# Kiểm tra syntax PHP
php -l api/controllers/AuthController.php
php -l api/controllers/AdminBookingController.php

# Kiểm tra Git status
git status

# Commit thay đổi
git add .
git commit -m "feat: update bus booking flow"
```


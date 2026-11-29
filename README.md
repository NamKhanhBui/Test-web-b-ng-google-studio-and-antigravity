# Bếp Việt Express — Hệ thống Đặt Đồ Ăn Trực Tuyến & Trợ lý AI Gemini

Website đặt đồ ăn Việt Nam trực tuyến hoàn chỉnh xây dựng bằng **PHP Laravel 9**, **Blade + Tailwind CSS**, **MySQL (XAMPP)** và tích hợp **Trợ lý AI Gợi ý Món Ăn (Google Gemini API)**.

---

## Tính năng chính

### Giao diện Khách hàng
- **Trang chủ & Thực đơn:** Banner khuyến mãi, 5 danh mục món ăn Việt Nam (*Cơm, Phở, Bún, Đồ ăn nhanh, Đồ uống*), lọc theo danh mục / khoảng giá, sắp xếp bán chạy / giá tăng giảm, tìm kiếm theo tên.
- **Chi tiết món ăn:** Chọn kích cỡ (Size), Topping động, số lượng và xem giá cập nhật theo thời gian thực.
- **Giỏ hàng & Thanh toán (Sandbox):** Thêm/sửa/xóa món, áp mã giảm giá (`promotions`), tự động tính phí giao hàng (miễn phí từ 150.000đ), hỗ trợ COD hoặc mô phỏng thanh toán Sandbox (VNPay / MoMo).
- **Theo dõi đơn hàng 6 trạng thái:** `Chờ xác nhận` → `Đã xác nhận` → `Đang chuẩn bị` → `Đang giao` → `Đã giao` / `Đã hủy`, tự động cập nhật trạng thái theo thời gian thực (polling), cho phép hủy đơn khi còn ở trạng thái *Chờ xác nhận*.
- **Tài khoản khách hàng:** Đăng ký, đăng nhập, quản lý thông tin cá nhân, sổ địa chỉ giao hàng và lịch sử đơn hàng.
- **Trợ lý AI Gợi ý Món Ăn (Google Gemini):** Nút chat nổi ở góc dưới bên phải giao diện khách hàng. Backend gọi Google Gemini API sử dụng `GEMINI_API_KEY` trong `.env` (không lộ key ra Frontend), đọc trực tiếp thực đơn và khuyến mãi từ MySQL để tư vấn món theo sở thích, thời tiết, ngân sách và hỗ trợ thêm nhanh vào giỏ hàng.

### Trang Quản trị Admin (`/admin`)
- **Phân quyền bảo mật:** Chỉ tài khoản có `role = admin` mới truy cập được qua middleware `EnsureUserIsAdmin`.
- **Dashboard:** Thống kê tổng đơn hàng, doanh thu, khách hàng, món ăn, đơn chờ xử lý, biểu đồ doanh thu 7 ngày (Chart.js), top món bán chạy.
- **Quản lý Món ăn & Danh mục:** CRUD đầy đủ, upload hình ảnh món ăn (`public/uploads/foods/`), cấu hình Size/Topping, bật/tắt trạng thái còn hàng/hết hàng.
- **Quản lý Đơn hàng:** Tìm kiếm/lọc đơn hàng, cập nhật trạng thái theo đúng quy trình 6 bước.
- **Quản lý Khách hàng:** Xem danh sách, lịch sử mua hàng, khóa/mở khóa tài khoản.
- **Quản lý Khuyến mãi:** Tạo, sửa, xóa mã giảm giá theo `%` hoặc số tiền cố định, giới hạn lượt dùng, ngày hết hạn, đơn tối thiểu.

---

## Yêu cầu hệ thống
- **PHP:** `>= 8.0` (đã kiểm thử với PHP 8.0.30 trên XAMPP)
- **Composer:** `>= 2.x`
- **Database:** MySQL / MariaDB (XAMPP)

---

## Hướng dẫn cài đặt & chạy dự án

### 1. Clone mã nguồn & cài đặt thư viện PHP
```bash
git clone https://github.com/NamKhanhBui/Test-web-b-ng-google-studio-and-antigravity.git
cd Test-web-b-ng-google-studio-and-antigravity
composer install
```

### 2. Cấu hình môi trường (`.env`)
Sao chép file mẫu `.env.example` thành `.env`:
```bash
cp .env.example .env
```
Mở file `.env` và cập nhật thông tin kết nối MySQL (XAMPP mặc định) cùng khóa Google Gemini API của bạn:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=food_order_db
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_gemini_api_key_here
```
Tạo `APP_KEY`:
```bash
php artisan key:generate
```

### 3. Tạo Database, chạy Migrate & Seeder dữ liệu mẫu
Khởi động **Apache** và **MySQL** trong **XAMPP Control Panel**, tạo database `food_order_db` (UTF-8 `utf8mb4_unicode_ci`), sau đó chạy:
```bash
php artisan migrate --seed
```

### 4. Khởi chạy server thử nghiệm
```bash
php artisan serve
```
Truy cập trình duyệt tại: **http://127.0.0.1:8000**

---

## Tài khoản & Mã khuyến mãi mẫu (Seeder)

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| **Admin** | `admin@foodorder.vn` | `Admin@123` |
| **Khách hàng 1** | `khachhang@foodorder.vn` | `12345678` |
| **Khách hàng 2** | `minhanh@example.com` | `12345678` |

- **Mã giảm giá:** `CHAO20` (giảm 20% tối đa 30.000đ cho đơn từ 80.000đ), `FREESHIP15` (giảm 15.000đ cho đơn từ 50.000đ), `TIEC50K` (giảm 50.000đ cho đơn từ 250.000đ).

---

## Chạy kiểm thử tự động (Tests)
Tạo thêm database `food_order_test` trên MySQL nếu chưa có, sau đó chạy:
```bash
php artisan test
```

---

## Hướng dẫn Deploy miễn phí lên Render (TiDB Cloud & Cloudinary)

Dự án đã được cấu hình sẵn **Dockerfile (PHP 8.2 Apache)**, hỗ trợ kết nối MySQL trên TiDB Cloud và lưu trữ hình ảnh trên Cloudinary.

### 1. Chuẩn bị dịch vụ miễn phí
1. **TiDB Cloud (Serverless MySQL miễn phí):**
   - Đăng ký tại [tidbcloud.com](https://tidbcloud.com).
   - Tạo Serverless Cluster (miễn phí), lấy thông tin kết nối: Host, Port (thường là 4000), Database, Username, Password.
2. **Cloudinary (Lưu trữ ảnh miễn phí):**
   - Đăng ký tài khoản tại [cloudinary.com](https://cloudinary.com).
   - Copy biến `API Environment variable` (dạng `cloudinary://API_KEY:API_SECRET@CLOUD_NAME`).
3. **Google AI Studio (Gemini API):**
   - Lấy API Key tại [aistudio.google.com](https://aistudio.google.com).

### 2. Deploy lên Render
1. Đăng nhập [render.com](https://render.com), chọn **New +** &rarr; **Web Service**.
2. Kết nối tới repository GitHub này.
3. Cấu hình Web Service:
   - **Runtime:** `Docker` (Render sẽ tự động build từ `Dockerfile`).
   - **Instance Type:** `Free`.
4. Thêm các biến môi trường (**Environment Variables**) trong Render Dashboard:
   - `APP_NAME`: `Bếp Việt Express`
   - `APP_ENV`: `production`
   - `APP_DEBUG`: `false`
   - `APP_KEY`: *(Chạy `php artisan key:generate --show` để lấy key)*
   - `APP_URL`: `https://<ten-app-cua-ban>.onrender.com`
   - `DB_CONNECTION`: `mysql`
   - `DB_HOST`: `<host-tidb-cloud>`
   - `DB_PORT`: `4000`
   - `DB_DATABASE`: `<database-name>`
   - `DB_USERNAME`: `<username-tidb>`
   - `DB_PASSWORD`: `<password-tidb>`
   - `MYSQL_ATTR_SSL_CA`: `/etc/ssl/certs/ca-certificates.crt`
   - `CLOUDINARY_URL`: `cloudinary://<api_key>:<api_secret>@<cloud_name>`
   - `GEMINI_API_KEY`: `<your-gemini-api-key>`
5. Nhấn **Create Web Service**. Khi container khởi động, Render sẽ tự động chạy:
   `php artisan migrate --force && php artisan db:seed --force && php artisan storage:link && apache2-foreground`

### 3. Giữ Server luôn thức 24/7 (Uptime Monitoring)
Gói Render Free sẽ ngủ sau 15 phút không có lượt truy cập. Để giữ server luôn thức:
- Tạo tài khoản miễn phí tại [cron-job.org](https://cron-job.org) hoặc [uptimerobot.com](https://uptimerobot.com).
- Thiết lập ping định kỳ 5-10 phút/lần tới đường dẫn:
  `https://<ten-app-cua-ban>.onrender.com/health`
- Route `/health` trả về `OK` (mã HTTP 200, không tốn tài nguyên truy vấn database).


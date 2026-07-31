# N Camera

Website bán máy ảnh (niên luận CNTT) — PHP + MySQL (XAMPP) + Bootstrap 5.

## Yêu cầu
- XAMPP (PHP 8.x, MySQL/MariaDB, Apache)
- Trình duyệt hiện đại

## Cài đặt nhanh
1. Clone repo vào `C:\xampp\htdocs\N_Camera` (hoặc VirtualHost tương đương).
2. Tạo database và import:
   - `database/camera_shop.sql` (schema)
   - `database/seed.sql` (dữ liệu mẫu)
   - Chạy thêm: `php database/migrate_site_media.php`
   - (Nếu tiếng Việt lỗi) `php database/fix_encoding.php`
3. Kiểm tra cấu hình MySQL tại `config/database.php` (mặc định XAMPP: user `root`, password trống).
4. Mở: `http://localhost/N_Camera/`

## Tài khoản mẫu
- Admin: `admin@camerashop.vn` / `Admin@123`
- Khách: `customer@ncamera.vn` / `Admin@123`
- Coupon: `NCAMERA10`

## Tính năng chính
- Storefront: trang chủ, sản phẩm, chi tiết, giỏ hàng, checkout, đăng nhập/ký, đơn hàng
- Admin: dashboard, sản phẩm (upload ảnh), đơn hàng, khách hàng, báo cáo, hình trưng bày
- Ràng buộc: bắt đăng nhập khi mua hàng; đánh giá chỉ sau khi đơn delivered

## Cấu trúc
```
N_Camera/
  admin/           # Trang quản trị
  actions/         # Xử lý form POST
  assets/          # CSS, JS, uploads
  config/          # Cấu hình DB
  database/        # SQL + migration
  includes/        # Bootstrap, auth, cart, helpers
  *.php            # Trang khách
```

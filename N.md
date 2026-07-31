# 📷 Camera Shop — Niên luận cơ sở Công nghệ Thông tin

## Mô tả dự án
Website bán máy chụp ảnh trực tuyến hoàn chỉnh, bao gồm trang bán hàng cho khách hàng và trang quản trị cho Admin.

## Stack công nghệ
- **Backend**: PHP 8.x + Laravel (MVC)
- **Database**: Microsoft SQL Server
- **Frontend**: Bootstrap 5 + Blade Template + JavaScript
- **Tools**: XAMPP, SSMS (SQL Server Management Studio)
- **Auth**: Laravel built-in Auth + Middleware phân quyền theo role

---

## Cấu trúc phân quyền
| Role | Truy cập |
|---|---|
| `customer` | Trang bán hàng (`/`, `/products`, `/cart`, `/orders`...) |
| `admin` | Trang quản trị (`/admin/*`) |
| `staff` | Tương tự admin nhưng giới hạn một số chức năng |

---

## Thiết kế CSDL — 14 bảng

### Nhóm Sản phẩm
| Bảng | Chức năng |
|---|---|
| `categories` | Danh mục sản phẩm (DSLR, Mirrorless, Compact...), hỗ trợ danh mục con qua `parent_id` |
| `brands` | Thương hiệu (Canon, Nikon, Sony, Fujifilm, Olympus) |
| `products` | Bảng trung tâm: tên, giá, tồn kho, mô tả, thumbnail |
| `product_images` | Nhiều ảnh cho 1 sản phẩm, có `is_primary` và `sort_order` |
| `product_specs` | Thông số kỹ thuật dạng key-value: `spec_group`, `spec_name`, `spec_value` |

### Nhóm Người dùng
| Bảng | Chức năng |
|---|---|
| `users` | Tài khoản, phân quyền bằng cột `role` (customer/admin/staff) |
| `addresses` | Nhiều địa chỉ giao hàng cho 1 user, có `is_default` |

### Nhóm Mua hàng
| Bảng | Chức năng |
|---|---|
| `coupons` | Mã giảm giá: loại percent/fixed, giới hạn số lần dùng, thời hạn |
| `orders` | Đơn hàng: trạng thái, thông tin người nhận, tổng tiền, phương thức thanh toán |
| `order_items` | Chi tiết đơn: lưu `product_name` và `unit_price` tại thời điểm mua |
| `cart_items` | Giỏ hàng tạm, hỗ trợ cả user đăng nhập (`user_id`) và khách vãng lai (`session_id`) |
| `feedback` | Đánh giá sản phẩm (1-5 sao), cần Admin duyệt (`is_approved`) trước khi hiển thị |

### Nhóm Tiện ích
| Bảng | Chức năng |
|---|---|
| `wishlists` | Sản phẩm yêu thích của user |
| `activity_logs` | Nhật ký hoạt động Admin |

---

## Quan hệ giữa các bảng

```
categories ──< products >── brands
               │
               ├──< product_images   (1 SP → nhiều ảnh, ON DELETE CASCADE)
               ├──< product_specs    (1 SP → nhiều thông số, ON DELETE CASCADE)
               ├──< order_items >─── orders >─── users
               ├──< cart_items  >─── users
               ├──< feedback    >─── users
               └──< wishlists   >─── users

users ──< addresses          (ON DELETE CASCADE)
orders ── coupon_code        (VARCHAR, tham chiếu mềm — không dùng FK cứng)
feedback >── orders          (nullable — order_id có thể NULL)
categories >── categories    (self-join: parent_id)
```

### Giải thích các quan hệ chính
- **categories → products**: 1 danh mục chứa nhiều sản phẩm
- **brands → products**: 1 thương hiệu có nhiều sản phẩm
- **products → product_images**: 1 sản phẩm có nhiều ảnh
- **products → product_specs**: 1 sản phẩm có nhiều thông số kỹ thuật
- **users → orders**: 1 user đặt nhiều đơn hàng (`user_id` nullable — hỗ trợ đặt không đăng nhập)
- **orders → order_items**: 1 đơn hàng chứa nhiều sản phẩm
- **users ↔ products** qua `cart_items`: nhiều–nhiều (giỏ hàng)
- **users ↔ products** qua `feedback`: nhiều–nhiều, UNIQUE(user_id, product_id)
- **users ↔ products** qua `wishlists`: nhiều–nhiều, UNIQUE(user_id, product_id)

---

## Chi tiết các bảng quan trọng

### `products`
```sql
product_id, category_id (FK), brand_id (FK),
name, slug (UNIQUE), sku (UNIQUE),
description, short_desc,
price DECIMAL(15,0), original_price DECIMAL(15,0),
stock_qty INT DEFAULT 0, sold_qty INT DEFAULT 0,
thumbnail_url, is_featured BIT, is_active BIT,
created_at, updated_at
```

### `orders` — Trạng thái đơn hàng
```
pending → confirmed → processing → shipping → delivered
                                             → cancelled
                                             → refunded
```
```sql
order_id, user_id (FK nullable),
order_code NVARCHAR(20) UNIQUE,   -- VD: CS20241201_0001
order_status NVARCHAR(15),
recipient_name, recipient_phone, shipping_address,
subtotal, shipping_fee, discount_amount, total_amount,
payment_method (cod/bank_transfer/momo/vnpay),
payment_status (unpaid/paid/refunded),
coupon_code, note, created_at, updated_at
```

### `order_items` — Lưu snapshot tại thời điểm mua
```sql
-- QUAN TRỌNG: Lưu lại product_name và unit_price
-- để tránh bị ảnh hưởng khi SP đổi tên/giá sau này
item_id, order_id (FK), product_id (FK),
product_name NVARCHAR(255),  -- snapshot
product_sku NVARCHAR(50),    -- snapshot
unit_price DECIMAL(15,0),    -- snapshot
quantity, subtotal
```

### `cart_items` — Hỗ trợ cả 2 loại user
```sql
cart_id, user_id (FK nullable), session_id NVARCHAR(100),
product_id (FK), quantity,
UNIQUE(user_id, product_id)  -- tránh trùng sản phẩm trong giỏ
```

### `feedback`
```sql
feedback_id, product_id (FK), user_id (FK), order_id (FK nullable),
rating TINYINT CHECK(1-5), content,
is_approved BIT DEFAULT 0,  -- Admin duyệt trước khi hiển thị
UNIQUE(user_id, product_id) -- mỗi người 1 đánh giá / sản phẩm
```

---

## Chức năng hệ thống

### Khách hàng
- Đăng ký / Đăng nhập / Đăng xuất
- Xem danh sách sản phẩm, lọc theo danh mục / thương hiệu / giá
- Tìm kiếm sản phẩm theo tên, thương hiệu, từ khóa
- Xem chi tiết sản phẩm (thông số kỹ thuật, ảnh, đánh giá)
- Thêm / chỉnh sửa / xóa sản phẩm trong giỏ hàng
- Đặt hàng (chọn địa chỉ, phương thức thanh toán, áp mã giảm giá)
- Theo dõi & hủy đơn hàng
- Đánh giá sản phẩm sau khi mua
- Quản lý địa chỉ giao hàng

### Admin
- Dashboard thống kê (doanh thu, đơn hàng, sản phẩm sắp hết hàng)
- Quản lý danh mục (CRUD)
- Quản lý thương hiệu (CRUD)
- Quản lý sản phẩm: CRUD + upload ảnh + thêm thông số kỹ thuật
- Quản lý đơn hàng: xem, cập nhật trạng thái
- Quản lý tài khoản khách hàng
- Duyệt / ẩn đánh giá sản phẩm
- Quản lý mã giảm giá (Coupon)
- Báo cáo doanh thu, sản phẩm bán chạy

---

## Thứ tự code khuyến nghị

```
Bước 1: Migration (tạo 14 bảng theo đúng thứ tự FK)
         categories → brands → products → product_images
         → product_specs → users → addresses → coupons
         → orders → order_items → cart_items → feedback
         → wishlists → activity_logs

Bước 2: Seeder (dữ liệu mẫu)
         - 5 thương hiệu: Canon, Nikon, Sony, Fujifilm, Olympus
         - 5 danh mục: DSLR, Mirrorless, Compact, Ống kính, Phụ kiện
         - 8 sản phẩm mẫu
         - 1 tài khoản admin: admin@camerashop.vn / Admin@123

Bước 3: Model + Relationship (hasMany, belongsTo, belongsToMany)

Bước 4: Auth (đăng ký, đăng nhập, Middleware phân quyền)

Bước 5: Trang sản phẩm (danh sách, chi tiết, tìm kiếm, lọc)

Bước 6: Giỏ hàng + Đặt hàng + Theo dõi đơn

Bước 7: Trang Admin (CRUD sản phẩm, quản lý đơn hàng)

Bước 8: Báo cáo + Thống kê + Duyệt feedback
```

---

## Quy tắc code

- Dùng **Eloquent ORM**, không viết SQL thuần trực tiếp
- Mật khẩu dùng `Hash::make()` (Bcrypt), kiểm tra bằng `Hash::check()`
- Validate dữ liệu bằng **Form Request** (`php artisan make:request`)
- Middleware `CheckAdmin` kiểm tra `auth()->user()->role === 'admin'` cho tất cả route `/admin/*`
- Upload ảnh dùng `Storage::disk('public')`, lưu path vào DB
- Tên route đặt theo chuẩn: `products.index`, `products.show`, `admin.products.store`...
- Dùng **View Composer** để truyền categories và brands vào tất cả view

---

## Cấu hình SQL Server trong Laravel

### `.env`
```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=camera_shop
DB_USERNAME=sa
DB_PASSWORD=your_password
```

### `config/database.php` — Thêm collation tiếng Việt
```php
'sqlsrv' => [
    'driver'   => 'sqlsrv',
    'host'     => env('DB_HOST', 'localhost'),
    'port'     => env('DB_PORT', '1433'),
    'database' => env('DB_DATABASE', 'camera_shop'),
    'username' => env('DB_USERNAME', 'sa'),
    'password' => env('DB_PASSWORD', ''),
    'charset'  => 'utf8',
    'prefix'   => '',
    'prefix_indexes' => true,
],
```

---

## Dữ liệu mẫu (Seeder)

### Thương hiệu
| ID | Tên | Slug | Nước |
|---|---|---|---|
| 1 | Canon | canon | Nhật Bản |
| 2 | Nikon | nikon | Nhật Bản |
| 3 | Sony | sony | Nhật Bản |
| 4 | Fujifilm | fujifilm | Nhật Bản |
| 5 | Olympus | olympus | Nhật Bản |

### Danh mục
| ID | Tên | Slug |
|---|---|---|
| 1 | Máy ảnh DSLR | may-anh-dslr |
| 2 | Máy ảnh Mirrorless | may-anh-mirrorless |
| 3 | Máy ảnh Compact | may-anh-compact |
| 4 | Ống kính | ong-kinh |
| 5 | Phụ kiện | phu-kien |

### Sản phẩm mẫu
| Tên | Brand | Category | Giá | Tồn kho |
|---|---|---|---|---|
| Canon EOS 90D | Canon | DSLR | 25,900,000 | 15 |
| Nikon D7500 | Nikon | DSLR | 22,500,000 | 10 |
| Sony Alpha A7 III | Sony | Mirrorless | 52,000,000 | 8 |
| Fujifilm X-T5 | Fujifilm | Mirrorless | 39,900,000 | 12 |
| Canon PowerShot G7X III | Canon | Compact | 16,500,000 | 20 |
| Sony ZV-1 II | Sony | Compact | 13,900,000 | 18 |
| Nikon Z50 II | Nikon | Mirrorless | 19,900,000 | 14 |
| Olympus OM-5 | Olympus | Mirrorless | 28,500,000 | 6 |

### Tài khoản Admin mặc định
```
Email   : admin@camerashop.vn
Password: Admin@123
Role    : admin
```

---

## Lệnh Artisan thường dùng

```bash
# Tạo Migration
php artisan make:migration create_products_table

# Tạo Model kèm Migration + Controller
php artisan make:model Product -mcr

# Tạo Form Request
php artisan make:request StoreProductRequest

# Tạo Middleware
php artisan make:middleware CheckAdmin

# Chạy Migration
php artisan migrate

# Chạy Seeder
php artisan db:seed

# Rollback và chạy lại toàn bộ
php artisan migrate:fresh --seed

# Tạo symlink storage
php artisan storage:link
```

---

## Lưu ý bảo mật

- **SQL Injection**: Dùng Eloquent ORM hoặc `DB::select('... ?', [$value])`
- **XSS**: Blade tự escape với `{{ }}`, dùng `{!! !!}` cẩn thận
- **CSRF**: Laravel tự động với `@csrf` trong form
- **Auth**: Middleware `auth` cho route cần đăng nhập, `CheckAdmin` cho `/admin/*`
- **Upload**: Validate extension ảnh (`mimes:jpg,jpeg,png,webp`), giới hạn size (`max:2048`)
- **Password**: Không bao giờ lưu plaintext — luôn dùng `Hash::make()`

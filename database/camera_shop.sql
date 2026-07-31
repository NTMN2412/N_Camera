-- ============================================================
-- N Camera / camera_shop — MySQL schema (phpMyAdmin)
-- 14 bảng — đã rà cột: bỏ thừa, giữ đủ cho chức năng niên luận
-- Charset: utf8mb4 | Engine: InnoDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS camera_shop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE camera_shop;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS wishlists;
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS coupons;
DROP TABLE IF EXISTS addresses;
DROP TABLE IF EXISTS product_specs;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1) categories
-- ------------------------------------------------------------
CREATE TABLE categories (
  category_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id     INT UNSIGNED NULL,
  name          VARCHAR(100) NOT NULL,
  slug          VARCHAR(120) NOT NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_categories_slug (slug),
  CONSTRAINT fk_categories_parent
    FOREIGN KEY (parent_id) REFERENCES categories (category_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2) brands
-- ------------------------------------------------------------
CREATE TABLE brands (
  brand_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  slug          VARCHAR(120) NOT NULL,
  country       VARCHAR(80) NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_brands_slug (slug)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3) users
-- ------------------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password      VARCHAR(255) NOT NULL,
  phone         VARCHAR(20) NULL,
  role          ENUM('customer', 'admin', 'staff') NOT NULL DEFAULT 'customer',
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4) products
--    Đã bỏ: thumbnail_url (dùng product_images.is_primary)
--            sold_qty (tính từ order_items khi cần)
-- ------------------------------------------------------------
CREATE TABLE products (
  product_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id     INT UNSIGNED NOT NULL,
  brand_id        INT UNSIGNED NOT NULL,
  name            VARCHAR(255) NOT NULL,
  slug            VARCHAR(255) NOT NULL,
  sku             VARCHAR(50) NOT NULL,
  short_desc      VARCHAR(500) NULL,
  description     TEXT NULL,
  price           DECIMAL(15,0) NOT NULL,
  original_price  DECIMAL(15,0) NULL,
  stock_qty       INT NOT NULL DEFAULT 0,
  is_featured     TINYINT(1) NOT NULL DEFAULT 0,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_products_slug (slug),
  UNIQUE KEY uq_products_sku (sku),
  KEY idx_products_category (category_id),
  KEY idx_products_brand (brand_id),
  KEY idx_products_price (price),
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories (category_id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_products_brand
    FOREIGN KEY (brand_id) REFERENCES brands (brand_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5) product_images
-- ------------------------------------------------------------
CREATE TABLE product_images (
  image_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id    INT UNSIGNED NOT NULL,
  image_url     VARCHAR(500) NOT NULL,
  is_primary    TINYINT(1) NOT NULL DEFAULT 0,
  sort_order    INT NOT NULL DEFAULT 0,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_product_images_product (product_id),
  CONSTRAINT fk_product_images_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6) product_specs
-- ------------------------------------------------------------
CREATE TABLE product_specs (
  spec_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id    INT UNSIGNED NOT NULL,
  spec_group    VARCHAR(100) NOT NULL,
  spec_name     VARCHAR(100) NOT NULL,
  spec_value    VARCHAR(255) NOT NULL,
  CONSTRAINT fk_product_specs_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7) addresses
--    Gộp địa chỉ thành 1 cột đầy đủ — đủ cho giao hàng niên luận
-- ------------------------------------------------------------
CREATE TABLE addresses (
  address_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id          INT UNSIGNED NOT NULL,
  recipient_name   VARCHAR(100) NOT NULL,
  phone            VARCHAR(20) NOT NULL,
  full_address     VARCHAR(500) NOT NULL,
  is_default       TINYINT(1) NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_addresses_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8) coupons
-- ------------------------------------------------------------
CREATE TABLE coupons (
  coupon_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code          VARCHAR(50) NOT NULL,
  discount_type ENUM('percent', 'fixed') NOT NULL,
  discount_value DECIMAL(15,0) NOT NULL,
  min_order_amount DECIMAL(15,0) NOT NULL DEFAULT 0,
  usage_limit   INT NULL,
  used_count    INT NOT NULL DEFAULT 0,
  starts_at     DATETIME NULL,
  expires_at    DATETIME NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_coupons_code (code)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 9) orders
--    Giữ snapshot người nhận trên đơn (không lấy live từ addresses)
-- ------------------------------------------------------------
CREATE TABLE orders (
  order_id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           INT UNSIGNED NULL,
  order_code        VARCHAR(20) NOT NULL,
  order_status      ENUM(
                      'pending',
                      'confirmed',
                      'processing',
                      'shipping',
                      'delivered',
                      'cancelled',
                      'refunded'
                    ) NOT NULL DEFAULT 'pending',
  recipient_name    VARCHAR(100) NOT NULL,
  recipient_phone   VARCHAR(20) NOT NULL,
  shipping_address  VARCHAR(500) NOT NULL,
  subtotal          DECIMAL(15,0) NOT NULL DEFAULT 0,
  shipping_fee      DECIMAL(15,0) NOT NULL DEFAULT 0,
  discount_amount   DECIMAL(15,0) NOT NULL DEFAULT 0,
  total_amount      DECIMAL(15,0) NOT NULL DEFAULT 0,
  payment_method    ENUM('cod', 'bank_transfer', 'momo', 'vnpay') NOT NULL DEFAULT 'cod',
  payment_status    ENUM('unpaid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
  coupon_code       VARCHAR(50) NULL,
  note              VARCHAR(500) NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_orders_code (order_code),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status (order_status),
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 10) order_items
--     Snapshot tên/SKU/giá; bỏ cột subtotal ( = unit_price * quantity )
-- ------------------------------------------------------------
CREATE TABLE order_items (
  item_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id      INT UNSIGNED NOT NULL,
  product_id    INT UNSIGNED NULL,
  product_name  VARCHAR(255) NOT NULL,
  product_sku   VARCHAR(50) NOT NULL,
  unit_price    DECIMAL(15,0) NOT NULL,
  quantity      INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders (order_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 11) cart_items
-- ------------------------------------------------------------
CREATE TABLE cart_items (
  cart_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NULL,
  session_id    VARCHAR(100) NULL,
  product_id    INT UNSIGNED NOT NULL,
  quantity      INT NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_cart_user_product (user_id, product_id),
  UNIQUE KEY uq_cart_session_product (session_id, product_id),
  CONSTRAINT fk_cart_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_cart_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 12) feedback
-- ------------------------------------------------------------
CREATE TABLE feedback (
  feedback_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id    INT UNSIGNED NOT NULL,
  user_id       INT UNSIGNED NOT NULL,
  order_id      INT UNSIGNED NULL,
  rating        TINYINT UNSIGNED NOT NULL,
  content       TEXT NULL,
  is_approved   TINYINT(1) NOT NULL DEFAULT 0,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_feedback_user_product (user_id, product_id),
  CONSTRAINT chk_feedback_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_feedback_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_feedback_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_feedback_order
    FOREIGN KEY (order_id) REFERENCES orders (order_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 13) wishlists
-- ------------------------------------------------------------
CREATE TABLE wishlists (
  wishlist_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  product_id    INT UNSIGNED NOT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_wishlist_user_product (user_id, product_id),
  CONSTRAINT fk_wishlists_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_wishlists_product
    FOREIGN KEY (product_id) REFERENCES products (product_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 14) activity_logs
-- ------------------------------------------------------------
CREATE TABLE activity_logs (
  log_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NULL,
  action        VARCHAR(100) NOT NULL,
  description   VARCHAR(500) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_logs_user
    FOREIGN KEY (user_id) REFERENCES users (user_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

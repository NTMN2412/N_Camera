-- Seed dữ liệu mẫu N Camera (chạy sau khi đã import schema)
USE camera_shop;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE activity_logs;
TRUNCATE TABLE wishlists;
TRUNCATE TABLE feedback;
TRUNCATE TABLE cart_items;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE coupons;
TRUNCATE TABLE addresses;
TRUNCATE TABLE product_specs;
TRUNCATE TABLE product_images;
TRUNCATE TABLE products;
TRUNCATE TABLE brands;
TRUNCATE TABLE categories;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO brands (brand_id, name, slug, country, is_active) VALUES
(1, 'Canon', 'canon', 'Nhật Bản', 1),
(2, 'Nikon', 'nikon', 'Nhật Bản', 1),
(3, 'Sony', 'sony', 'Nhật Bản', 1),
(4, 'Fujifilm', 'fujifilm', 'Nhật Bản', 1),
(5, 'Olympus', 'olympus', 'Nhật Bản', 1);

INSERT INTO categories (category_id, parent_id, name, slug, is_active) VALUES
(1, NULL, 'Máy ảnh DSLR', 'may-anh-dslr', 1),
(2, NULL, 'Máy ảnh Mirrorless', 'may-anh-mirrorless', 1),
(3, NULL, 'Máy ảnh Compact', 'may-anh-compact', 1),
(4, NULL, 'Ống kính', 'ong-kinh', 1),
(5, NULL, 'Phụ kiện', 'phu-kien', 1);

-- password: Admin@123
INSERT INTO users (user_id, name, email, password, phone, role, is_active) VALUES
(1, 'Administrator', 'admin@camerashop.vn', '$2y$10$z1iAH4ImjKV3QIVFLtzTVeDpcAY9xD/irKO2NCwE8TZAfpXWueTci', '0900000000', 'admin', 1),
(2, 'Nguyen Minh Anh', 'customer@ncamera.vn', '$2y$10$z1iAH4ImjKV3QIVFLtzTVeDpcAY9xD/irKO2NCwE8TZAfpXWueTci', '0912345678', 'customer', 1);

INSERT INTO products (product_id, category_id, brand_id, name, slug, sku, short_desc, description, price, original_price, stock_qty, is_featured, is_active) VALUES
(1, 1, 1, 'Canon EOS 90D', 'canon-eos-90d', 'CAN-90D', 'DSLR APS-C 32.5MP, quay 4K, lấy nét Dual Pixel.', 'Canon EOS 90D mang cảm biến APS-C 32.5 megapixel, hệ thống Dual Pixel CMOS AF và khả năng quay video 4K không crop.', 25900000, 28900000, 15, 1, 1),
(2, 1, 2, 'Nikon D7500', 'nikon-d7500', 'NIK-D7500', 'DSLR 20.9MP, chống rung thân, quay 4K.', 'Nikon D7500 kết hợp cảm biến 20.9MP với hệ thống đo sáng 180K-pixel RGB và quay 4K UHD.', 22500000, 24900000, 10, 1, 1),
(3, 2, 3, 'Sony Alpha A7 III', 'sony-alpha-a7-iii', 'SON-A7III', 'Full-frame mirrorless 24.2MP, pin bền, AF nhanh.', 'Sony Alpha A7 III là chuẩn mực full-frame mirrorless với 24.2MP, 693 điểm AF, ổn định 5 trục.', 52000000, 55900000, 8, 1, 1),
(4, 2, 4, 'Fujifilm X-T5', 'fujifilm-x-t5', 'FUJ-XT5', 'Mirrorless APS-C 40MP, film simulation, thân cổ điển.', 'Fujifilm X-T5 mang cảm biến 40.2MP X-Trans CMOS 5 HR và thiết kế dial cổ điển.', 39900000, 42900000, 12, 1, 1),
(5, 3, 1, 'Canon PowerShot G7X III', 'canon-powershot-g7x-iii', 'CAN-G7XIII', 'Compact 20.1MP, ống kính f/1.8–2.8, livestream.', 'PowerShot G7X Mark III là máy compact cao cấp với cảm biến 1 inch và hỗ trợ livestream.', 16500000, 17900000, 20, 1, 1),
(6, 3, 3, 'Sony ZV-1 II', 'sony-zv-1-ii', 'SON-ZV1II', 'Vlog camera góc rộng, Product Showcase, mic định hướng.', 'Sony ZV-1 II tối ưu cho vlogging với ống góc rộng và micro định hướng.', 13900000, 14900000, 18, 1, 1),
(7, 2, 2, 'Nikon Z50 II', 'nikon-z50-ii', 'NIK-Z50II', 'Mirrorless APS-C Z-mount, AF nhận diện chủ thể.', 'Nikon Z50 II nâng cấp AF nhận diện chủ thể và video trên dòng Z DX.', 19900000, 21900000, 14, 1, 1),
(8, 2, 5, 'Olympus OM-5', 'olympus-om-5', 'OLY-OM5', 'Micro Four Thirds, chống nước, IBIS mạnh.', 'OM System OM-5 nhỏ gọn, chống chịu thời tiết và ổn định hình ảnh vượt trội.', 28500000, 30900000, 6, 1, 1),
(9, 4, 1, 'Canon RF 50mm f/1.2L', 'canon-rf-50mm-f12l', 'CAN-RF50L', 'Ống kính portrait RF, khẩu f/1.2, độ phân giải cao.', 'Canon RF 50mm f/1.2L USM mang nền bokeh mượt và độ sắc nét đỉnh cao.', 45900000, 48900000, 7, 0, 1),
(10, 4, 3, 'Sony FE 24-70mm f/2.8 GM II', 'sony-fe-24-70-gm2', 'SON-2470GM2', 'Zoom chuẩn chuyên nghiệp, nhẹ hơn thế hệ trước.', 'Sony FE 24-70mm f/2.8 GM II là ống zoom workhorse cho ảnh và video full-frame.', 52900000, 55900000, 5, 0, 1),
(11, 4, 2, 'Nikon NIKKOR Z 35mm f/1.8 S', 'nikon-z-35mm-f18s', 'NIK-Z35S', 'Prime góc rộng tự nhiên, lấy nét êm cho video.', 'NIKKOR Z 35mm f/1.8 S lý tưởng street và documentary trên hệ Z-mount.', 18900000, 20900000, 11, 0, 1);

INSERT INTO product_images (product_id, image_url, is_primary, sort_order) VALUES
(1, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&q=80', 1, 1),
(2, 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=800&q=80', 1, 1),
(3, 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=800&q=80', 1, 1),
(4, 'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?w=800&q=80', 1, 1),
(5, 'https://images.unsplash.com/photo-1581591524425-c7e09788680f?w=800&q=80', 1, 1),
(6, 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?w=800&q=80', 1, 1),
(7, 'https://images.unsplash.com/photo-1616423640778-28d1b53229bd?w=800&q=80', 1, 1),
(8, 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=800&q=80', 1, 1),
(9, 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?w=800&q=80', 1, 1),
(10, 'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?w=800&q=80', 1, 1),
(11, 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=800&q=80', 1, 1);

INSERT INTO product_specs (product_id, spec_group, spec_name, spec_value) VALUES
(1, 'Cảm biến', 'Độ phân giải', '32.5 MP'),
(1, 'Cảm biến', 'Loại', 'APS-C CMOS'),
(1, 'Video', 'Độ phân giải', '4K UHD'),
(1, 'Lấy nét', 'Hệ thống', 'Dual Pixel CMOS AF'),
(3, 'Cảm biến', 'Độ phân giải', '24.2 MP'),
(3, 'Cảm biến', 'Loại', 'Full-frame CMOS'),
(3, 'AF', 'Điểm lấy nét', '693 điểm'),
(3, 'Ổn định', 'IBIS', '5 trục'),
(4, 'Cảm biến', 'Độ phân giải', '40.2 MP'),
(4, 'Video', 'Độ phân giải', '6.2K'),
(9, 'Ống kính', 'Tiêu cự', '50mm'),
(9, 'Ống kính', 'Khẩu độ', 'f/1.2'),
(10, 'Ống kính', 'Tiêu cự', '24–70mm'),
(10, 'Ống kính', 'Khẩu độ', 'f/2.8'),
(11, 'Ống kính', 'Tiêu cự', '35mm'),
(11, 'Ống kính', 'Khẩu độ', 'f/1.8');

INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, usage_limit, used_count, is_active) VALUES
('NCAMERA10', 'percent', 10, 5000000, 100, 0, 1),
('GIAM500K', 'fixed', 500000, 10000000, 50, 0, 1);

INSERT INTO addresses (user_id, recipient_name, phone, full_address, is_default) VALUES
(2, 'Nguyen Minh Anh', '0912345678', '12 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh', 1);

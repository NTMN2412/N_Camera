<?php
/**
 * Dữ liệu mẫu cứng — theo N.md (seeder)
 */

$brands = [
    1 => ['id' => 1, 'name' => 'Canon', 'slug' => 'canon', 'country' => 'Nhật Bản'],
    2 => ['id' => 2, 'name' => 'Nikon', 'slug' => 'nikon', 'country' => 'Nhật Bản'],
    3 => ['id' => 3, 'name' => 'Sony', 'slug' => 'sony', 'country' => 'Nhật Bản'],
    4 => ['id' => 4, 'name' => 'Fujifilm', 'slug' => 'fujifilm', 'country' => 'Nhật Bản'],
    5 => ['id' => 5, 'name' => 'Olympus', 'slug' => 'olympus', 'country' => 'Nhật Bản'],
];

$categories = [
    1 => ['id' => 1, 'name' => 'Máy ảnh DSLR', 'slug' => 'may-anh-dslr'],
    2 => ['id' => 2, 'name' => 'Máy ảnh Mirrorless', 'slug' => 'may-anh-mirrorless'],
    3 => ['id' => 3, 'name' => 'Máy ảnh Compact', 'slug' => 'may-anh-compact'],
    4 => ['id' => 4, 'name' => 'Ống kính', 'slug' => 'ong-kinh'],
    5 => ['id' => 5, 'name' => 'Phụ kiện', 'slug' => 'phu-kien'],
];

$products = [
    [
        'id' => 1,
        'name' => 'Canon EOS 90D',
        'slug' => 'canon-eos-90d',
        'sku' => 'CAN-90D',
        'brand_id' => 1,
        'category_id' => 1,
        'price' => 25900000,
        'original_price' => 28900000,
        'stock_qty' => 15,
        'sold_qty' => 42,
        'is_featured' => true,
        'badge' => 'HOT',
        'rating' => 5,
        'short_desc' => 'DSLR APS-C 32.5MP, quay 4K, lấy nét Dual Pixel.',
        'description' => 'Canon EOS 90D mang cảm biến APS-C 32.5 megapixel, hệ thống Dual Pixel CMOS AF và khả năng quay video 4K không crop — lựa chọn mạnh cho nhiếp ảnh và sáng tạo nội dung.',
        'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '32.5 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'APS-C CMOS'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '4K UHD'],
            ['group' => 'Lấy nét', 'name' => 'Hệ thống', 'value' => 'Dual Pixel CMOS AF'],
        ],
    ],
    [
        'id' => 2,
        'name' => 'Nikon D7500',
        'slug' => 'nikon-d7500',
        'sku' => 'NIK-D7500',
        'brand_id' => 2,
        'category_id' => 1,
        'price' => 22500000,
        'original_price' => 24900000,
        'stock_qty' => 10,
        'sold_qty' => 28,
        'is_featured' => true,
        'badge' => 'NEW',
        'rating' => 5,
        'short_desc' => 'DSLR 20.9MP, chống rung thân, quay 4K.',
        'description' => 'Nikon D7500 kết hợp cảm biến 20.9MP với hệ thống đo sáng 180K-pixel RGB và quay 4K UHD, phù hợp người dùng nâng cao muốn linh hoạt ống kính F-mount.',
        'image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '20.9 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'APS-C CMOS'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '4K UHD'],
            ['group' => 'ISO', 'name' => 'Phạm vi', 'value' => '100–51200'],
        ],
    ],
    [
        'id' => 3,
        'name' => 'Sony Alpha A7 III',
        'slug' => 'sony-alpha-a7-iii',
        'sku' => 'SON-A7III',
        'brand_id' => 3,
        'category_id' => 2,
        'price' => 52000000,
        'original_price' => 55900000,
        'stock_qty' => 8,
        'sold_qty' => 65,
        'is_featured' => true,
        'badge' => 'HOT',
        'rating' => 5,
        'short_desc' => 'Full-frame mirrorless 24.2MP, pin bền, AF nhanh.',
        'description' => 'Sony Alpha A7 III là chuẩn mực full-frame mirrorless với 24.2MP, 693 điểm AF, ổn định 5 trục và thời lượng pin xuất sắc cho cả ảnh lẫn video.',
        'image' => 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '24.2 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'Full-frame CMOS'],
            ['group' => 'AF', 'name' => 'Điểm lấy nét', 'value' => '693 điểm'],
            ['group' => 'Ổn định', 'name' => 'IBIS', 'value' => '5 trục'],
        ],
    ],
    [
        'id' => 4,
        'name' => 'Fujifilm X-T5',
        'slug' => 'fujifilm-x-t5',
        'sku' => 'FUJ-XT5',
        'brand_id' => 4,
        'category_id' => 2,
        'price' => 39900000,
        'original_price' => 42900000,
        'stock_qty' => 12,
        'sold_qty' => 31,
        'is_featured' => true,
        'badge' => 'NEW',
        'rating' => 5,
        'short_desc' => 'Mirrorless APS-C 40MP, film simulation, thân cổ điển.',
        'description' => 'Fujifilm X-T5 mang cảm biến 40.2MP X-Trans CMOS 5 HR, thiết kế dial cổ điển và hệ màu Film Simulation đặc trưng — dành cho nhiếp ảnh gia yêu thẩm mỹ.',
        'image' => 'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '40.2 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'X-Trans CMOS 5 HR'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '6.2K'],
            ['group' => 'Ổn định', 'name' => 'IBIS', 'value' => '7 stops'],
        ],
    ],
    [
        'id' => 5,
        'name' => 'Canon PowerShot G7X III',
        'slug' => 'canon-powershot-g7x-iii',
        'sku' => 'CAN-G7XIII',
        'brand_id' => 1,
        'category_id' => 3,
        'price' => 16500000,
        'original_price' => 17900000,
        'stock_qty' => 20,
        'sold_qty' => 88,
        'is_featured' => true,
        'badge' => '',
        'rating' => 4,
        'short_desc' => 'Compact 20.1MP, ống kính f/1.8–2.8, livestream.',
        'description' => 'PowerShot G7X Mark III là máy compact cao cấp với cảm biến 1 inch, ống zoom sáng và hỗ trợ livestream — phổ biến với creator.',
        'image' => 'https://images.unsplash.com/photo-1581591524425-c7e09788680f?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '20.1 MP'],
            ['group' => 'Ống kính', 'name' => 'Khẩu độ', 'value' => 'f/1.8–2.8'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '4K'],
            ['group' => 'Kết nối', 'name' => 'Webcam', 'value' => 'Hỗ trợ'],
        ],
    ],
    [
        'id' => 6,
        'name' => 'Sony ZV-1 II',
        'slug' => 'sony-zv-1-ii',
        'sku' => 'SON-ZV1II',
        'brand_id' => 3,
        'category_id' => 3,
        'price' => 13900000,
        'original_price' => 14900000,
        'stock_qty' => 18,
        'sold_qty' => 54,
        'is_featured' => true,
        'badge' => 'HOT',
        'rating' => 5,
        'short_desc' => 'Vlog camera góc rộng, Product Showcase, mic định hướng.',
        'description' => 'Sony ZV-1 II tối ưu cho vlogging với ống góc rộng hơn, lấy nét Product Showcase và micro định hướng — gọn nhẹ mang theo hàng ngày.',
        'image' => 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '20.1 MP'],
            ['group' => 'Ống kính', 'name' => 'Tiêu cự', 'value' => '18–50mm equiv.'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '4K'],
            ['group' => 'Audio', 'name' => 'Micro', 'value' => 'Định hướng 3 capsule'],
        ],
    ],
    [
        'id' => 7,
        'name' => 'Nikon Z50 II',
        'slug' => 'nikon-z50-ii',
        'sku' => 'NIK-Z50II',
        'brand_id' => 2,
        'category_id' => 2,
        'price' => 19900000,
        'original_price' => 21900000,
        'stock_qty' => 14,
        'sold_qty' => 22,
        'is_featured' => true,
        'badge' => 'NEW',
        'rating' => 5,
        'short_desc' => 'Mirrorless APS-C Z-mount, AF nhận diện chủ thể.',
        'description' => 'Nikon Z50 II nâng cấp AF nhận diện chủ thể và video, giữ thân gọn của dòng Z DX — lý tưởng bước vào hệ mirrorless Nikon.',
        'image' => 'https://images.unsplash.com/photo-1616423640778-28d1b53229bd?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '20.9 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'APS-C CMOS'],
            ['group' => 'AF', 'name' => 'Nhận diện', 'value' => 'Người / động vật / xe'],
            ['group' => 'Video', 'name' => 'Độ phân giải', 'value' => '4K UHD'],
        ],
    ],
    [
        'id' => 8,
        'name' => 'Olympus OM-5',
        'slug' => 'olympus-om-5',
        'sku' => 'OLY-OM5',
        'brand_id' => 5,
        'category_id' => 2,
        'price' => 28500000,
        'original_price' => 30900000,
        'stock_qty' => 6,
        'sold_qty' => 19,
        'is_featured' => true,
        'badge' => '',
        'rating' => 5,
        'short_desc' => 'Micro Four Thirds, chống nước, IBIS mạnh.',
        'description' => 'OM System OM-5 (dòng Olympus) nhỏ gọn, chống chịu thời tiết và ổn định hình ảnh vượt trội — đồng hành outdoor và travel.',
        'image' => 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=800&q=80',
        'specs' => [
            ['group' => 'Cảm biến', 'name' => 'Độ phân giải', 'value' => '20.4 MP'],
            ['group' => 'Cảm biến', 'name' => 'Loại', 'value' => 'Micro Four Thirds'],
            ['group' => 'Ổn định', 'name' => 'IBIS', 'value' => '6.5 stops'],
            ['group' => 'Thân máy', 'name' => 'Chống chịu', 'value' => 'IP53'],
        ],
    ],
    [
        'id' => 9,
        'name' => 'Canon RF 50mm f/1.2L',
        'slug' => 'canon-rf-50mm-f12l',
        'sku' => 'CAN-RF50L',
        'brand_id' => 1,
        'category_id' => 4,
        'price' => 45900000,
        'original_price' => 48900000,
        'stock_qty' => 7,
        'sold_qty' => 15,
        'is_featured' => false,
        'badge' => 'HOT',
        'rating' => 5,
        'short_desc' => 'Ống kính portrait RF, khẩu f/1.2, độ phân giải cao.',
        'description' => 'Canon RF 50mm f/1.2L USM mang nền bokeh mượt và độ sắc nét đỉnh cao cho chân dung và sáng tạo.',
        'image' => 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?w=800&q=80',
        'specs' => [
            ['group' => 'Ống kính', 'name' => 'Tiêu cự', 'value' => '50mm'],
            ['group' => 'Ống kính', 'name' => 'Khẩu độ', 'value' => 'f/1.2'],
            ['group' => 'Mount', 'name' => 'Ngàm', 'value' => 'Canon RF'],
        ],
    ],
    [
        'id' => 10,
        'name' => 'Sony FE 24-70mm f/2.8 GM II',
        'slug' => 'sony-fe-24-70-gm2',
        'sku' => 'SON-2470GM2',
        'brand_id' => 3,
        'category_id' => 4,
        'price' => 52900000,
        'original_price' => 55900000,
        'stock_qty' => 5,
        'sold_qty' => 21,
        'is_featured' => false,
        'badge' => 'NEW',
        'rating' => 5,
        'short_desc' => 'Zoom chuẩn chuyên nghiệp, nhẹ hơn thế hệ trước.',
        'description' => 'Sony FE 24-70mm f/2.8 GM II là ống zoom workhorse cho ảnh và video full-frame.',
        'image' => 'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?w=800&q=80',
        'specs' => [
            ['group' => 'Ống kính', 'name' => 'Tiêu cự', 'value' => '24–70mm'],
            ['group' => 'Ống kính', 'name' => 'Khẩu độ', 'value' => 'f/2.8'],
            ['group' => 'Mount', 'name' => 'Ngàm', 'value' => 'Sony E'],
        ],
    ],
    [
        'id' => 11,
        'name' => 'Nikon NIKKOR Z 35mm f/1.8 S',
        'slug' => 'nikon-z-35mm-f18s',
        'sku' => 'NIK-Z35S',
        'brand_id' => 2,
        'category_id' => 4,
        'price' => 18900000,
        'original_price' => 20900000,
        'stock_qty' => 11,
        'sold_qty' => 33,
        'is_featured' => false,
        'badge' => '',
        'rating' => 5,
        'short_desc' => 'Prime góc rộng tự nhiên, lấy nét êm cho video.',
        'description' => 'NIKKOR Z 35mm f/1.8 S lý tưởng street và documentary trên hệ Z-mount.',
        'image' => 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=800&q=80',
        'specs' => [
            ['group' => 'Ống kính', 'name' => 'Tiêu cự', 'value' => '35mm'],
            ['group' => 'Ống kính', 'name' => 'Khẩu độ', 'value' => 'f/1.8'],
            ['group' => 'Mount', 'name' => 'Ngàm', 'value' => 'Nikon Z'],
        ],
    ],
];

$journal_posts = [
    [
        'tag' => 'Travel & Lifestyle',
        'title' => 'Bắt trọn khoảnh khắc: Nghệ thuật nhiếp ảnh đường phố tại Paris',
        'excerpt' => 'Từ ánh sáng hoàng hôn đến nhịp sống vỉa hè — cách kể chuyện bằng ống kính góc rộng.',
        'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=900&q=80',
    ],
    [
        'tag' => 'Gear Guide',
        'title' => 'Tại sao Mirrorless vẫn là lựa chọn hàng đầu của chuyên gia?',
        'excerpt' => 'AF thông minh, thân máy gọn và hệ ống kính mở rộng đang định hình cách làm việc của nhiếp ảnh gia.',
        'image' => 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=900&q=80',
    ],
];

$feedbacks = [
    ['user' => 'Minh Anh', 'rating' => 5, 'content' => 'Máy lấy nét nhanh, màu Canon quen thuộc. Giao hàng đúng hẹn.', 'date' => '12/06/2026'],
    ['user' => 'Hoàng Nam', 'rating' => 4, 'content' => 'Chất lượng tốt, đóng gói cẩn thận. Giá hơi cao nhưng đáng.', 'date' => '28/05/2026'],
    ['user' => 'Lan Phương', 'rating' => 5, 'content' => 'Tư vấn nhiệt tình, máy chính hãng. Sẽ mua ống kính thêm.', 'date' => '03/05/2026'],
];

$sample_orders = [
    ['code' => 'CS20260701_0001', 'date' => '01/07/2026', 'total' => 25900000, 'status' => 'delivered', 'items' => 'Canon EOS 90D × 1'],
    ['code' => 'CS20260715_0002', 'date' => '15/07/2026', 'total' => 52000000, 'status' => 'shipping', 'items' => 'Sony Alpha A7 III × 1'],
    ['code' => 'CS20260722_0003', 'date' => '22/07/2026', 'total' => 13900000, 'status' => 'processing', 'items' => 'Sony ZV-1 II × 1'],
    ['code' => 'CS20260728_0004', 'date' => '28/07/2026', 'total' => 39900000, 'status' => 'pending', 'items' => 'Fujifilm X-T5 × 1'],
];

$cart_items = [
    ['product_id' => 1, 'quantity' => 1],
    ['product_id' => 6, 'quantity' => 2],
];

function format_price(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' VND';
}

function find_product(array $products, int $id): ?array
{
    foreach ($products as $p) {
        if ((int) $p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

function order_status_label(string $status): string
{
    $map = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
        'refunded' => 'Hoàn tiền',
    ];
    return $map[$status] ?? $status;
}

function order_status_class(string $status): string
{
    $map = [
        'pending' => 'status-pending',
        'confirmed' => 'status-confirmed',
        'processing' => 'status-processing',
        'shipping' => 'status-shipping',
        'delivered' => 'status-delivered',
        'cancelled' => 'status-cancelled',
        'refunded' => 'status-refunded',
    ];
    return $map[$status] ?? '';
}

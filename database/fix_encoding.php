<?php
/**
 * Sửa dữ liệu tiếng Việt bị lỗi encoding trong camera_shop
 */
require __DIR__ . '/../includes/db.php';

$pdo = db();
$pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');

$categories = [
    1 => 'Máy ảnh DSLR',
    2 => 'Máy ảnh Mirrorless',
    3 => 'Máy ảnh Compact',
    4 => 'Ống kính',
    5 => 'Phụ kiện',
];
$st = $pdo->prepare('UPDATE categories SET name = ? WHERE category_id = ?');
foreach ($categories as $id => $name) {
    $st->execute([$name, $id]);
}

$brands = [
    1 => ['Canon', 'Nhật Bản'],
    2 => ['Nikon', 'Nhật Bản'],
    3 => ['Sony', 'Nhật Bản'],
    4 => ['Fujifilm', 'Nhật Bản'],
    5 => ['Olympus', 'Nhật Bản'],
];
$bst = $pdo->prepare('UPDATE brands SET name = ?, country = ? WHERE brand_id = ?');
foreach ($brands as $id => $b) {
    $bst->execute([$b[0], $b[1], $id]);
}

// Sửa mô tả sản phẩm (có dấu tiếng Việt)
$products = [
    1 => [
        'short' => 'DSLR APS-C 32.5MP, quay 4K, lấy nét Dual Pixel.',
        'desc' => 'Canon EOS 90D mang cảm biến APS-C 32.5 megapixel, hệ thống Dual Pixel CMOS AF và khả năng quay video 4K không crop.',
    ],
    2 => [
        'short' => 'DSLR 20.9MP, chống rung thân, quay 4K.',
        'desc' => 'Nikon D7500 kết hợp cảm biến 20.9MP với hệ thống đo sáng 180K-pixel RGB và quay 4K UHD.',
    ],
    3 => [
        'short' => 'Full-frame mirrorless 24.2MP, pin bền, AF nhanh.',
        'desc' => 'Sony Alpha A7 III là chuẩn mực full-frame mirrorless với 24.2MP, 693 điểm AF, ổn định 5 trục.',
    ],
    4 => [
        'short' => 'Mirrorless APS-C 40MP, film simulation, thân cổ điển.',
        'desc' => 'Fujifilm X-T5 mang cảm biến 40.2MP X-Trans CMOS 5 HR và thiết kế dial cổ điển.',
    ],
    5 => [
        'short' => 'Compact 20.1MP, ống kính f/1.8–2.8, livestream.',
        'desc' => 'PowerShot G7X Mark III là máy compact cao cấp với cảm biến 1 inch và hỗ trợ livestream.',
    ],
    6 => [
        'short' => 'Vlog camera góc rộng, Product Showcase, mic định hướng.',
        'desc' => 'Sony ZV-1 II tối ưu cho vlogging với ống góc rộng và micro định hướng.',
    ],
    7 => [
        'short' => 'Mirrorless APS-C Z-mount, AF nhận diện chủ thể.',
        'desc' => 'Nikon Z50 II nâng cấp AF nhận diện chủ thể và video trên dòng Z DX.',
    ],
    8 => [
        'short' => 'Micro Four Thirds, chống nước, IBIS mạnh.',
        'desc' => 'OM System OM-5 nhỏ gọn, chống chịu thời tiết và ổn định hình ảnh vượt trội.',
    ],
    9 => [
        'short' => 'Ống kính portrait RF, khẩu f/1.2, độ phân giải cao.',
        'desc' => 'Canon RF 50mm f/1.2L USM mang nền bokeh mượt và độ sắc nét đỉnh cao.',
    ],
    10 => [
        'short' => 'Zoom chuẩn chuyên nghiệp, nhẹ hơn thế hệ trước.',
        'desc' => 'Sony FE 24-70mm f/2.8 GM II là ống zoom workhorse cho ảnh và video full-frame.',
    ],
    11 => [
        'short' => 'Prime góc rộng tự nhiên, lấy nét êm cho video.',
        'desc' => 'NIKKOR Z 35mm f/1.8 S lý tưởng street và documentary trên hệ Z-mount.',
    ],
];
$pst = $pdo->prepare('UPDATE products SET short_desc = ?, description = ? WHERE product_id = ?');
foreach ($products as $id => $p) {
    $pst->execute([$p['short'], $p['desc'], $id]);
}

$specs = [
    [1, 'Cảm biến', 'Độ phân giải', '32.5 MP'],
    [1, 'Cảm biến', 'Loại', 'APS-C CMOS'],
    [1, 'Video', 'Độ phân giải', '4K UHD'],
    [1, 'Lấy nét', 'Hệ thống', 'Dual Pixel CMOS AF'],
    [3, 'Cảm biến', 'Độ phân giải', '24.2 MP'],
    [3, 'Cảm biến', 'Loại', 'Full-frame CMOS'],
    [3, 'AF', 'Điểm lấy nét', '693 điểm'],
    [3, 'Ổn định', 'IBIS', '5 trục'],
    [4, 'Cảm biến', 'Độ phân giải', '40.2 MP'],
    [4, 'Video', 'Độ phân giải', '6.2K'],
    [9, 'Ống kính', 'Tiêu cự', '50mm'],
    [9, 'Ống kính', 'Khẩu độ', 'f/1.2'],
    [10, 'Ống kính', 'Tiêu cự', '24–70mm'],
    [10, 'Ống kính', 'Khẩu độ', 'f/2.8'],
    [11, 'Ống kính', 'Tiêu cự', '35mm'],
    [11, 'Ống kính', 'Khẩu độ', 'f/1.8'],
];
$pdo->exec('DELETE FROM product_specs');
$sst = $pdo->prepare('INSERT INTO product_specs (product_id, spec_group, spec_name, spec_value) VALUES (?, ?, ?, ?)');
foreach ($specs as $row) {
    $sst->execute($row);
}

$pdo->prepare('UPDATE users SET name = ? WHERE user_id = 2')->execute(['Nguyễn Minh Anh']);
$pdo->prepare('UPDATE addresses SET recipient_name = ?, full_address = ? WHERE user_id = 2')
    ->execute(['Nguyễn Minh Anh', '12 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh']);

header('Content-Type: text/plain; charset=utf-8');
echo "Đã sửa encoding UTF-8.\n\nDanh mục:\n";
foreach ($pdo->query('SELECT category_id, name FROM categories ORDER BY category_id') as $r) {
    echo $r['category_id'] . ' - ' . $r['name'] . "\n";
}

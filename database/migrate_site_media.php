<?php
/**
 * Tạo bảng site_media + dữ liệu mặc định (chạy 1 lần)
 */
require __DIR__ . '/../includes/db.php';

$pdo = db();
$pdo->exec("SET NAMES utf8mb4");

$pdo->exec("
CREATE TABLE IF NOT EXISTS site_media (
  media_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slot_key VARCHAR(50) NOT NULL,
  label VARCHAR(150) NOT NULL,
  title VARCHAR(255) NULL,
  subtitle VARCHAR(500) NULL,
  image_url VARCHAR(500) NULL,
  link_url VARCHAR(500) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_site_media_slot (slot_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$defaults = [
    [
        'home_hero',
        'Trang chủ — Hero',
        'The Art of Seeing.',
        'Khám phá thế giới qua lăng kính huyền thoại. Mỗi bức ảnh là một tuyệt tác mang tính nghệ thuật và trường tồn.',
        'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=1920&q=80',
        '/N_Camera/products.php',
        1,
    ],
    [
        'journal_1',
        'Trang chủ — Journal 1',
        'Bắt trọn khoảnh khắc: Nghệ thuật nhiếp ảnh đường phố tại Paris',
        'Từ ánh sáng hoàng hôn đến nhịp sống vỉa hè — cách kể chuyện bằng ống kính góc rộng.',
        'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=900&q=80',
        '/N_Camera/products.php',
        2,
    ],
    [
        'journal_2',
        'Trang chủ — Journal 2',
        'Tại sao Mirrorless vẫn là lựa chọn hàng đầu của chuyên gia?',
        'AF thông minh, thân máy gọn và hệ ống kính mở rộng đang định hình cách làm việc của nhiếp ảnh gia.',
        'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=900&q=80',
        '/N_Camera/products.php',
        3,
    ],
    [
        'auth_login',
        'Đăng nhập — Ảnh trang trí',
        'Sign In',
        'Access your curated collection.',
        'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=900&q=80',
        null,
        4,
    ],
    [
        'auth_register',
        'Đăng ký — Ảnh trang trí',
        'Create Account',
        'Join the N Camera community.',
        'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80',
        null,
        5,
    ],
];

$check = $pdo->prepare('SELECT media_id FROM site_media WHERE slot_key = ?');
$ins = $pdo->prepare(
    'INSERT INTO site_media (slot_key, label, title, subtitle, image_url, link_url, sort_order)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);

foreach ($defaults as $row) {
    $check->execute([$row[0]]);
    if (!$check->fetch()) {
        $ins->execute($row);
    }
}

header('Content-Type: text/plain; charset=utf-8');
echo "OK — bảng site_media sẵn sàng.\n";
foreach ($pdo->query('SELECT slot_key, label FROM site_media ORDER BY sort_order') as $r) {
    echo '- ' . $r['slot_key'] . ' : ' . $r['label'] . "\n";
}

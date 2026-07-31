<?php

function get_brands(bool $activeOnly = true): array
{
    $sql = 'SELECT * FROM brands';
    if ($activeOnly) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY name ASC';
    return db()->query($sql)->fetchAll();
}

function get_categories(bool $activeOnly = true): array
{
    $sql = 'SELECT * FROM categories';
    if ($activeOnly) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY name ASC';
    return db()->query($sql)->fetchAll();
}

function product_image_subquery(): string
{
    return '(SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id ORDER BY pi.is_primary DESC, pi.sort_order ASC LIMIT 1)';
}

function get_products(array $filters = []): array
{
    $where = ['p.is_active = 1'];
    $params = [];

    if (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['category_id'];
    }
    if (!empty($filters['brand_id'])) {
        $where[] = 'p.brand_id = ?';
        $params[] = (int) $filters['brand_id'];
    }
    if (!empty($filters['q'])) {
        $where[] = '(p.name LIKE ? OR p.short_desc LIKE ? OR b.name LIKE ?)';
        $q = '%' . $filters['q'] . '%';
        $params[] = $q;
        $params[] = $q;
        $params[] = $q;
    }
    if (!empty($filters['featured'])) {
        $where[] = 'p.is_featured = 1';
    }
    if (!empty($filters['camera_only'])) {
        $where[] = 'p.category_id IN (1, 2, 3)';
    }
    if (!empty($filters['lens_only'])) {
        $where[] = 'p.category_id = 4';
    }

    $sql = 'SELECT p.*, b.name AS brand_name, c.name AS category_name, '
        . product_image_subquery() . ' AS image_url
        FROM products p
        JOIN brands b ON b.brand_id = p.brand_id
        JOIN categories c ON c.category_id = p.category_id
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY p.created_at DESC';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_product(int $id): ?array
{
    $sql = 'SELECT p.*, b.name AS brand_name, c.name AS category_name
            FROM products p
            JOIN brands b ON b.brand_id = p.brand_id
            JOIN categories c ON c.category_id = p.category_id
            WHERE p.product_id = ? LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    return $product ?: null;
}

function get_product_images(int $productId): array
{
    $stmt = db()->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, image_id ASC');
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function get_product_specs(int $productId): array
{
    $stmt = db()->prepare('SELECT * FROM product_specs WHERE product_id = ? ORDER BY spec_id ASC');
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function get_product_feedback(int $productId): array
{
    $stmt = db()->prepare(
        'SELECT f.*, u.name AS user_name
         FROM feedback f
         JOIN users u ON u.user_id = f.user_id
         WHERE f.product_id = ? AND f.is_approved = 1
         ORDER BY f.created_at DESC'
    );
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function get_journal_posts(): array
{
    // UI content — chưa có bảng blog trong CSDL
    return [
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
}

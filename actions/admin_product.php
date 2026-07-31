<?php
require_once __DIR__ . '/../includes/bootstrap.php';
auth_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/products.php');
}

$action = $_POST['action'] ?? '';
$admin = auth_user();

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    return trim($text, '-') ?: ('sp-' . time());
}

function save_primary_image(PDO $pdo, int $productId, string $imageUrl): void
{
    $img = $pdo->prepare('SELECT image_id, image_url FROM product_images WHERE product_id = ? AND is_primary = 1 LIMIT 1');
    $img->execute([$productId]);
    $primary = $img->fetch();
    if ($primary) {
        // Xóa file local cũ nếu có (không xóa URL ngoài)
        $old = (string) $primary['image_url'];
        if ($old !== '' && !preg_match('#^https?://#i', $old)) {
            $oldPath = dirname(__DIR__) . '/' . ltrim($old, '/');
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }
        $pdo->prepare('UPDATE product_images SET image_url = ? WHERE image_id = ?')->execute([$imageUrl, $primary['image_id']]);
    } else {
        $pdo->prepare('INSERT INTO product_images (product_id, image_url, is_primary, sort_order) VALUES (?, ?, 1, 1)')
            ->execute([$productId, $imageUrl]);
    }
}

try {
    $pdo = db();

    if ($action === 'toggle') {
        $id = (int) ($_POST['product_id'] ?? 0);
        $pdo->prepare('UPDATE products SET is_active = IF(is_active = 1, 0, 1) WHERE product_id = ?')->execute([$id]);
        flash_set('success', 'Đã cập nhật trạng thái sản phẩm.');
        redirect('admin/products.php');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['product_id'] ?? 0);
        $imgs = $pdo->prepare('SELECT image_url FROM product_images WHERE product_id = ?');
        $imgs->execute([$id]);
        foreach ($imgs->fetchAll() as $row) {
            $old = (string) $row['image_url'];
            if ($old !== '' && !preg_match('#^https?://#i', $old)) {
                $oldPath = dirname(__DIR__) . '/' . ltrim($old, '/');
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }
        $pdo->prepare('DELETE FROM products WHERE product_id = ?')->execute([$id]);
        $pdo->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
            ->execute([(int) $admin['user_id'], 'product.delete', 'Xóa product_id=' . $id]);
        flash_set('success', 'Đã xóa sản phẩm.');
        redirect('admin/products.php');
    }

    if ($action === 'save') {
        $id = (int) ($_POST['product_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $sku = trim((string) ($_POST['sku'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $brandId = (int) ($_POST['brand_id'] ?? 0);
        $price = (int) ($_POST['price'] ?? 0);
        $original = (int) ($_POST['original_price'] ?? 0);
        $stock = (int) ($_POST['stock_qty'] ?? 0);
        $short = trim((string) ($_POST['short_desc'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $imageUrlManual = trim((string) ($_POST['image_url'] ?? ''));
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $active = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $sku === '' || $categoryId < 1 || $brandId < 1 || $price < 1) {
            throw new RuntimeException('Vui lòng nhập đủ tên, SKU, danh mục, thương hiệu và giá.');
        }

        $uploadedPath = upload_product_image($_FILES['image_file'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        $finalImage = $uploadedPath ?: ($imageUrlManual !== '' ? $imageUrlManual : null);

        $slug = slugify($name);
        if ($id > 0) {
            $pdo->prepare(
                'UPDATE products SET category_id=?, brand_id=?, name=?, slug=?, sku=?, short_desc=?, description=?, price=?, original_price=?, stock_qty=?, is_featured=?, is_active=?
                 WHERE product_id=?'
            )->execute([$categoryId, $brandId, $name, $slug . '-' . $id, $sku, $short, $desc, $price, $original ?: null, $stock, $featured, $active, $id]);
            $productId = $id;
            $pdo->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
                ->execute([(int) $admin['user_id'], 'product.update', 'Cập nhật ' . $name]);
        } else {
            $pdo->prepare(
                'INSERT INTO products (category_id, brand_id, name, slug, sku, short_desc, description, price, original_price, stock_qty, is_featured, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$categoryId, $brandId, $name, $slug, $sku, $short, $desc, $price, $original ?: null, $stock, $featured, $active]);
            $productId = (int) $pdo->lastInsertId();
            $pdo->prepare('UPDATE products SET slug = ? WHERE product_id = ?')->execute([$slug . '-' . $productId, $productId]);
            $pdo->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
                ->execute([(int) $admin['user_id'], 'product.create', 'Thêm ' . $name]);
        }

        if ($finalImage !== null) {
            save_primary_image($pdo, $productId, $finalImage);
        }

        flash_set('success', 'Đã lưu sản phẩm.');
        redirect('admin/products.php');
    }
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
    redirect('admin/products.php');
}

redirect('admin/products.php');

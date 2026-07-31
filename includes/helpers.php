<?php

function format_price(int|float|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' VND';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    $base = '/N_Camera';
    if (str_starts_with($path, 'http')) {
        header('Location: ' . $path);
        exit;
    }
    header('Location: ' . $base . '/' . ltrim($path, '/'));
    exit;
}

function flash_set(string $key, string $message): void
{
    $_SESSION['_flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }
    $msg = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $msg;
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

function generate_order_code(PDO $pdo): string
{
    $prefix = 'CS' . date('Ymd') . '_';
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE order_code LIKE ?');
    $stmt->execute([$prefix . '%']);
    $n = (int) $stmt->fetchColumn() + 1;
    return $prefix . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
}

function stars_html(int $rating): string
{
    $rating = max(0, min(5, $rating));
    return str_repeat('★', $rating) . '<span>' . str_repeat('★', 5 - $rating) . '</span>';
}

/**
 * Trả về URL hiển thị ảnh sản phẩm (hỗ trợ URL ngoài + file upload local).
 */
function product_image_src(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return 'https://via.placeholder.com/600?text=N+Camera';
    }
    if (preg_match('#^https?://#i', $url) || str_starts_with($url, '//')) {
        return $url;
    }
    $base = '/N_Camera';
    return $base . '/' . ltrim($url, '/');
}

/**
 * Upload ảnh sản phẩm từ $_FILES. Trả về đường dẫn relative lưu DB hoặc null nếu không upload.
 */
function upload_product_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload ảnh thất bại (mã lỗi ' . (int) $file['error'] . ').');
    }

    $maxBytes = 2 * 1024 * 1024; // 2MB
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('Ảnh tối đa 2MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG, WEBP hoặc GIF.');
    }

    $dir = dirname(__DIR__) . '/assets/uploads/products';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Không tạo được thư mục upload.');
    }

    $filename = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = $dir . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Không lưu được file ảnh.');
    }

    return 'assets/uploads/products/' . $filename;
}

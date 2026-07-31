<?php

function site_media_all(): array
{
    return db()->query('SELECT * FROM site_media ORDER BY sort_order ASC, media_id ASC')->fetchAll();
}

function site_media_get(string $slotKey): ?array
{
    static $cache = [];
    if (array_key_exists($slotKey, $cache)) {
        return $cache[$slotKey];
    }
    $stmt = db()->prepare('SELECT * FROM site_media WHERE slot_key = ? LIMIT 1');
    $stmt->execute([$slotKey]);
    $row = $stmt->fetch() ?: null;
    $cache[$slotKey] = $row;
    return $row;
}

function site_media_image(string $slotKey, string $fallback = ''): string
{
    $row = site_media_get($slotKey);
    $url = trim((string) ($row['image_url'] ?? ''));
    if ($url === '') {
        $url = $fallback;
    }
    return product_image_src($url ?: null);
}

function site_media_text(string $slotKey, string $field, string $fallback = ''): string
{
    $row = site_media_get($slotKey);
    $value = trim((string) ($row[$field] ?? ''));
    return $value !== '' ? $value : $fallback;
}

function upload_site_media_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload ảnh thất bại.');
    }
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        throw new RuntimeException('Ảnh tối đa 3MB.');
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
        throw new RuntimeException('Chỉ chấp nhận JPG, PNG, WEBP, GIF.');
    }

    $dir = dirname(__DIR__) . '/assets/uploads/site';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Không tạo được thư mục upload.');
    }

    $filename = 'site_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = $dir . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Không lưu được file ảnh.');
    }

    return 'assets/uploads/site/' . $filename;
}

<?php
require_once __DIR__ . '/../includes/bootstrap.php';
auth_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/media.php');
}

$admin = auth_user();
$mediaId = (int) ($_POST['media_id'] ?? 0);

try {
    $stmt = db()->prepare('SELECT * FROM site_media WHERE media_id = ? LIMIT 1');
    $stmt->execute([$mediaId]);
    $row = $stmt->fetch();
    if (!$row) {
        throw new RuntimeException('Không tìm thấy mục media.');
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
    $linkUrl = trim((string) ($_POST['link_url'] ?? ''));
    $imageUrlManual = trim((string) ($_POST['image_url'] ?? ''));

    $uploaded = upload_site_media_image($_FILES['image_file'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
    $finalImage = $uploaded ?: ($imageUrlManual !== '' ? $imageUrlManual : $row['image_url']);

    // Xóa file local cũ nếu thay bằng ảnh mới upload
    if ($uploaded && !empty($row['image_url']) && !preg_match('#^https?://#i', (string) $row['image_url'])) {
        $oldPath = dirname(__DIR__) . '/' . ltrim((string) $row['image_url'], '/');
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    db()->prepare(
        'UPDATE site_media SET title = ?, subtitle = ?, image_url = ?, link_url = ? WHERE media_id = ?'
    )->execute([
        $title !== '' ? $title : null,
        $subtitle !== '' ? $subtitle : null,
        $finalImage,
        $linkUrl !== '' ? $linkUrl : null,
        $mediaId,
    ]);

    db()->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
        ->execute([(int) $admin['user_id'], 'media.update', 'Cập nhật slot ' . $row['slot_key']]);

    flash_set('success', 'Đã cập nhật: ' . $row['label']);
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
}

redirect('admin/media.php');

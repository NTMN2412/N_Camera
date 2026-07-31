<?php
require_once __DIR__ . '/bootstrap.php';
auth_require_admin();

if (!isset($page_title)) {
    $page_title = 'Hệ thống quản trị';
}
if (!isset($active_admin)) {
    $active_admin = 'dashboard';
}

$adminUser = auth_user();
$admin_base = $base . '/admin';
$flashSuccess = flash_get('success');
$flashError = flash_get('error');
$initials = mb_strtoupper(mb_substr($adminUser['name'] ?? 'AD', 0, 2, 'UTF-8'), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> — N Camera Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">
<?php require __DIR__ . '/admin-sidebar.php'; ?>
<div class="admin-main">
    <header class="admin-topbar">
        <h1><?= e($page_title) ?></h1>
        <div class="admin-topbar-actions">
            <a class="admin-icon-btn" href="<?= $base ?>/index.php" title="Xem cửa hàng" aria-label="Cửa hàng">
                <svg viewBox="0 0 24 24"><path d="M3 10l9-7 9 7"></path><path d="M5 10v9h14v-9"></path></svg>
            </a>
            <button type="button" class="admin-icon-btn" title="Thông báo" aria-label="Thông báo">
                <svg viewBox="0 0 24 24"><path d="M6 9a6 6 0 0 1 12 0c0 7 3 7 3 9H3c0-2 3-2 3-9"></path><path d="M10 20a2 2 0 0 0 4 0"></path></svg>
            </button>
            <a class="btn-nc btn-nc-primary btn-sm-nc" href="<?= $admin_base ?>/products.php">+ Tạo mới</a>
        </div>
    </header>
    <div class="admin-content">
<?php if ($flashSuccess || $flashError): ?>
    <?php if ($flashSuccess): ?><div class="alert alert-success py-2"><?= e($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-danger py-2"><?= e($flashError) ?></div><?php endif; ?>
<?php endif; ?>

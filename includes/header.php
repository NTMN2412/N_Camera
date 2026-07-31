<?php
require_once __DIR__ . '/bootstrap.php';

if (!isset($page_title)) {
    $page_title = 'N Camera';
}
if (!isset($active_nav)) {
    $active_nav = '';
}

$currentUser = auth_user();
$cartQty = cart_count();
$navBrands = get_brands();
$flashSuccess = flash_get('success');
$flashError = flash_get('error');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> — N Camera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/app.css" rel="stylesheet">
</head>
<body>
<header class="site-header" data-site-header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="brand-logo navbar-brand mb-0" href="<?= $base ?>/index.php">
                <span class="brand-n">N</span> Camera
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="nav-brand-links navbar-nav mx-lg-auto mb-2 mb-lg-0">
                    <?php foreach ($navBrands as $b): ?>
                        <li class="nav-item">
                            <a href="<?= $base ?>/products.php?brand=<?= (int) $b['brand_id'] ?>"><?= e(strtoupper($b['name'])) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="nav-icons ms-lg-auto">
                    <a class="nav-icon" href="<?= $base ?>/products.php" aria-label="Tìm kiếm">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg>
                    </a>
                    <a class="nav-icon" href="<?= $base ?>/<?= auth_check() ? 'cart.php' : 'login.php?redirect=' . urlencode($base . '/cart.php') ?>" aria-label="Giỏ hàng">
                        <svg viewBox="0 0 24 24"><path d="M6 7h15l-1.5 9h-12z"></path><path d="M6 7L5 3H2"></path><circle cx="9" cy="20" r="1.2"></circle><circle cx="17" cy="20" r="1.2"></circle></svg>
                        <?php if ($cartQty > 0): ?><span class="cart-badge"><?= (int) $cartQty ?></span><?php endif; ?>
                    </a>
                    <?php if ($currentUser): ?>
                        <a class="nav-icon" href="<?= $base ?>/orders.php" title="<?= e($currentUser['name']) ?>" aria-label="Đơn hàng">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3.5 4-5 7-5s5.5 1.5 7 5"></path></svg>
                        </a>
                        <?php if (is_admin_user($currentUser)): ?>
                            <a class="btn-nc btn-nc-ghost btn-sm-nc" href="<?= $base ?>/admin/index.php">Admin</a>
                        <?php endif; ?>
                        <form action="<?= $base ?>/actions/auth.php" method="post" class="d-inline">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="btn-nc btn-nc-ghost btn-sm-nc">Đăng xuất</button>
                        </form>
                    <?php else: ?>
                        <a class="nav-icon" href="<?= $base ?>/login.php" aria-label="Tài khoản">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3.5 4-5 7-5s5.5 1.5 7 5"></path></svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
<main>
<?php if ($flashSuccess || $flashError): ?>
<div class="container" style="padding-top: 1rem;">
    <?php if ($flashSuccess): ?><div class="alert alert-success py-2"><?= e($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-danger py-2"><?= e($flashError) ?></div><?php endif; ?>
</div>
<?php endif; ?>

<?php
require_once __DIR__ . '/bootstrap.php';

if (auth_check()) {
    redirect('index.php');
}

if (!isset($page_title)) {
    $page_title = 'N Camera';
}

$flashSuccess = flash_get('success');
$flashError = flash_get('error');
$cartQty = cart_count();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> — N Camera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="auth-page">
<header class="auth-top">
    <div class="container auth-top-inner">
        <a class="brand-logo" href="<?= $base ?>/index.php"><span class="brand-n">N</span> Camera</a>
        <nav class="auth-top-nav">
            <a href="<?= $base ?>/products.php">Shop</a>
            <a href="<?= $base ?>/products.php?category=2">Collections</a>
            <a href="<?= $base ?>/index.php#journal">Journal</a>
            <a href="<?= $base ?>/index.php">About</a>
        </nav>
        <div class="auth-top-icons">
            <a href="<?= $base ?>/login.php" aria-label="Tài khoản">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3.5 4-5 7-5s5.5 1.5 7 5"></path></svg>
            </a>
            <a href="<?= $base ?>/cart.php" aria-label="Giỏ hàng">
                <svg viewBox="0 0 24 24"><path d="M6 7h15l-1.5 9h-12z"></path><path d="M6 7L5 3H2"></path><circle cx="9" cy="20" r="1.2"></circle><circle cx="17" cy="20" r="1.2"></circle></svg>
                <?php if ($cartQty > 0): ?><span class="cart-badge"><?= (int) $cartQty ?></span><?php endif; ?>
            </a>
        </div>
    </div>
</header>
<main class="auth-main">
<?php if ($flashSuccess || $flashError): ?>
    <div class="container" style="max-width: 480px; padding-top: 1rem;">
        <?php if ($flashSuccess): ?><div class="alert alert-success py-2"><?= e($flashSuccess) ?></div><?php endif; ?>
        <?php if ($flashError): ?><div class="alert alert-danger py-2"><?= e($flashError) ?></div><?php endif; ?>
    </div>
<?php endif; ?>

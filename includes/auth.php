<?php

function auth_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cached = null;
    static $cachedId = null;
    if ($cached !== null && $cachedId === (int) $_SESSION['user_id']) {
        return $cached;
    }
    $stmt = db()->prepare('SELECT user_id, name, email, phone, role, is_active FROM users WHERE user_id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user || !(int) $user['is_active']) {
        unset($_SESSION['user_id']);
        $cached = null;
        $cachedId = null;
        return null;
    }
    $cached = $user;
    $cachedId = (int) $user['user_id'];
    return $cached;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function auth_login(array $user): void
{
    $_SESSION['user_id'] = (int) $user['user_id'];
    session_regenerate_id(true);
}

function auth_logout(): void
{
    unset($_SESSION['user_id'], $_SESSION['intended']);
}

function auth_set_intended(?string $path = null): void
{
    if ($path !== null && $path !== '') {
        $_SESSION['intended'] = $path;
        return;
    }

    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    if ($uri !== '' && str_contains($uri, '/N_Camera')) {
        $_SESSION['intended'] = $uri;
        return;
    }

    $ref = (string) ($_POST['redirect'] ?? $_GET['redirect'] ?? '');
    if ($ref !== '') {
        $_SESSION['intended'] = $ref;
    }
}

function auth_consume_intended(string $default = 'index.php'): string
{
    $intended = (string) ($_SESSION['intended'] ?? '');
    unset($_SESSION['intended']);

    if ($intended === '') {
        return $default;
    }

    // Chỉ cho phép redirect nội bộ
    if (preg_match('#^https?://#i', $intended)) {
        return $default;
    }

    if (str_starts_with($intended, '/N_Camera/')) {
        return $intended; // absolute path from site root — redirect() expects relative unless http
    }

    return ltrim($intended, '/');
}

/**
 * redirect() hiện prepend /N_Camera/ — nếu intended đã có /N_Camera thì dùng Location trực tiếp.
 */
function auth_redirect_intended(string $default = 'index.php'): never
{
    $intended = auth_consume_intended($default);
    if (str_starts_with($intended, '/N_Camera/')) {
        header('Location: ' . $intended);
        exit;
    }
    redirect($intended);
}

function auth_require_login(string $message = 'Vui lòng đăng nhập để tiếp tục.'): void
{
    if (!auth_check()) {
        auth_set_intended();
        flash_set('error', $message);
        redirect('login.php');
    }
}

function auth_require_customer(string $message = 'Vui lòng đăng nhập bằng tài khoản khách hàng.'): void
{
    auth_require_login($message);
    $user = auth_user();
    // Admin/staff vẫn được mua hàng; chỉ chặn tài khoản bị khóa (đã check trong auth_user)
    if (!$user) {
        flash_set('error', $message);
        redirect('login.php');
    }
}

function auth_require_admin(): void
{
    auth_require_login('Vui lòng đăng nhập tài khoản quản trị.');
    $user = auth_user();
    if (!$user || !in_array($user['role'], ['admin', 'staff'], true)) {
        flash_set('error', 'Bạn không có quyền truy cập trang quản trị.');
        redirect('index.php');
    }
}

function is_admin_user(?array $user = null): bool
{
    $user = $user ?? auth_user();
    return $user && in_array($user['role'], ['admin', 'staff'], true);
}

function validate_phone(string $phone): bool
{
    $phone = preg_replace('/\s+/', '', $phone) ?? '';
    return (bool) preg_match('/^(0|\+84)[0-9]{8,10}$/', $phone);
}

/**
 * User đã có đơn delivered chứa product này chưa?
 */
function user_has_purchased_product(int $userId, int $productId): bool
{
    $stmt = db()->prepare(
        "SELECT 1
         FROM order_items oi
         JOIN orders o ON o.order_id = oi.order_id
         WHERE o.user_id = ? AND oi.product_id = ? AND o.order_status = 'delivered'
         LIMIT 1"
    );
    $stmt->execute([$userId, $productId]);
    return (bool) $stmt->fetchColumn();
}

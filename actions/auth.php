<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$action = $_POST['action'] ?? 'login';

try {
    if ($action === 'login') {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !(int) $user['is_active'] || !password_verify($password, $user['password'])) {
            throw new RuntimeException('Email hoặc mật khẩu không đúng.');
        }
        auth_login($user);
        cart_merge_guest_to_user((int) $user['user_id']);
        flash_set('success', 'Đăng nhập thành công.');

        // Ưu tiên redirect từ form / session intended
        $postedRedirect = trim((string) ($_POST['redirect'] ?? ''));
        if ($postedRedirect !== '' && !preg_match('#^https?://#i', $postedRedirect)) {
            $_SESSION['intended'] = $postedRedirect;
        }

        if (in_array($user['role'], ['admin', 'staff'], true) && empty($_SESSION['intended'])) {
            redirect('admin/index.php');
        }

        auth_redirect_intended('index.php');
    }

    if ($action === 'register') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $password2 = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            throw new RuntimeException('Vui lòng điền đầy đủ thông tin.');
        }
        if (mb_strlen($name) < 2) {
            throw new RuntimeException('Họ tên quá ngắn.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Email không hợp lệ.');
        }
        if (strlen($password) < 8) {
            throw new RuntimeException('Mật khẩu tối thiểu 8 ký tự.');
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            throw new RuntimeException('Mật khẩu cần có ít nhất 1 chữ và 1 số.');
        }
        if ($password !== $password2) {
            throw new RuntimeException('Xác nhận mật khẩu không khớp.');
        }

        $check = db()->prepare('SELECT user_id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            throw new RuntimeException('Email đã được sử dụng.');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $hash, 'customer']);
        $userId = (int) db()->lastInsertId();
        auth_login(['user_id' => $userId]);
        cart_merge_guest_to_user($userId);
        flash_set('success', 'Tạo tài khoản thành công.');

        $postedRedirect = trim((string) ($_POST['redirect'] ?? ''));
        if ($postedRedirect !== '' && !preg_match('#^https?://#i', $postedRedirect)) {
            $_SESSION['intended'] = $postedRedirect;
        }
        auth_redirect_intended('index.php');
    }

    if ($action === 'logout') {
        auth_logout();
        flash_set('success', 'Đã đăng xuất.');
        redirect('index.php');
    }
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
    redirect($action === 'register' ? 'register.php' : 'login.php');
}

redirect('login.php');

<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$action = $_POST['action'] ?? '';
$back = (string) ($_POST['redirect'] ?? 'cart.php');

if (!auth_check()) {
    auth_set_intended($back);
    flash_set('error', 'Vui lòng đăng nhập trước khi thao tác giỏ hàng.');
    redirect('login.php');
}

try {
    if ($action === 'add') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = (int) ($_POST['quantity'] ?? 1);
        if ($productId < 1) {
            throw new RuntimeException('Sản phẩm không hợp lệ.');
        }
        if ($qty < 1) {
            throw new RuntimeException('Số lượng phải lớn hơn 0.');
        }
        cart_add($productId, $qty);
        flash_set('success', 'Đã thêm sản phẩm vào giỏ hàng.');
        if (str_starts_with($back, '/N_Camera/')) {
            header('Location: ' . $back);
            exit;
        }
        redirect($back !== '' ? $back : 'cart.php');
    }

    if ($action === 'update') {
        $qty = (int) ($_POST['quantity'] ?? 1);
        if ($qty < 1) {
            throw new RuntimeException('Số lượng phải lớn hơn 0.');
        }
        cart_update((int) ($_POST['cart_id'] ?? 0), $qty);
        flash_set('success', 'Đã cập nhật giỏ hàng.');
        redirect('cart.php');
    }

    if ($action === 'remove') {
        cart_remove((int) ($_POST['cart_id'] ?? 0));
        flash_set('success', 'Đã xóa sản phẩm khỏi giỏ.');
        redirect('cart.php');
    }

    throw new RuntimeException('Hành động không hợp lệ.');
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
    if (str_starts_with($back, '/N_Camera/')) {
        header('Location: ' . $back);
        exit;
    }
    redirect($back !== '' ? $back : 'cart.php');
}

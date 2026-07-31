<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('checkout.php');
}

auth_require_login('Vui lòng đăng nhập để đặt hàng.');

try {
    $user = auth_user();
    if (!$user) {
        throw new RuntimeException('Phiên đăng nhập không hợp lệ.');
    }

    $items = cart_items();
    if (!$items) {
        throw new RuntimeException('Giỏ hàng trống.');
    }

    $recipientName = trim((string) ($_POST['recipient_name'] ?? ''));
    $recipientPhone = trim((string) ($_POST['recipient_phone'] ?? ''));
    $shippingAddress = trim((string) ($_POST['shipping_address'] ?? ''));
    $note = trim((string) ($_POST['note'] ?? ''));
    $paymentMethod = (string) ($_POST['payment_method'] ?? 'cod');
    $couponCode = strtoupper(trim((string) ($_POST['coupon_code'] ?? '')));

    if ($recipientName === '' || $recipientPhone === '' || $shippingAddress === '') {
        throw new RuntimeException('Vui lòng nhập đủ thông tin giao hàng.');
    }
    if (mb_strlen($recipientName) < 2) {
        throw new RuntimeException('Tên người nhận không hợp lệ.');
    }
    if (!validate_phone($recipientPhone)) {
        throw new RuntimeException('Số điện thoại không hợp lệ (VD: 0912345678).');
    }
    if (mb_strlen($shippingAddress) < 10) {
        throw new RuntimeException('Địa chỉ giao hàng quá ngắn.');
    }

    $allowedPay = ['cod', 'bank_transfer', 'momo', 'vnpay'];
    if (!in_array($paymentMethod, $allowedPay, true)) {
        $paymentMethod = 'cod';
    }

    $subtotal = 0;
    foreach ($items as $item) {
        if (!(int) $item['is_active']) {
            throw new RuntimeException('Sản phẩm "' . $item['name'] . '" đã ngừng bán.');
        }
        if ((int) $item['quantity'] > (int) $item['stock_qty']) {
            throw new RuntimeException('Sản phẩm "' . $item['name'] . '" không đủ tồn kho.');
        }
        $subtotal += (int) $item['price'] * (int) $item['quantity'];
    }

    if ($subtotal <= 0) {
        throw new RuntimeException('Giá trị đơn hàng không hợp lệ.');
    }

    $shippingFee = 50000;
    $discount = 0;
    $couponId = null;

    if ($couponCode !== '') {
        $cstmt = db()->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 LIMIT 1');
        $cstmt->execute([$couponCode]);
        $coupon = $cstmt->fetch();
        if (!$coupon) {
            throw new RuntimeException('Mã giảm giá không hợp lệ.');
        }
        if ($coupon['starts_at'] && strtotime($coupon['starts_at']) > time()) {
            throw new RuntimeException('Mã giảm giá chưa đến hạn sử dụng.');
        }
        if ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) {
            throw new RuntimeException('Mã giảm giá đã hết hạn.');
        }
        if ($coupon['usage_limit'] !== null && (int) $coupon['used_count'] >= (int) $coupon['usage_limit']) {
            throw new RuntimeException('Mã giảm giá đã hết lượt dùng.');
        }
        if ($subtotal < (int) $coupon['min_order_amount']) {
            throw new RuntimeException('Đơn hàng chưa đạt giá trị tối thiểu để dùng mã.');
        }
        if ($coupon['discount_type'] === 'percent') {
            $discount = (int) floor($subtotal * ((int) $coupon['discount_value'] / 100));
        } else {
            $discount = (int) $coupon['discount_value'];
        }
        $discount = min($discount, $subtotal);
        $couponId = (int) $coupon['coupon_id'];
    }

    $total = $subtotal + $shippingFee - $discount;
    $pdo = db();
    $pdo->beginTransaction();

    $orderCode = generate_order_code($pdo);
    $ostmt = $pdo->prepare(
        'INSERT INTO orders
        (user_id, order_code, order_status, recipient_name, recipient_phone, shipping_address,
         subtotal, shipping_fee, discount_amount, total_amount, payment_method, payment_status, coupon_code, note)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $ostmt->execute([
        (int) $user['user_id'],
        $orderCode,
        'pending',
        $recipientName,
        $recipientPhone,
        $shippingAddress,
        $subtotal,
        $shippingFee,
        $discount,
        $total,
        $paymentMethod,
        'unpaid',
        $couponCode !== '' ? $couponCode : null,
        $note !== '' ? $note : null,
    ]);
    $orderId = (int) $pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, product_name, product_sku, unit_price, quantity)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stockStmt = $pdo->prepare('UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ? AND stock_qty >= ?');

    foreach ($items as $item) {
        $itemStmt->execute([
            $orderId,
            (int) $item['product_id'],
            $item['name'],
            $item['sku'],
            (int) $item['price'],
            (int) $item['quantity'],
        ]);
        $stockStmt->execute([(int) $item['quantity'], (int) $item['product_id'], (int) $item['quantity']]);
        if ($stockStmt->rowCount() === 0) {
            throw new RuntimeException('Không thể trừ kho cho "' . $item['name'] . '".');
        }
    }

    if ($couponId) {
        $pdo->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE coupon_id = ?')->execute([$couponId]);
    }

    $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?')->execute([(int) $user['user_id']]);
    $pdo->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
        ->execute([(int) $user['user_id'], 'order.create', 'Tạo đơn ' . $orderCode]);

    $pdo->commit();
    flash_set('success', 'Đặt hàng thành công. Mã đơn: ' . $orderCode);
    redirect('orders.php');
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set('error', $e->getMessage());
    redirect('checkout.php');
}

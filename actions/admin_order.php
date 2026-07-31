<?php
require_once __DIR__ . '/../includes/bootstrap.php';
auth_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/orders.php');
}

$orderId = (int) ($_POST['order_id'] ?? 0);
$status = (string) ($_POST['order_status'] ?? '');
$allowed = ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled', 'refunded'];

try {
    if (!in_array($status, $allowed, true)) {
        throw new RuntimeException('Trạng thái không hợp lệ.');
    }
    $stmt = db()->prepare('SELECT * FROM orders WHERE order_id = ?');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    if (!$order) {
        throw new RuntimeException('Không tìm thấy đơn.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    // nếu hủy/hoàn từ trạng thái chưa cancelled: hoàn kho
    $wasActive = !in_array($order['order_status'], ['cancelled', 'refunded'], true);
    $willCancel = in_array($status, ['cancelled', 'refunded'], true);
    if ($wasActive && $willCancel) {
        $items = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ? AND product_id IS NOT NULL');
        $items->execute([$orderId]);
        $restock = $pdo->prepare('UPDATE products SET stock_qty = stock_qty + ? WHERE product_id = ?');
        foreach ($items->fetchAll() as $item) {
            $restock->execute([(int) $item['quantity'], (int) $item['product_id']]);
        }
    }

    if ($status === 'delivered' && $order['payment_method'] === 'cod') {
        $pdo->prepare('UPDATE orders SET order_status = ?, payment_status = ? WHERE order_id = ?')
            ->execute([$status, 'paid', $orderId]);
    } else {
        $pdo->prepare('UPDATE orders SET order_status = ? WHERE order_id = ?')->execute([$status, $orderId]);
    }

    $admin = auth_user();
    $pdo->prepare('INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)')
        ->execute([(int) $admin['user_id'], 'order.update', 'Đơn ' . $order['order_code'] . ' → ' . $status]);

    $pdo->commit();
    flash_set('success', 'Đã cập nhật trạng thái đơn hàng.');
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set('error', $e->getMessage());
}

redirect('admin/orders.php');

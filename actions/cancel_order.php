<?php
require_once __DIR__ . '/../includes/bootstrap.php';
auth_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('orders.php');
}

$orderId = (int) ($_POST['order_id'] ?? 0);
$user = auth_user();

try {
    $stmt = db()->prepare('SELECT * FROM orders WHERE order_id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$orderId, (int) $user['user_id']]);
    $order = $stmt->fetch();
    if (!$order) {
        throw new RuntimeException('Không tìm thấy đơn hàng.');
    }
    if (!in_array($order['order_status'], ['pending', 'confirmed'], true)) {
        throw new RuntimeException('Đơn hàng không thể hủy ở trạng thái hiện tại.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('UPDATE orders SET order_status = ? WHERE order_id = ?')->execute(['cancelled', $orderId]);

    // hoàn kho
    $items = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ? AND product_id IS NOT NULL');
    $items->execute([$orderId]);
    $restock = $pdo->prepare('UPDATE products SET stock_qty = stock_qty + ? WHERE product_id = ?');
    foreach ($items->fetchAll() as $item) {
        $restock->execute([(int) $item['quantity'], (int) $item['product_id']]);
    }
    $pdo->commit();

    flash_set('success', 'Đã hủy đơn ' . $order['order_code']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set('error', $e->getMessage());
}

redirect('orders.php');

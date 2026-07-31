<?php
require_once __DIR__ . '/includes/bootstrap.php';
auth_require_login();

$page_title = 'Đơn hàng của tôi';
$active_nav = 'orders';
require __DIR__ . '/includes/header.php';

$user = auth_user();
$stmt = db()->prepare(
    'SELECT o.*, 
        (SELECT GROUP_CONCAT(CONCAT(oi.product_name, " × ", oi.quantity) SEPARATOR ", ")
         FROM order_items oi WHERE oi.order_id = o.order_id) AS items_text
     FROM orders o
     WHERE o.user_id = ?
     ORDER BY o.created_at DESC'
);
$stmt->execute([(int) $user['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="page-banner">
    <div class="container">
        <div class="breadcrumb-nc">
            <a href="<?= $base ?>/index.php">Trang chủ</a><span>/</span>Đơn hàng
        </div>
        <h1>Đơn hàng của tôi</h1>
        <p>Theo dõi trạng thái và lịch sử mua hàng</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="panel">
            <?php if (!$orders): ?>
                <div class="empty-state">
                    <p class="mb-3">Bạn chưa có đơn hàng nào.</p>
                    <a href="<?= $base ?>/products.php" class="btn-nc btn-nc-primary">Mua sắm</a>
                </div>
            <?php else: ?>
            <div class="table-responsive-nc">
                <table class="table-nc">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày</th>
                            <th>Sản phẩm</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($order['order_code']) ?></td>
                                <td><?= e(date('d/m/Y', strtotime($order['created_at']))) ?></td>
                                <td><?= e($order['items_text'] ?? '') ?></td>
                                <td><?= format_price($order['total_amount']) ?></td>
                                <td>
                                    <span class="status-badge <?= order_status_class($order['order_status']) ?>">
                                        <?= order_status_label($order['order_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (in_array($order['order_status'], ['pending', 'confirmed'], true)): ?>
                                        <form action="<?= $base ?>/actions/cancel_order.php" method="post" onsubmit="return confirm('Hủy đơn này?');">
                                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                            <button type="submit" class="btn-nc btn-danger-nc btn-sm-nc">Hủy đơn</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

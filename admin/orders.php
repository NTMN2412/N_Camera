<?php
$page_title = 'Đơn hàng';
$active_admin = 'orders';
require __DIR__ . '/../includes/admin-header.php';

$statusFilter = isset($_GET['status']) ? (string) $_GET['status'] : '';
$allowed = ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled', 'refunded'];

$sql = 'SELECT o.*,
        (SELECT GROUP_CONCAT(CONCAT(oi.product_name, " × ", oi.quantity) SEPARATOR ", ")
         FROM order_items oi WHERE oi.order_id = o.order_id) AS items_text
        FROM orders o';
$params = [];
if ($statusFilter !== '' && in_array($statusFilter, $allowed, true)) {
    $sql .= ' WHERE o.order_status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY o.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<div class="panel">
    <div class="panel-head">
        <h2>Đơn hàng</h2>
        <form method="get">
            <select class="form-select-nc" name="status" onchange="this.form.submit()" style="max-width: 200px;">
                <option value="">Tất cả trạng thái</option>
                <?php foreach ($allowed as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= order_status_label($st) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <div class="table-responsive-nc">
        <table class="table-nc">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày</th>
                    <th>Người nhận</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$orders): ?>
                    <tr><td colspan="7" class="text-muted-nc">Chưa có đơn hàng.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($order['order_code']) ?></td>
                        <td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                        <td>
                            <?= e($order['recipient_name']) ?><br>
                            <span class="text-muted-nc small"><?= e($order['recipient_phone']) ?></span>
                        </td>
                        <td><?= e($order['items_text'] ?? '') ?></td>
                        <td><?= format_price($order['total_amount']) ?></td>
                        <td>
                            <span class="status-badge <?= order_status_class($order['order_status']) ?>">
                                <?= order_status_label($order['order_status']) ?>
                            </span>
                        </td>
                        <td>
                            <form action="<?= $base ?>/actions/admin_order.php" method="post" class="d-flex gap-2">
                                <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                <select class="form-select-nc" name="order_status" style="min-width: 140px;">
                                    <?php foreach ($allowed as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $order['order_status'] === $st ? 'selected' : '' ?>><?= order_status_label($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn-nc btn-nc-primary btn-sm-nc" type="submit">Lưu</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

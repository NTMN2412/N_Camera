<?php
$page_title = 'Báo cáo';
$active_admin = 'reports';
require __DIR__ . '/../includes/admin-header.php';

$pdo = db();

$byStatus = $pdo->query(
    "SELECT order_status, COUNT(*) AS cnt, COALESCE(SUM(total_amount),0) AS total
     FROM orders
     GROUP BY order_status
     ORDER BY cnt DESC"
)->fetchAll();

$topProducts = $pdo->query(
    "SELECT oi.product_name, SUM(oi.quantity) AS qty, SUM(oi.unit_price * oi.quantity) AS revenue
     FROM order_items oi
     JOIN orders o ON o.order_id = oi.order_id
     WHERE o.order_status NOT IN ('cancelled','refunded')
     GROUP BY oi.product_name
     ORDER BY qty DESC
     LIMIT 8"
)->fetchAll();

$monthRevenue = (int) $pdo->query(
    "SELECT COALESCE(SUM(total_amount),0) FROM orders
     WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())
       AND order_status NOT IN ('cancelled','refunded')"
)->fetchColumn();
?>

<div class="stat-grid" style="grid-template-columns: repeat(2, 1fr);">
    <div class="stat-card">
        <div class="stat-label">Doanh thu tháng này</div>
        <p class="stat-value"><?= format_price($monthRevenue) ?></p>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tổng đơn trong hệ thống</div>
        <p class="stat-value"><?= (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() ?></p>
    </div>
</div>

<div class="admin-grid-2">
    <div class="panel mb-0">
        <div class="panel-head"><h2>Đơn theo trạng thái</h2></div>
        <div class="table-responsive-nc">
            <table class="table-nc">
                <thead>
                    <tr><th>Trạng thái</th><th>Số đơn</th><th>Giá trị</th></tr>
                </thead>
                <tbody>
                    <?php if (!$byStatus): ?>
                        <tr><td colspan="3" class="text-muted-nc">Chưa có dữ liệu.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($byStatus as $row): ?>
                        <tr>
                            <td><span class="status-badge <?= order_status_class($row['order_status']) ?>"><?= order_status_label($row['order_status']) ?></span></td>
                            <td><?= (int) $row['cnt'] ?></td>
                            <td><?= format_price($row['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="panel mb-0">
        <div class="panel-head"><h2>Top sản phẩm bán chạy</h2></div>
        <div class="table-responsive-nc">
            <table class="table-nc">
                <thead>
                    <tr><th>Sản phẩm</th><th>SL</th><th>Doanh thu</th></tr>
                </thead>
                <tbody>
                    <?php if (!$topProducts): ?>
                        <tr><td colspan="3" class="text-muted-nc">Chưa có dữ liệu.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($topProducts as $row): ?>
                        <tr>
                            <td><?= e($row['product_name']) ?></td>
                            <td><?= (int) $row['qty'] ?></td>
                            <td><?= format_price($row['revenue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2>Tài khoản</h2></div>
    <form action="<?= $base ?>/actions/auth.php" method="post">
        <input type="hidden" name="action" value="logout">
        <button type="submit" class="btn-nc btn-nc-ghost">Đăng xuất admin</button>
    </form>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

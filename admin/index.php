<?php
$page_title = 'Hệ thống quản trị';
$active_admin = 'dashboard';
require __DIR__ . '/../includes/admin-header.php';

$pdo = db();

$totalRevenue = (int) $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE order_status IN ('delivered','shipping','processing','confirmed')")->fetchColumn();
$newOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
$customers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

$topSeller = $pdo->query(
    "SELECT oi.product_name, SUM(oi.quantity) AS qty
     FROM order_items oi
     JOIN orders o ON o.order_id = oi.order_id
     WHERE o.order_status NOT IN ('cancelled','refunded')
       AND o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY oi.product_name
     ORDER BY qty DESC
     LIMIT 1"
)->fetch() ?: null;

// Doanh thu 7 ngày
$days = [];
$labels = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $w = (int) date('w', strtotime($date));
    $days[$date] = [
        'label' => $labels[$w],
        'total' => 0,
    ];
}
$revRows = $pdo->query(
    "SELECT DATE(created_at) AS d, COALESCE(SUM(total_amount),0) AS total
     FROM orders
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
       AND order_status NOT IN ('cancelled','refunded')
     GROUP BY DATE(created_at)"
)->fetchAll();
foreach ($revRows as $row) {
    $key = $row['d'];
    if (isset($days[$key])) {
        $days[$key]['total'] = (int) $row['total'];
    }
}
$maxDay = max(array_column($days, 'total') ?: [0]);
if ($maxDay < 1) {
    $maxDay = 1;
}

$recentOrders = $pdo->query(
    "SELECT o.*,
        (SELECT oi.product_name FROM order_items oi WHERE oi.order_id = o.order_id ORDER BY oi.item_id ASC LIMIT 1) AS first_item,
        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.order_id) AS item_count
     FROM orders o
     ORDER BY o.created_at DESC
     LIMIT 5"
)->fetchAll();

$lowStock = $pdo->query(
    "SELECT p.*, b.name AS brand_name,
            (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id ORDER BY pi.is_primary DESC LIMIT 1) AS image_url
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     WHERE p.stock_qty <= 8 AND p.is_active = 1
     ORDER BY p.stock_qty ASC
     LIMIT 8"
)->fetchAll();

function time_ago(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60) {
        return 'Vừa xong';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' phút trước';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' giờ trước';
    }
    return floor($diff / 86400) . ' ngày trước';
}
?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Tổng doanh thu</div>
        <p class="stat-value"><?= format_price($totalRevenue) ?></p>
        <div class="stat-delta up">Đơn đã xác nhận trở đi</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Đơn hàng mới</div>
        <p class="stat-value"><?= $newOrders ?></p>
        <div class="stat-delta up">7 ngày gần nhất</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Khách hàng</div>
        <p class="stat-value"><?= number_format($customers, 0, ',', '.') ?></p>
        <div class="stat-hint">Tài khoản customer</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sản phẩm bán chạy</div>
        <p class="stat-value" style="font-size: 1.25rem;"><?= e($topSeller['product_name'] ?? '—') ?></p>
        <div class="stat-hint"><?= $topSeller ? ((int) $topSeller['qty'] . ' đơn vị trong tuần') : 'Chưa có dữ liệu' ?></div>
    </div>
</div>

<div class="admin-grid-2">
    <div class="panel mb-0">
        <div class="panel-head">
            <h2>Hiệu suất doanh thu (7 ngày qua)</h2>
            <a class="link-more" href="<?= $admin_base ?>/reports.php">Xem chi tiết</a>
        </div>
        <div class="chart-wrap">
            <?php foreach ($days as $day):
                $h = max(6, (int) round(($day['total'] / $maxDay) * 100));
                ?>
                <div class="chart-bar" title="<?= format_price($day['total']) ?>">
                    <div class="bar" style="height: <?= $h ?>%;"></div>
                    <span class="day"><?= e($day['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel mb-0">
        <div class="panel-head">
            <h2>Đơn hàng mới nhất</h2>
        </div>
        <ul class="order-feed">
            <?php if (!$recentOrders): ?>
                <li><span class="text-muted-nc">Chưa có đơn hàng.</span></li>
            <?php endif; ?>
            <?php foreach ($recentOrders as $order):
                $itemLabel = $order['first_item'] ?? 'Đơn hàng';
                if ((int) $order['item_count'] > 1) {
                    $itemLabel .= ' +' . ((int) $order['item_count'] - 1);
                }
                ?>
                <li>
                    <div>
                        <div class="code">#<?= e($order['order_code']) ?></div>
                        <div class="name"><?= e($itemLabel) ?></div>
                    </div>
                    <div class="meta-right">
                        <div class="price"><?= format_price($order['total_amount']) ?></div>
                        <span class="status-badge <?= order_status_class($order['order_status']) ?>"><?= order_status_label($order['order_status']) ?></span>
                        <div class="time"><?= e(time_ago($order['created_at'])) ?></div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="<?= $admin_base ?>/orders.php" class="btn-nc btn-nc-ghost w-100 mt-2">Tất cả đơn hàng</a>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2>Quản lý tồn kho</h2>
        <input type="search" class="form-control-nc inventory-search" id="inventory_search" placeholder="Tìm sản phẩm…">
    </div>
    <div class="table-responsive-nc">
        <table class="table-nc" id="inventory_table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Thương hiệu</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$lowStock): ?>
                    <tr><td colspan="5" class="text-muted-nc">Không có sản phẩm sắp hết hàng.</td></tr>
                <?php endif; ?>
                <?php foreach ($lowStock as $p): ?>
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="<?= e(product_image_src($p['image_url'] ?? null)) ?>" alt="">
                                <span class="fw-semibold"><?= e($p['name']) ?></span>
                            </div>
                        </td>
                        <td><?= e($p['brand_name']) ?></td>
                        <td class="stock-low"><?= (int) $p['stock_qty'] ?></td>
                        <td><span class="status-badge status-pending">Sắp hết</span></td>
                        <td><a class="btn-nc btn-nc-ghost btn-sm-nc" href="<?= $admin_base ?>/products.php?edit=<?= (int) $p['product_id'] ?>">Cập nhật</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
  var input = document.getElementById('inventory_search');
  var table = document.getElementById('inventory_table');
  if (!input || !table) return;
  input.addEventListener('input', function () {
    var q = input.value.toLowerCase();
    table.querySelectorAll('tbody tr').forEach(function (tr) {
      tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
    });
  });
})();
</script>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

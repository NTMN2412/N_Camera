<?php
$page_title = 'Khách hàng';
$active_admin = 'customers';
require __DIR__ . '/../includes/admin-header.php';

$customers = db()->query(
    "SELECT u.user_id, u.name, u.email, u.phone, u.created_at, u.is_active,
            (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.user_id) AS order_count,
            (SELECT COALESCE(SUM(o.total_amount),0) FROM orders o WHERE o.user_id = u.user_id AND o.order_status NOT IN ('cancelled','refunded')) AS spent
     FROM users u
     WHERE u.role = 'customer'
     ORDER BY u.created_at DESC"
)->fetchAll();
?>

<div class="panel">
    <div class="panel-head">
        <h2>Danh sách khách hàng</h2>
        <span class="text-muted-nc"><?= count($customers) ?> tài khoản</span>
    </div>
    <div class="table-responsive-nc">
        <table class="table-nc">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Đơn hàng</th>
                    <th>Đã chi</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$customers): ?>
                    <tr><td colspan="6" class="text-muted-nc">Chưa có khách hàng.</td></tr>
                <?php endif; ?>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($c['name']) ?></td>
                        <td><?= e($c['email']) ?></td>
                        <td><?= e($c['phone'] ?: '—') ?></td>
                        <td><?= (int) $c['order_count'] ?></td>
                        <td><?= format_price($c['spent']) ?></td>
                        <td>
                            <span class="status-badge <?= (int) $c['is_active'] ? 'status-delivered' : 'status-cancelled' ?>">
                                <?= (int) $c['is_active'] ? 'Hoạt động' : 'Khoá' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

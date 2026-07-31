<?php
require_once __DIR__ . '/includes/bootstrap.php';
auth_require_login('Vui lòng đăng nhập để xem giỏ hàng.');

$page_title = 'Giỏ hàng';
$active_nav = 'cart';
require __DIR__ . '/includes/header.php';

$lines = cart_items();
$subtotal = 0;
foreach ($lines as $line) {
    $subtotal += (int) $line['price'] * (int) $line['quantity'];
}
$shipping = $subtotal > 0 ? 50000 : 0;
$total = $subtotal + $shipping;
?>

<div class="page-banner">
    <div class="container">
        <div class="breadcrumb-nc">
            <a href="<?= $base ?>/index.php">Trang chủ</a><span>/</span>Giỏ hàng
        </div>
        <h1>Giỏ hàng</h1>
        <p><?= count($lines) ?> sản phẩm trong giỏ</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (!$lines): ?>
            <div class="empty-state border-nc bg-elevated">
                <p class="mb-3">Giỏ hàng trống.</p>
                <a href="<?= $base ?>/products.php" class="btn-nc btn-nc-primary">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-responsive-nc">
                        <table class="table-nc">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Tạm tính</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lines as $line): ?>
                                    <tr>
                                        <td>
                                            <div class="cart-product">
                                                <img src="<?= e(product_image_src($line['image_url'] ?? null)) ?>" alt="">
                                                <div>
                                                    <div class="product-meta mb-0"><?= e($line['brand_name']) ?></div>
                                                    <a href="<?= $base ?>/product-detail.php?id=<?= (int) $line['product_id'] ?>" class="fw-semibold">
                                                        <?= e($line['name']) ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= format_price($line['price']) ?></td>
                                        <td>
                                            <form action="<?= $base ?>/actions/cart.php" method="post" class="d-flex align-items-center gap-2">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_id" value="<?= (int) $line['cart_id'] ?>">
                                                <div class="qty-control" data-qty>
                                                    <button type="button" data-qty-minus aria-label="Giảm">−</button>
                                                    <input type="number" name="quantity" value="<?= (int) $line['quantity'] ?>" min="1" max="<?= (int) $line['stock_qty'] ?>">
                                                    <button type="button" data-qty-plus aria-label="Tăng">+</button>
                                                </div>
                                                <button type="submit" class="btn-nc btn-nc-ghost btn-sm-nc">Lưu</button>
                                            </form>
                                        </td>
                                        <td class="fw-semibold"><?= format_price((int) $line['price'] * (int) $line['quantity']) ?></td>
                                        <td>
                                            <form action="<?= $base ?>/actions/cart.php" method="post">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="cart_id" value="<?= (int) $line['cart_id'] ?>">
                                                <button type="submit" class="btn-nc btn-danger-nc btn-sm-nc">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h3>Tóm tắt đơn</h3>
                        <div class="summary-row"><span>Tạm tính</span><span><?= format_price($subtotal) ?></span></div>
                        <div class="summary-row"><span>Phí vận chuyển</span><span><?= format_price($shipping) ?></span></div>
                        <div class="summary-row total"><span>Tổng</span><span><?= format_price($total) ?></span></div>
                        <a href="<?= $base ?>/checkout.php" class="btn-nc btn-nc-primary w-100 mt-3">Tiến hành đặt hàng</a>
                        <a href="<?= $base ?>/products.php" class="btn-nc btn-nc-ghost w-100 mt-2">Tiếp tục mua</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

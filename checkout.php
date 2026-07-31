<?php
require_once __DIR__ . '/includes/bootstrap.php';
auth_require_login('Vui lòng đăng nhập để thanh toán.');

$items = cart_items();
if (!$items) {
    flash_set('error', 'Giỏ hàng trống.');
    redirect('cart.php');
}

$page_title = 'Thanh toán';
$active_nav = 'cart';
require __DIR__ . '/includes/header.php';

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += (int) $item['price'] * (int) $item['quantity'];
}
$shipping = 50000;
$total = $subtotal + $shipping;
$user = auth_user();
$defaultAddress = null;
if ($user) {
    $astmt = db()->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, address_id DESC LIMIT 1');
    $astmt->execute([(int) $user['user_id']]);
    $defaultAddress = $astmt->fetch() ?: null;
}
?>

<div class="page-banner">
    <div class="container">
        <div class="breadcrumb-nc">
            <a href="<?= $base ?>/index.php">Trang chủ</a><span>/</span>
            <a href="<?= $base ?>/cart.php">Giỏ hàng</a><span>/</span>Thanh toán
        </div>
        <h1>Thanh toán</h1>
        <p>Điền thông tin giao hàng và chọn phương thức thanh toán</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <form action="<?= $base ?>/actions/checkout.php" method="post">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="panel">
                        <div class="panel-head"><h2>Thông tin người nhận</h2></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-nc">Họ và tên</label>
                                <input type="text" class="form-control-nc" name="recipient_name" required
                                       value="<?= e($defaultAddress['recipient_name'] ?? ($user['name'] ?? '')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-nc">Số điện thoại</label>
                                <input type="tel" class="form-control-nc" name="recipient_phone" required
                                       value="<?= e($defaultAddress['phone'] ?? ($user['phone'] ?? '')) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label-nc">Địa chỉ giao hàng</label>
                                <textarea class="form-control-nc" name="shipping_address" rows="3" required><?= e($defaultAddress['full_address'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label-nc">Ghi chú</label>
                                <input type="text" class="form-control-nc" name="note" placeholder="Giao giờ hành chính…">
                            </div>
                        </div>
                    </div>
                    <div class="panel">
                        <div class="panel-head"><h2>Phương thức thanh toán</h2></div>
                        <label class="pay-option"><input type="radio" name="payment_method" value="cod" checked> COD — Thanh toán khi nhận hàng</label>
                        <label class="pay-option"><input type="radio" name="payment_method" value="bank_transfer"> Chuyển khoản ngân hàng</label>
                        <label class="pay-option"><input type="radio" name="payment_method" value="momo"> Ví MoMo</label>
                        <label class="pay-option"><input type="radio" name="payment_method" value="vnpay"> VNPay</label>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cart-summary">
                        <h3>Đơn hàng</h3>
                        <?php foreach ($items as $item): ?>
                            <div class="summary-row">
                                <span><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                                <span><?= format_price((int) $item['price'] * (int) $item['quantity']) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <div class="summary-row"><span>Phí vận chuyển</span><span><?= format_price($shipping) ?></span></div>
                        <div class="form-group-nc mt-3">
                            <label class="form-label-nc">Mã giảm giá</label>
                            <input type="text" class="form-control-nc" name="coupon_code" placeholder="VD: NCAMERA10">
                        </div>
                        <div class="summary-row total"><span>Tổng thanh toán</span><span><?= format_price($total) ?></span></div>
                        <button type="submit" class="btn-nc btn-nc-primary w-100 mt-3">Đặt hàng</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

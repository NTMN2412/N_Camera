<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = get_product($id);
if (!$product || !(int) $product['is_active']) {
    flash_set('error', 'Không tìm thấy sản phẩm.');
    redirect('products.php');
}

$images = get_product_images($id);
$specs = get_product_specs($id);
$feedbacks = get_product_feedback($id);

if (!$images) {
    $images = [['image_url' => '']];
}
$mainImage = product_image_src($images[0]['image_url'] ?? null);
$highlightSpecs = array_slice($specs, 0, 4);

$page_title = $product['name'];
$active_nav = 'products';
require __DIR__ . '/includes/header.php';

$inStock = (int) $product['stock_qty'] > 0;
$galleryExtras = [
    'https://images.unsplash.com/photo-1495707902641-75cac588d2e9?w=1000&q=80',
    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000&q=80',
    'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=1000&q=80',
];
$storyImage1 = product_image_src($images[1]['image_url'] ?? $galleryExtras[0]);
$storyImage2 = product_image_src($images[2]['image_url'] ?? $galleryExtras[1]);
$storyImage3 = $galleryExtras[2];
?>

<section class="pd-hero">
    <div class="container">
        <div class="breadcrumb-nc pd-crumb">
            <a href="<?= $base ?>/index.php">Trang chủ</a><span>/</span>
            <a href="<?= $base ?>/products.php">Sản phẩm</a><span>/</span>
            <a href="<?= $base ?>/products.php?category=<?= (int) $product['category_id'] ?>"><?= e($product['category_name']) ?></a><span>/</span>
            <?= e($product['name']) ?>
        </div>

        <div class="row g-4 g-xl-5 align-items-start">
            <div class="col-lg-6">
                <div class="pd-gallery">
                    <div class="pd-main">
                        <img src="<?= e($mainImage) ?>" alt="<?= e($product['name']) ?>" data-gallery-main>
                    </div>
                    <div class="pd-thumbs">
                        <?php foreach ($images as $i => $img): ?>
                            <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" data-gallery-thumb="<?= e(product_image_src($img['image_url'] ?? null)) ?>">
                                <img src="<?= e(product_image_src($img['image_url'] ?? null)) ?>" alt="">
                            </button>
                        <?php endforeach; ?>
                        <?php if (count($images) < 3): ?>
                            <?php for ($i = count($images); $i < 3; $i++): ?>
                                <button type="button" data-gallery-thumb="<?= e($galleryExtras[$i - 1] ?? $mainImage) ?>">
                                    <img src="<?= e($galleryExtras[$i - 1] ?? $mainImage) ?>" alt="">
                                </button>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="pd-info">
                    <p class="pd-eyebrow"><?= e(strtoupper($product['brand_name'])) ?> · <?= e(strtoupper($product['category_name'])) ?></p>
                    <h1 class="pd-title"><?= e($product['name']) ?></h1>
                    <p class="pd-short"><?= e($product['short_desc']) ?></p>

                    <?php if ($highlightSpecs): ?>
                    <div class="pd-key-specs">
                        <?php foreach ($highlightSpecs as $spec): ?>
                            <div class="pd-key-item">
                                <span class="k"><?= e($spec['spec_name']) ?></span>
                                <span class="v"><?= e($spec['spec_value']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="pd-price-block">
                        <span class="pd-price"><?= format_price($product['price']) ?></span>
                        <?php if ($product['original_price'] && (int) $product['original_price'] > (int) $product['price']): ?>
                            <span class="pd-price-old"><?= format_price($product['original_price']) ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="pd-stock <?= $inStock ? ((int) $product['stock_qty'] <= 8 ? 'is-low' : 'is-ok') : 'is-out' ?>">
                        <?= $inStock
                            ? ((int) $product['stock_qty'] <= 8
                                ? 'Sắp hết — còn ' . (int) $product['stock_qty'] . ' sản phẩm'
                                : 'Còn hàng · SKU ' . e($product['sku']))
                            : 'Hết hàng' ?>
                    </p>

                    <?php if ($inStock): ?>
                        <?php if (auth_check()): ?>
                        <form action="<?= $base ?>/actions/cart.php" method="post" class="pd-actions">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                            <input type="hidden" name="redirect" value="<?= e($base . '/product-detail.php?id=' . (int) $product['product_id']) ?>">
                            <div class="qty-control" data-qty>
                                <button type="button" data-qty-minus aria-label="Giảm">−</button>
                                <input type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock_qty'] ?>" aria-label="Số lượng">
                                <button type="button" data-qty-plus aria-label="Tăng">+</button>
                            </div>
                            <button type="submit" class="btn-nc btn-nc-primary pd-btn">Thêm vào giỏ hàng</button>
                            <a href="<?= $base ?>/products.php?brand=<?= (int) $product['brand_id'] ?>" class="btn-nc btn-nc-ghost pd-btn">Xem thêm <?= e($product['brand_name']) ?></a>
                        </form>
                        <?php else: ?>
                        <div class="pd-actions">
                            <a class="btn-nc btn-nc-primary pd-btn" href="<?= $base ?>/login.php?redirect=<?= urlencode($base . '/product-detail.php?id=' . (int) $product['product_id']) ?>">Đăng nhập để mua</a>
                            <a href="<?= $base ?>/register.php?redirect=<?= urlencode($base . '/product-detail.php?id=' . (int) $product['product_id']) ?>" class="btn-nc btn-nc-ghost pd-btn">Tạo tài khoản</a>
                        </div>
                        <p class="text-muted-nc small">Bạn cần đăng nhập trước khi thêm sản phẩm vào giỏ hàng.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?= $base ?>/products.php" class="btn-nc btn-nc-ghost">Xem sản phẩm khác</a>
                    <?php endif; ?>

                    <div class="pd-warranty">
                        Bảo hành chính hãng 24 tháng · Đổi trả trong 7 ngày · Hỗ trợ kỹ thuật tại N Camera
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pd-story">
    <div class="container">
        <p class="section-eyebrow">Chi tiết sản phẩm</p>
        <h2 class="pd-story-title">Das Wesentliche</h2>

        <div class="pd-story-grid">
            <div class="pd-story-copy">
                <h3>Thiết kế &amp; trải nghiệm</h3>
                <p><?= nl2br(e($product['description'] ?: $product['short_desc'])) ?></p>
            </div>
            <div class="pd-story-media tall">
                <img src="<?= e($storyImage2) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <div class="pd-story-media">
                <img src="<?= e($storyImage1) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <div class="pd-story-features">
                <?php
                $featureBlocks = array_slice($specs, 0, 3);
                if (!$featureBlocks) {
                    $featureBlocks = [
                        ['spec_name' => 'Chất lượng', 'spec_value' => 'Hình ảnh sắc nét, màu trung thực'],
                        ['spec_name' => 'Hiệu năng', 'spec_value' => 'Lấy nét nhanh, ổn định khi chụp'],
                        ['spec_name' => 'Phụ kiện', 'spec_value' => 'Tương thích hệ ống kính chính hãng'],
                    ];
                }
                foreach ($featureBlocks as $f):
                ?>
                    <div class="pd-feature">
                        <h4><?= e(strtoupper($f['spec_name'])) ?></h4>
                        <p><?= e($f['spec_value']) ?><?= !empty($f['spec_group']) ? ' · ' . e($f['spec_group']) : '' ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="pd-story-media wide">
                <img src="<?= e($storyImage3) ?>" alt="">
            </div>
        </div>
    </div>
</section>

<section class="pd-specs-section">
    <div class="container">
        <h2 class="pd-section-heading">Thông số kỹ thuật chi tiết</h2>
        <?php if (!$specs): ?>
            <p class="text-muted-nc text-center">Chưa có thông số kỹ thuật.</p>
        <?php else: ?>
            <table class="pd-specs-table">
                <tbody>
                    <?php foreach ($specs as $spec): ?>
                        <tr>
                            <th><?= e(strtoupper($spec['spec_group'] ?: $spec['spec_name'])) ?></th>
                            <td><strong><?= e($spec['spec_name']) ?>:</strong> <?= e($spec['spec_value']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<section class="pd-reviews">
    <div class="container">
        <h2 class="pd-section-heading">Đánh giá từ khách hàng</h2>
        <?php if (!$feedbacks): ?>
            <p class="text-muted-nc text-center">Chưa có đánh giá được duyệt cho sản phẩm này.</p>
        <?php else: ?>
            <div class="row g-4 justify-content-center mb-4">
                <?php foreach ($feedbacks as $fb): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="pd-review-card">
                            <div class="stars"><?= stars_html((int) $fb['rating']) ?></div>
                            <p class="pd-review-content"><?= e($fb['content']) ?></p>
                            <div class="pd-review-meta"><?= e($fb['user_name']) ?> · <?= e(date('d/m/Y', strtotime($fb['created_at']))) ?></div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
        $canReview = false;
        $alreadyReviewed = false;
        if (auth_check()) {
            $uid = (int) auth_user()['user_id'];
            $canReview = user_has_purchased_product($uid, (int) $product['product_id']);
            $chk = db()->prepare('SELECT feedback_id FROM feedback WHERE user_id = ? AND product_id = ?');
            $chk->execute([$uid, (int) $product['product_id']]);
            $alreadyReviewed = (bool) $chk->fetch();
        }
        ?>

        <div class="panel" style="max-width: 640px; margin: 2rem auto 0;">
            <div class="panel-head"><h2>Gửi đánh giá</h2></div>
            <?php if (!auth_check()): ?>
                <p class="text-muted-nc mb-3">Đăng nhập và mua sản phẩm (đã giao) để gửi đánh giá.</p>
                <a class="btn-nc btn-nc-primary" href="<?= $base ?>/login.php?redirect=<?= urlencode($base . '/product-detail.php?id=' . (int) $product['product_id']) ?>">Đăng nhập</a>
            <?php elseif ($alreadyReviewed): ?>
                <p class="text-muted-nc mb-0">Bạn đã gửi đánh giá cho sản phẩm này.</p>
            <?php elseif (!$canReview): ?>
                <p class="text-muted-nc mb-0">Chỉ khách đã nhận hàng thành công mới được đánh giá sản phẩm này.</p>
            <?php else: ?>
                <form action="<?= $base ?>/actions/feedback.php" method="post">
                    <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                    <div class="form-group-nc">
                        <label class="form-label-nc">Số sao</label>
                        <select class="form-select-nc" name="rating" required>
                            <option value="5">5 sao</option>
                            <option value="4">4 sao</option>
                            <option value="3">3 sao</option>
                            <option value="2">2 sao</option>
                            <option value="1">1 sao</option>
                        </select>
                    </div>
                    <div class="form-group-nc">
                        <label class="form-label-nc">Nội dung</label>
                        <textarea class="form-control-nc" name="content" rows="3" required minlength="10" placeholder="Chia sẻ trải nghiệm của bạn…"></textarea>
                    </div>
                    <button type="submit" class="btn-nc btn-nc-primary">Gửi đánh giá</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

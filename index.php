<?php
$page_title = 'Trang chủ';
$active_nav = 'home';
require __DIR__ . '/includes/header.php';

$cameras = get_products(['camera_only' => true]);
$lenses = get_products(['lens_only' => true]);
$filterBrands = array_merge([['brand_id' => 0, 'name' => 'ALL']], get_brands());

$heroImage = site_media_image('home_hero', 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=1920&q=80');
$heroTitle = site_media_text('home_hero', 'title', 'The Art of Seeing.');
$heroLead = site_media_text('home_hero', 'subtitle', 'Khám phá thế giới qua lăng kính huyền thoại. Mỗi bức ảnh là một tuyệt tác mang tính nghệ thuật và trường tồn.');
$heroLink = site_media_text('home_hero', 'link_url', $base . '/products.php');

$journalPosts = [
    [
        'tag' => 'Travel & Lifestyle',
        'title' => site_media_text('journal_1', 'title', 'Bắt trọn khoảnh khắc: Nghệ thuật nhiếp ảnh đường phố tại Paris'),
        'excerpt' => site_media_text('journal_1', 'subtitle', 'Từ ánh sáng hoàng hôn đến nhịp sống vỉa hè — cách kể chuyện bằng ống kính góc rộng.'),
        'image' => site_media_image('journal_1', 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=900&q=80'),
        'link' => site_media_text('journal_1', 'link_url', $base . '/products.php'),
    ],
    [
        'tag' => 'Gear Guide',
        'title' => site_media_text('journal_2', 'title', 'Tại sao Mirrorless vẫn là lựa chọn hàng đầu của chuyên gia?'),
        'excerpt' => site_media_text('journal_2', 'subtitle', 'AF thông minh, thân máy gọn và hệ ống kính mở rộng đang định hình cách làm việc của nhiếp ảnh gia.'),
        'image' => site_media_image('journal_2', 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=900&q=80'),
        'link' => site_media_text('journal_2', 'link_url', $base . '/products.php'),
    ],
];
?>

<section class="hero">
    <div class="hero-bg" aria-hidden="true" style="--hero-image: url('<?= e($heroImage) ?>');"></div>
    <div class="container">
        <div class="hero-content">
            <p class="hero-brand-mark">N Camera</p>
            <h1 class="hero-title"><?= e($heroTitle) ?></h1>
            <p class="hero-lead"><?= e($heroLead) ?></p>
            <div class="hero-actions">
                <a href="<?= e($heroLink) ?>" class="btn-nc btn-nc-outline">Khám phá bộ sưu tập</a>
            </div>
        </div>
    </div>
</section>

<section class="section" id="featured">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Danh mục sản phẩm mới / Featured Cameras</span>
                <h2 class="section-title">Featured Cameras</h2>
            </div>
            <div class="brand-pills" data-brand-filter>
                <?php foreach ($filterBrands as $i => $fb): ?>
                    <button type="button" class="brand-pill <?= $i === 0 ? 'active' : '' ?>" data-brand="<?= (int) $fb['brand_id'] ?>">
                        <?= e(strtoupper($fb['name'])) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4" data-product-grid>
            <?php foreach ($cameras as $p): ?>
                <div class="col-6 col-md-4 col-lg-3" data-brand-id="<?= (int) $p['brand_id'] ?>">
                    <article class="product-card">
                        <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>" class="product-thumb">
                            <?php if (!empty($p['is_featured'])): ?>
                                <span class="product-badge">HOT</span>
                            <?php endif; ?>
                            <img src="<?= e(product_image_src($p['image_url'] ?? null)) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                        </a>
                        <div class="product-meta"><?= e($p['brand_name']) ?></div>
                        <h3 class="product-name">
                            <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>"><?= e($p['name']) ?></a>
                        </h3>
                        <div class="stars">★★★★★</div>
                        <p class="product-desc"><?= e($p['short_desc']) ?></p>
                        <div class="product-price">
                            <span class="price-current"><?= format_price($p['price']) ?></span>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft" id="lenses">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Trải nghiệm đỉnh cao / Premium Lenses</span>
                <h2 class="section-title">Premium Lenses</h2>
            </div>
            <a class="link-more" href="<?= $base ?>/products.php?category=4">Tất cả sản phẩm</a>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($lenses, 0, 3) as $p): ?>
                <div class="col-md-4">
                    <article class="lens-card">
                        <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>" class="product-thumb">
                            <img src="<?= e(product_image_src($p['image_url'] ?? null)) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                        </a>
                        <div class="lens-card-body">
                            <div class="product-meta"><?= e($p['brand_name']) ?></div>
                            <h3 class="product-name">
                                <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>"><?= e($p['name']) ?></a>
                            </h3>
                            <div class="stars">★★★★★</div>
                            <p class="product-desc"><?= e($p['short_desc']) ?></p>
                            <div class="product-price mb-3">
                                <span class="price-current"><?= format_price($p['price']) ?></span>
                            </div>
                            <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>" class="btn-nc btn-nc-primary">Xem chi tiết</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="journal">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Chia sẻ câu chuyện / N Camera Journal</span>
                <h2 class="section-title">N Camera Journal</h2>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($journalPosts as $post): ?>
                <div class="col-md-6">
                    <a class="journal-card" href="<?= e($post['link']) ?>">
                        <div class="journal-img">
                            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                        </div>
                        <div class="journal-body">
                            <div class="journal-tag"><?= e($post['tag']) ?></div>
                            <h3 class="journal-title"><?= e($post['title']) ?></h3>
                            <p class="journal-excerpt"><?= e($post['excerpt']) ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="newsletter">
    <div class="container">
        <h2>Trở thành một phần của cộng đồng N Camera</h2>
        <p>Đăng ký nhận tin về sản phẩm mới, sự kiện và góc nhìn nhiếp ảnh mỗi tuần.</p>
        <form class="newsletter-form" action="<?= $base ?>/register.php" method="get">
            <input type="email" name="email" placeholder="Email của bạn" required>
            <button type="submit" class="btn-nc btn-nc-primary">Tham gia</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

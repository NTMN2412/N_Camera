<?php
$page_title = 'Sản phẩm';
$active_nav = 'products';
require __DIR__ . '/includes/header.php';

$selectedCategory = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$selectedBrand = isset($_GET['brand']) ? (int) $_GET['brand'] : 0;
$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

$categories = get_categories();
$brands = get_brands();
$filtered = get_products([
    'category_id' => $selectedCategory,
    'brand_id' => $selectedBrand,
    'q' => $q,
]);
?>

<div class="page-banner">
    <div class="container">
        <div class="breadcrumb-nc">
            <a href="<?= $base ?>/index.php">Trang chủ</a><span>/</span>Sản phẩm
        </div>
        <h1>Sản phẩm</h1>
        <p><?= count($filtered) ?> kết quả<?= $q !== '' ? ' cho “' . e($q) . '”' : '' ?></p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <aside class="col-lg-3">
                <form class="filter-panel" method="get" action="<?= $base ?>/products.php">
                    <h3>Bộ lọc</h3>
                    <div class="filter-group">
                        <label>Tìm kiếm</label>
                        <input type="search" name="q" class="form-control-nc" placeholder="Tên, thương hiệu…" value="<?= e($q) ?>">
                    </div>
                    <div class="filter-group">
                        <label>Danh mục</label>
                        <label class="filter-check">
                            <input type="radio" name="category" value="0" <?= $selectedCategory === 0 ? 'checked' : '' ?>> Tất cả
                        </label>
                        <?php foreach ($categories as $cat): ?>
                            <label class="filter-check">
                                <input type="radio" name="category" value="<?= (int) $cat['category_id'] ?>" <?= $selectedCategory === (int) $cat['category_id'] ? 'checked' : '' ?>>
                                <?= e($cat['name']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="filter-group">
                        <label>Thương hiệu</label>
                        <label class="filter-check">
                            <input type="radio" name="brand" value="0" <?= $selectedBrand === 0 ? 'checked' : '' ?>> Tất cả
                        </label>
                        <?php foreach ($brands as $b): ?>
                            <label class="filter-check">
                                <input type="radio" name="brand" value="<?= (int) $b['brand_id'] ?>" <?= $selectedBrand === (int) $b['brand_id'] ? 'checked' : '' ?>>
                                <?= e($b['name']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn-nc btn-nc-primary w-100">Áp dụng</button>
                </form>
            </aside>

            <div class="col-lg-9">
                <?php if (!$filtered): ?>
                    <div class="empty-state border-nc bg-elevated">
                        <p class="mb-2">Không tìm thấy sản phẩm phù hợp.</p>
                        <a href="<?= $base ?>/products.php" class="btn-nc btn-nc-ghost">Xóa bộ lọc</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($filtered as $p): ?>
                            <div class="col-6 col-md-4">
                                <article class="product-card">
                                    <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>" class="product-thumb">
                                        <img src="<?= e(product_image_src($p['image_url'] ?? null)) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                                    </a>
                                    <div class="product-meta"><?= e($p['brand_name']) ?></div>
                                    <h3 class="product-name">
                                        <a href="<?= $base ?>/product-detail.php?id=<?= (int) $p['product_id'] ?>"><?= e($p['name']) ?></a>
                                    </h3>
                                    <div class="product-price">
                                        <span class="price-current"><?= format_price($p['price']) ?></span>
                                        <?php if ($p['original_price'] && (int) $p['original_price'] > (int) $p['price']): ?>
                                            <span class="price-old"><?= format_price($p['original_price']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

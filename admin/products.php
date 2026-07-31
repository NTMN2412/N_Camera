<?php
$page_title = 'Sản phẩm';
$active_admin = 'products';
require __DIR__ . '/../includes/admin-header.php';

$pdo = db();
$products = $pdo->query(
    'SELECT p.*, b.name AS brand_name, c.name AS category_name,
            (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id ORDER BY pi.is_primary DESC LIMIT 1) AS image_url
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     JOIN categories c ON c.category_id = p.category_id
     ORDER BY p.product_id DESC'
)->fetchAll();
$brands = get_brands(false);
$categories = get_categories(false);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editProduct = null;
if ($editId > 0) {
    foreach ($products as $p) {
        if ((int) $p['product_id'] === $editId) {
            $editProduct = $p;
            break;
        }
    }
}
?>

<div class="panel">
    <div class="panel-head">
        <h2><?= $editProduct ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h2>
    </div>
    <form action="<?= $base ?>/actions/admin_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="product_id" value="<?= (int) ($editProduct['product_id'] ?? 0) ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-nc">Tên</label>
                <input class="form-control-nc" name="name" required value="<?= e($editProduct['name'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">SKU</label>
                <input class="form-control-nc" name="sku" required value="<?= e($editProduct['sku'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">Giá</label>
                <input class="form-control-nc" type="number" name="price" required value="<?= e((string) ($editProduct['price'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">Giá gốc</label>
                <input class="form-control-nc" type="number" name="original_price" value="<?= e((string) ($editProduct['original_price'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">Tồn kho</label>
                <input class="form-control-nc" type="number" name="stock_qty" value="<?= e((string) ($editProduct['stock_qty'] ?? '0')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">Danh mục</label>
                <select class="form-select-nc" name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['category_id'] ?>" <?= isset($editProduct['category_id']) && (int) $editProduct['category_id'] === (int) $c['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-nc">Thương hiệu</label>
                <select class="form-select-nc" name="brand_id" required>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?= (int) $b['brand_id'] ?>" <?= isset($editProduct['brand_id']) && (int) $editProduct['brand_id'] === (int) $b['brand_id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label-nc">Mô tả ngắn</label>
                <input class="form-control-nc" name="short_desc" value="<?= e($editProduct['short_desc'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label-nc">Mô tả</label>
                <textarea class="form-control-nc" name="description" rows="3"><?= e($editProduct['description'] ?? '') ?></textarea>
            </div>
            <div class="col-md-7">
                <label class="form-label-nc">Chọn ảnh từ máy</label>
                <input class="form-control-nc" type="file" name="image_file" id="image_file" accept="image/jpeg,image/png,image/webp,image/gif">
                <p class="text-muted-nc small mb-0 mt-1">JPG, PNG, WEBP, GIF — tối đa 2MB. Ưu tiên hơn URL bên dưới.</p>
            </div>
            <div class="col-md-5">
                <label class="form-label-nc">Xem trước</label>
                <div class="border-nc bg-elevated" style="aspect-ratio: 1; overflow: hidden;">
                    <img id="image_preview" src="<?= e(product_image_src($editProduct['image_url'] ?? '')) ?>" alt="Preview" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
            <div class="col-12">
                <label class="form-label-nc">Hoặc dán URL ảnh (tuỳ chọn)</label>
                <input class="form-control-nc" name="image_url" id="image_url" value="<?= e($editProduct['image_url'] ?? '') ?>" placeholder="https://...">
            </div>
            <div class="col-md-6 d-flex align-items-center gap-3">
                <label class="filter-check mb-0"><input type="checkbox" name="is_featured" <?= !empty($editProduct['is_featured']) ? 'checked' : '' ?>> Nổi bật</label>
                <label class="filter-check mb-0"><input type="checkbox" name="is_active" <?= !isset($editProduct) || !empty($editProduct['is_active']) ? 'checked' : '' ?>> Đang bán</label>
            </div>
            <div class="col-md-6 text-md-end">
                <button type="submit" class="btn-nc btn-nc-primary"><?= $editProduct ? 'Cập nhật' : 'Thêm mới' ?></button>
                <?php if ($editProduct): ?>
                    <a href="<?= $admin_base ?>/products.php" class="btn-nc btn-nc-ghost">Hủy</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-head"><h2>Danh sách sản phẩm</h2></div>
    <div class="table-responsive-nc">
        <table class="table-nc">
            <thead>
                <tr>
                    <th>SP</th>
                    <th>SKU</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="<?= e(product_image_src($p['image_url'] ?? '')) ?>" alt="">
                                <div>
                                    <div class="product-meta mb-0"><?= e($p['brand_name']) ?></div>
                                    <span class="fw-semibold"><?= e($p['name']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e($p['sku']) ?></td>
                        <td><?= e($p['category_name']) ?></td>
                        <td><?= format_price($p['price']) ?></td>
                        <td class="<?= (int) $p['stock_qty'] <= 8 ? 'stock-low' : '' ?>"><?= (int) $p['stock_qty'] ?></td>
                        <td>
                            <span class="status-badge <?= (int) $p['is_active'] ? 'status-delivered' : 'status-cancelled' ?>">
                                <?= (int) $p['is_active'] ? 'Đang bán' : 'Ẩn' ?>
                            </span>
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a class="btn-nc btn-nc-ghost btn-sm-nc" href="?edit=<?= (int) $p['product_id'] ?>">Sửa</a>
                                <form action="<?= $base ?>/actions/admin_product.php" method="post">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['product_id'] ?>">
                                    <button class="btn-nc btn-nc-outline btn-sm-nc" type="submit">Bật/Tắt</button>
                                </form>
                                <form action="<?= $base ?>/actions/admin_product.php" method="post" onsubmit="return confirm('Xóa sản phẩm này?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['product_id'] ?>">
                                    <button class="btn-nc btn-danger-nc btn-sm-nc" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
  var fileInput = document.getElementById('image_file');
  var urlInput = document.getElementById('image_url');
  var preview = document.getElementById('image_preview');
  if (!preview) return;

  if (fileInput) {
    fileInput.addEventListener('change', function () {
      var file = fileInput.files && fileInput.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  if (urlInput) {
    urlInput.addEventListener('change', function () {
      if (urlInput.value.trim() !== '' && !(fileInput && fileInput.files && fileInput.files.length)) {
        preview.src = urlInput.value.trim();
      }
    });
  }
})();
</script>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

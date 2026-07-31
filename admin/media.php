<?php
$page_title = 'Hình trưng bày';
$active_admin = 'media';
require __DIR__ . '/../includes/admin-header.php';

$items = site_media_all();
?>

<div class="panel">
    <div class="panel-head">
        <h2>Quản lý hình trang khách</h2>
        <span class="text-muted-nc">Hero, Journal, Đăng nhập / Đăng ký</span>
    </div>
    <p class="text-muted-nc mb-0" style="font-size: 0.9rem;">
        Ảnh sản phẩm vẫn quản lý tại mục <a href="<?= $admin_base ?>/products.php">Sản phẩm</a>.
        Phần này chỉnh các hình trang trí khách hàng nhìn thấy trên storefront.
    </p>
</div>

<?php foreach ($items as $item): ?>
<div class="panel">
    <div class="panel-head">
        <h2><?= e($item['label']) ?></h2>
        <span class="text-muted-nc" style="font-size: 0.75rem; letter-spacing: 0.06em;"><?= e($item['slot_key']) ?></span>
    </div>
    <form action="<?= $base ?>/actions/admin_media.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="media_id" value="<?= (int) $item['media_id'] ?>">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border-nc" style="aspect-ratio: 16/10; overflow: hidden; background: #f0f0f0;">
                    <img src="<?= e(product_image_src($item['image_url'] ?? null)) ?>" alt="" style="width:100%;height:100%;object-fit:cover;" id="preview_<?= (int) $item['media_id'] ?>">
                </div>
            </div>
            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-nc">Tiêu đề</label>
                        <input class="form-control-nc" name="title" value="<?= e($item['title'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-nc">Link (tuỳ chọn)</label>
                        <input class="form-control-nc" name="link_url" value="<?= e($item['link_url'] ?? '') ?>" placeholder="/N_Camera/products.php">
                    </div>
                    <div class="col-12">
                        <label class="form-label-nc">Mô tả / phụ đề</label>
                        <textarea class="form-control-nc" name="subtitle" rows="2"><?= e($item['subtitle'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label-nc">Chọn ảnh từ máy</label>
                        <input class="form-control-nc media-file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="preview_<?= (int) $item['media_id'] ?>">
                        <p class="text-muted-nc small mb-0 mt-1">JPG/PNG/WEBP/GIF — tối đa 3MB</p>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label-nc">Hoặc URL ảnh</label>
                        <input class="form-control-nc" name="image_url" value="<?= e($item['image_url'] ?? '') ?>" placeholder="https://...">
                    </div>
                    <div class="col-12 text-md-end">
                        <button type="submit" class="btn-nc btn-nc-primary">Lưu thay đổi</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php endforeach; ?>

<script>
document.querySelectorAll('.media-file').forEach(function (input) {
  input.addEventListener('change', function () {
    var file = input.files && input.files[0];
    var preview = document.getElementById(input.getAttribute('data-preview'));
    if (!file || !preview) return;
    var reader = new FileReader();
    reader.onload = function (e) { preview.src = e.target.result; };
    reader.readAsDataURL(file);
  });
});
</script>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

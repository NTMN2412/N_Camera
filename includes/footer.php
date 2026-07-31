</main>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="footer-brand">N Camera</div>
                <p class="footer-desc">Cửa hàng máy ảnh chính hãng — nơi mỗi khung hình trở thành tuyệt tác. Đồng hành cùng nhiếp ảnh gia và người sáng tạo.</p>
            </div>
            <div class="col-6 col-lg-2 col-md-3 footer-col">
                <h4>Sản phẩm</h4>
                <ul>
                    <li><a href="<?= $base ?>/products.php">Cameras</a></li>
                    <li><a href="<?= $base ?>/products.php?category=4">Lenses</a></li>
                    <li><a href="<?= $base ?>/products.php?category=1">DSLR</a></li>
                    <li><a href="<?= $base ?>/products.php?category=5">Accessories</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2 col-md-3 footer-col">
                <h4>Về chúng tôi</h4>
                <ul>
                    <li><a href="<?= $base ?>/index.php#journal">Journal</a></li>
                    <li><a href="<?= $base ?>/products.php">Bộ sưu tập</a></li>
                    <li><a href="<?= $base ?>/orders.php">Đơn hàng</a></li>
                    <li><a href="<?= $base ?>/admin/index.php">Admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2 col-md-3 footer-col">
                <h4>Hỗ trợ</h4>
                <ul>
                    <li><a href="mailto:hello@ncamera.vn">Contact</a></li>
                    <li><a href="<?= $base ?>/orders.php">Service</a></li>
                    <li><a href="<?= $base ?>/cart.php">Giỏ hàng</a></li>
                    <li><a href="<?= $base ?>/login.php">Tài khoản</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3 col-md-3 footer-col">
                <h4>Kết nối</h4>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">YouTube</a></li>
                    <li><a href="#">X</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> N Camera. All rights reserved.</span>
            <span>
                <a href="#">Legal</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie</a>
            </span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/js/app.js"></script>
</body>
</html>

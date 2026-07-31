<aside class="admin-sidebar">
    <div class="brand">
        <a href="<?= $admin_base ?>/index.php"><span class="accent">N</span> Camera</a>
    </div>
    <nav class="admin-nav">
        <a href="<?= $admin_base ?>/index.php" class="<?= $active_admin === 'dashboard' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
            Tổng quan
        </a>
        <a href="<?= $admin_base ?>/products.php" class="<?= $active_admin === 'products' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><circle cx="12" cy="12" r="8"></circle><path d="M12 2v2M12 20v2M2 12h2M20 12h2"></path></svg>
            Sản phẩm
        </a>
        <a href="<?= $admin_base ?>/orders.php" class="<?= $active_admin === 'orders' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><path d="M6 7h15l-1.5 9h-12z"></path><path d="M6 7L5 3H2"></path><circle cx="9" cy="20" r="1.2"></circle><circle cx="17" cy="20" r="1.2"></circle></svg>
            Đơn hàng
        </a>
        <a href="<?= $admin_base ?>/customers.php" class="<?= $active_admin === 'customers' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3.5 4-5 7-5s5.5 1.5 7 5"></path></svg>
            Khách hàng
        </a>
        <a href="<?= $admin_base ?>/media.php" class="<?= $active_admin === 'media' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14"></rect><circle cx="9" cy="11" r="2"></circle><path d="M3 17l5-5 4 4 3-3 6 6"></path></svg>
            Hình trưng bày
        </a>
        <a href="<?= $admin_base ?>/reports.php" class="<?= $active_admin === 'reports' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24"><path d="M4 19V5"></path><path d="M4 19h16"></path><path d="M8 16V10"></path><path d="M12 16V7"></path><path d="M16 16v-4"></path></svg>
            Báo cáo
        </a>
    </nav>
    <div class="admin-sidebar-foot">
        <div class="admin-avatar"><?= e($initials) ?></div>
        <div class="meta">
            <strong>Quản trị viên</strong>
            <span title="<?= e($adminUser['email']) ?>"><?= e($adminUser['email']) ?></span>
        </div>
    </div>
</aside>

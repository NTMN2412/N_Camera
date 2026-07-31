<?php
$page_title = 'Sign In';
require __DIR__ . '/includes/auth-header.php';

$authImage = site_media_image('auth_login', 'https://images.unsplash.com/photo-1452780212940-6f5bbf7fb80f?w=900&q=80');
$authTitle = site_media_text('auth_login', 'title', 'Sign In');
$authLead = site_media_text('auth_login', 'subtitle', 'Access your curated collection.');

$redirectTo = (string) ($_GET['redirect'] ?? $_SESSION['intended'] ?? '');
if ($redirectTo !== '' && empty($_SESSION['intended'])) {
    auth_set_intended($redirectTo);
}
?>

<section class="auth-stage">
    <div class="auth-visual">
        <img src="<?= e($authImage) ?>" alt="N Camera">
    </div>

    <h1 class="auth-heading"><?= e($authTitle) ?></h1>
    <p class="auth-lead"><?= e($authLead) ?></p>

    <form class="auth-form" action="<?= $base ?>/actions/auth.php" method="post">
        <input type="hidden" name="action" value="login">
        <?php if ($redirectTo !== ''): ?>
            <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">
        <?php endif; ?>

        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" autocomplete="email" required>
        </div>

        <div class="auth-field">
            <div class="auth-label-row">
                <label for="password">Password</label>
                <a href="#" class="auth-forgot">Forgot password?</a>
            </div>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn-nc btn-nc-primary w-100 auth-submit">Login</button>
    </form>

    <div class="auth-divider"></div>
    <p class="auth-switch-text">New to N Camera?</p>
    <a href="<?= $base ?>/register.php<?= $redirectTo !== '' ? ('?redirect=' . urlencode($redirectTo)) : '' ?>" class="btn-nc btn-nc-ghost w-100">Create an account</a>
</section>

<?php require __DIR__ . '/includes/auth-footer.php'; ?>

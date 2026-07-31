<?php
$page_title = 'Register';
require __DIR__ . '/includes/auth-header.php';

$emailPrefill = isset($_GET['email']) ? (string) $_GET['email'] : '';
$redirectTo = (string) ($_GET['redirect'] ?? $_SESSION['intended'] ?? '');
if ($redirectTo !== '' && empty($_SESSION['intended'])) {
    auth_set_intended($redirectTo);
}

$authImage = site_media_image('auth_register', 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80');
$authTitle = site_media_text('auth_register', 'title', 'Create Account');
$authLead = site_media_text('auth_register', 'subtitle', 'Join the N Camera community.');
?>

<section class="auth-stage">
    <div class="auth-visual">
        <img src="<?= e($authImage) ?>" alt="N Camera">
    </div>

    <h1 class="auth-heading"><?= e($authTitle) ?></h1>
    <p class="auth-lead"><?= e($authLead) ?></p>

    <form class="auth-form" action="<?= $base ?>/actions/auth.php" method="post">
        <input type="hidden" name="action" value="register">
        <?php if ($redirectTo !== ''): ?>
            <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">
        <?php endif; ?>

        <div class="auth-field">
            <label for="name">Full name</label>
            <input id="name" type="text" name="name" autocomplete="name" required>
        </div>

        <div class="auth-field">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="<?= e($emailPrefill) ?>" autocomplete="email" required>
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimum 8 characters" required>
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn-nc btn-nc-primary w-100 auth-submit">Create an account</button>
    </form>

    <div class="auth-divider"></div>
    <p class="auth-switch-text">Already have an account?</p>
    <a href="<?= $base ?>/login.php<?= $redirectTo !== '' ? ('?redirect=' . urlencode($redirectTo)) : '' ?>" class="btn-nc btn-nc-ghost w-100">Sign in</a>
</section>

<?php require __DIR__ . '/includes/auth-footer.php'; ?>

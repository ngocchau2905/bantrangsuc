<?php
require __DIR__ . '/bootstrap.php';

$pageTitle = t('page.login');
$currentPage = 'login';

if (is_logged_in()) {
    redirect(role_home_path());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (attempt_login($email, $password)) {
        set_flash('success', t('flash.login_success'));
        redirect(role_home_path());
    }

    set_flash('error', t('flash.login_error'));
    redirect('login.php');
}

require __DIR__ . '/includes/header.php';
?>

<section class="container auth-section">
    <div class="section-heading">
        <h1><?= e(t('login.heading')) ?></h1>
        <p><?= e(t('login.description')) ?></p>
    </div>

    <div class="form-card auth-card">
        <h3><?= e(t('login.member')) ?></h3>
        <form action="login.php" method="post">
            <label>
                <?= e(t('common.email_address')) ?>
                <input type="email" name="email" placeholder="you@example.com" required>
            </label>
            <label>
                <?= e(t('common.password')) ?>
                <div class="password-field">
                    <input id="login-password" type="password" name="password" placeholder="<?= e(t('login.password_placeholder')) ?>" required>
                    <button type="button" class="password-toggle" data-target="login-password" aria-label="<?= e(t('login.show_aria')) ?>"><?= e(t('login.show')) ?></button>
                </div>
            </label>
            <button type="submit"><?= e(t('nav.login')) ?></button>
        </form>
    </div>
</section>

<script>
document.addEventListener('click', function (event) {
    const button = event.target.closest('.password-toggle');

    if (!button) {
        return;
    }

    const input = document.getElementById(button.dataset.target);

    if (!input) {
        return;
    }

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    button.textContent = isPassword ? <?= json_encode(t('login.hide')) ?> : <?= json_encode(t('login.show')) ?>;
    button.setAttribute('aria-label', isPassword ? <?= json_encode(t('login.hide_aria')) ?> : <?= json_encode(t('login.show_aria')) ?>);
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

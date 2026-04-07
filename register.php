<?php
require __DIR__ . '/bootstrap.php';

$pageTitle = t('page.register');
$currentPage = 'register';

if (is_logged_in()) {
    redirect('profile.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = register_user($_POST);

    if (!$errors) {
        attempt_login((string) $_POST['email'], (string) $_POST['password']);
        set_flash('success', t('flash.register_success'));
        redirect('profile.php');
    }

    set_flash('error', implode(' ', $errors));
    redirect('register.php');
}

require __DIR__ . '/includes/header.php';
?>

<section class="container">
    <div class="section-heading">
        <h1><?= e(t('register.heading')) ?></h1>
        <p><?= e(t('register.description')) ?></p>
    </div>

    <div class="form-card">
        <form action="register.php" method="post">
            <div class="form-grid">
                <label>
                    <?= e(t('common.first_name')) ?>
                    <input type="text" name="first_name" placeholder="<?= e(t('common.first_name')) ?>" required>
                </label>
                <label>
                    <?= e(t('common.last_name')) ?>
                    <input type="text" name="last_name" placeholder="<?= e(t('common.last_name')) ?>" required>
                </label>
            </div>
            <div class="form-grid">
                <label>
                    <?= e(t('common.email_address')) ?>
                    <input type="email" name="email" placeholder="<?= e(t('common.email_address')) ?>" required>
                </label>
                <label>
                    <?= e(t('common.phone_number')) ?>
                    <input type="tel" name="phone" placeholder="<?= e(t('common.phone_number')) ?>" required>
                </label>
            </div>
            <div class="form-grid">
                <label>
                    <?= e(t('common.password')) ?>
                    <input type="password" name="password" placeholder="<?= e(t('common.password')) ?>" required>
                </label>
                <label>
                    <?= e(t('common.confirm_password')) ?>
                    <input type="password" name="confirm_password" placeholder="<?= e(t('common.confirm_password')) ?>" required>
                </label>
            </div>
            <label>
                <?= e(t('common.address')) ?>
                <textarea name="address" placeholder="<?= e(t('register.address_placeholder')) ?>"></textarea>
            </label>
            <button type="submit"><?= e(t('register.submit')) ?></button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

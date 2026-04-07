<?php
require __DIR__ . '/bootstrap.php';
require_login();

$pageTitle = t('page.profile');
$currentPage = 'profile';
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = update_profile((int) $user['id'], $_POST);

    if (!$errors) {
        set_flash('success', t('flash.profile_updated'));
        redirect('profile.php');
    }

    set_flash('error', implode(' ', $errors));
    redirect('profile.php');
}

require __DIR__ . '/includes/header.php';
$user = current_user();
?>

<section class="container">
    <div class="section-heading">
        <h1><?= e(t('profile.heading')) ?></h1>
        <p><?= e(t('profile.description')) ?></p>
    </div>

    <div class="profile-grid">
        <div class="info-card">
            <span class="badge"><?= e(role_label($user['role'])) ?></span>
            <h3><?= e(t('profile.customer')) ?></h3>
            <p class="muted"><strong><?= e(t('common.name')) ?>:</strong> <?= e($user['first_name'] . ' ' . $user['last_name']) ?></p>
            <p class="muted"><strong><?= e(t('common.email')) ?>:</strong> <?= e($user['email']) ?></p>
            <p class="muted"><strong><?= e(t('common.phone')) ?>:</strong> <?= e($user['phone']) ?></p>
            <p class="muted"><strong><?= e(t('common.address')) ?>:</strong> <?= e($user['address']) ?></p>
            <p class="muted"><strong><?= e(t('common.joined')) ?>:</strong> <?= e(date('d/m/Y', strtotime($user['created_at']))) ?></p>
        </div>

        <div class="form-card">
            <h3><?= e(t('profile.update')) ?></h3>
            <form action="profile.php" method="post">
                <div class="form-grid">
                    <label>
                        <?= e(t('common.first_name')) ?>
                        <input type="text" value="<?= e($user['first_name']) ?>" name="first_name" required>
                    </label>
                    <label>
                        <?= e(t('common.last_name')) ?>
                        <input type="text" value="<?= e($user['last_name']) ?>" name="last_name" required>
                    </label>
                </div>
                <label>
                    <?= e(t('common.email_address')) ?>
                    <input type="email" value="<?= e($user['email']) ?>" name="email" required>
                </label>
                <label>
                    <?= e(t('common.phone_number')) ?>
                    <input type="tel" value="<?= e($user['phone']) ?>" name="phone" required>
                </label>
                <label>
                    <?= e(t('common.address')) ?>
                    <textarea name="address"><?= e($user['address']) ?></textarea>
                </label>
                <button type="submit"><?= e(t('common.save_changes')) ?></button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

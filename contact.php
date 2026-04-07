<?php
require __DIR__ . '/bootstrap.php';

$pageTitle = t('page.contact');
$currentPage = 'contact';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', t('flash.contact_received'));
    redirect('contact.php');
}

require __DIR__ . '/includes/header.php';
?>

<section class="container">
    <div class="section-heading">
        <h1><?= e(t('contact.heading')) ?></h1>
        <p><?= e(t('contact.description')) ?></p>
    </div>

    <div class="contact-grid">
        <div class="form-card">
            <h3><?= e(t('contact.send_title')) ?></h3>
            <form action="contact.php" method="post">
                <div class="form-grid">
                    <label>
                        <?= e(t('common.full_name')) ?>
                        <input type="text" name="name" placeholder="<?= e(t('common.full_name')) ?>">
                    </label>
                    <label>
                        <?= e(t('common.email_address')) ?>
                        <input type="email" name="email" placeholder="<?= e(t('common.email_address')) ?>">
                    </label>
                </div>
                <label>
                    <?= e(t('common.subject')) ?>
                    <input type="text" name="subject" placeholder="<?= e(t('contact.subject_placeholder')) ?>">
                </label>
                <label>
                    <?= e(t('common.message')) ?>
                    <textarea name="message" placeholder="<?= e(t('contact.message_placeholder')) ?>"></textarea>
                </label>
                <button type="submit"><?= e(t('common.send_message')) ?></button>
            </form>
        </div>

        <div class="stack">
            <div class="info-card">
                <h3><?= e(t('contact.store_info')) ?></h3>
                <p class="muted">123 Diamond Street, District 1, Ho Chi Minh City</p>
                <p class="muted">Phone: +84 987 654 321</p>
                <p class="muted">Email: support@crystaljewellery.com</p>
            </div>
            <div class="accent-box">
                <h3><?= e(t('contact.customer_care')) ?></h3>
                <ul class="clean-list">
                    <li><?= e(t('contact.care1')) ?></li>
                    <li><?= e(t('contact.care2')) ?></li>
                    <li><?= e(t('contact.care3')) ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

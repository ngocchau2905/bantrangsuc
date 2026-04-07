<?php
require __DIR__ . '/bootstrap.php';
require_login();

$pageTitle = t('page.cart');
$currentPage = 'cart';
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);

    if ($action === 'update_quantity') {
        update_cart_item((int) $user['id'], $cartItemId, (int) ($_POST['quantity'] ?? 1));
        set_flash('success', t('flash.cart_updated'));
    }

    if ($action === 'remove_item') {
        remove_cart_item((int) $user['id'], $cartItemId);
        set_flash('success', t('flash.cart_removed'));
    }

    if ($action === 'place_order') {
        if (place_order_from_cart((int) $user['id'], trim((string) ($_POST['notes'] ?? '')))) {
            set_flash('success', t('flash.order_created'));
        } else {
            set_flash('error', t('flash.order_failed'));
        }
    }

    redirect('cart.php');
}

$summary = cart_summary((int) $user['id']);

require __DIR__ . '/includes/header.php';
?>

<section class="container">
    <div class="section-heading">
        <h1><?= e(t('cart.heading')) ?></h1>
        <p><?= e(t('cart.description')) ?></p>
    </div>

    <div class="cart-grid">
        <div class="stack">
            <?php if (!$summary['items']): ?>
                <div class="info-card">
                    <h3><?= e(t('cart.empty_title')) ?></h3>
                    <p class="muted"><?= e(t('cart.empty_body')) ?></p>
                    <a class="btn btn-primary" href="index.php"><?= e(t('common.browse_products')) ?></a>
                </div>
            <?php endif; ?>

            <?php foreach ($summary['items'] as $item): ?>
                <article class="cart-item">
                    <div class="cart-thumb-wrap">
                        <img class="cart-thumb" src="<?= e(product_image_url($item)) ?>" alt="<?= e($item['name']) ?>">
                    </div>
                    <div class="cart-main">
                        <h3><?= e($item['name']) ?></h3>
                        <p class="muted"><?= e($item['description']) ?></p>
                        <p class="muted"><?= e(t('common.in_stock')) ?>: <?= (int) $item['stock'] ?></p>
                    </div>
                    <div class="cart-actions">
                        <p class="cart-price"><?= e(currency((float) $item['line_total'])) ?></p>
                        <form method="post" class="cart-form-row">
                            <input type="hidden" name="action" value="update_quantity">
                            <input type="hidden" name="cart_item_id" value="<?= (int) $item['cart_item_id'] ?>">
                            <input class="quantity-input" type="number" min="1" max="<?= (int) $item['stock'] ?>" name="quantity" value="<?= (int) $item['quantity'] ?>">
                            <button type="submit"><?= e(t('common.update')) ?></button>
                        </form>
                        <form method="post">
                            <input type="hidden" name="action" value="remove_item">
                            <input type="hidden" name="cart_item_id" value="<?= (int) $item['cart_item_id'] ?>">
                            <button type="submit" class="btn-secondary"><?= e(t('common.remove')) ?></button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="form-card cart-summary">
            <h3><?= e(t('cart.summary')) ?></h3>
            <div class="stack">
                <p class="muted"><strong><?= e(t('common.items')) ?>:</strong> <?= (int) $summary['count'] ?></p>
                <p class="muted"><strong><?= e(t('common.subtotal')) ?>:</strong> <?= e(currency((float) $summary['subtotal'])) ?></p>
                <p class="muted"><strong><?= e(t('common.shipping')) ?>:</strong> <?= e(currency((float) $summary['shipping'])) ?></p>
                <p class="muted"><strong><?= e(t('common.discount')) ?>:</strong> <?= e(currency((float) $summary['discount'])) ?></p>
                <p class="product-price"><?= e(t('common.total')) ?>: <?= e(currency((float) $summary['total'])) ?></p>
                <p class="muted"><?= e(t('cart.checkout_note')) ?></p>
                <form method="post" class="stack">
                    <input type="hidden" name="action" value="place_order">
                    <label>
                        <?= e(t('common.notes')) ?>
                        <textarea name="notes" placeholder="<?= e(t('contact.subject_placeholder')) ?>"></textarea>
                    </label>
                    <button type="submit" <?= !$summary['items'] ? 'disabled' : '' ?>><?= e(t('common.place_order')) ?></button>
                </form>
            </div>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

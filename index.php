<?php
require __DIR__ . '/bootstrap.php';

$pageTitle = t('page.home');
$currentPage = 'home';
$productStep = 6;
$requestedLimit = (int) ($_GET['limit'] ?? $productStep);
$productLimit = max($productStep, min(30, $requestedLimit));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_to_cart') {
    require_login();

    $productId = (int) ($_POST['product_id'] ?? 0);
    if (add_to_cart((int) current_user()['id'], $productId, 1)) {
        set_flash('success', t('flash.add_to_cart_success'));
    } else {
        set_flash('error', t('flash.add_to_cart_error'));
    }

    redirect('cart.php');
}

$products = featured_products($productLimit);
$hasMoreProducts = count($products) === $productLimit;
$nextLimit = min(30, $productLimit + $productStep);

require __DIR__ . '/includes/header.php';
?>

<section class="container hero">
    <div class="hero-panel">
        <div class="hero-text">
            <span class="tag"><?= e(t('home.tag')) ?></span>
            <h1><?= e(t('home.title')) ?></h1>
        </div>

        <div class="button-row">
            <?php if (is_logged_in()): ?>
                <a class="btn btn-primary" href="<?= e(role_home_path()) ?>">
                    <?= is_staff() ? e(t('common.open_dashboard')) : e(t('common.open_profile')) ?>
                </a>
            <?php else: ?>
                <a class="btn btn-primary" href="register.php"><?= e(t('common.create_account')) ?></a>
                <a class="btn btn-secondary" href="login.php"><?= e(t('common.staff_login')) ?></a>
            <?php endif; ?>
            <a class="btn btn-secondary" href="cart.php"><?= e(t('nav.cart')) ?></a>
        </div>

        <div class="hero-metrics">
            <div class="metric">
                <strong><?= count($products) ?>+</strong>
                <span><?= e(t('home.metric.products')) ?></span>
            </div>
        </div>
    </div>

    <aside class="hero-side">
        <span class="tag"><?= e(t('home.featured_services')) ?></span>
        <div class="section">
            <div class="card">
                <h3><?= e(t('home.snapshot.title')) ?></h3>
                <p class="muted"><?= e(t('home.snapshot.body')) ?></p>
            </div>
        </div>
        <div class="section">
            <div class="accent-box">
                <h3><?= e(t('home.features.title')) ?></h3>
                <ul class="clean-list">
                    <li><?= e(t('home.features.item1')) ?></li>
                    <li><?= e(t('home.features.item2')) ?></li>
                    <li><?= e(t('home.features.item3')) ?></li>
                </ul>
            </div>
        </div>
    </aside>
</section>

<section class="container section">
    <div class="section-heading">
        <h2><?= e(t('home.collection.title')) ?></h2>
        <p><?= e(t('home.collection.body')) ?></p>
    </div>
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <div class="product-image-wrap">
                    <img class="product-image" src="<?= e(product_image_url($product)) ?>" alt="<?= e($product['name']) ?>">
                </div>
                <?php if (!empty($product['badge'])): ?>
                    <span class="badge"><?= e($product['badge']) ?></span>
                <?php endif; ?>
                <h3><?= e($product['name']) ?></h3>
                <p class="muted"><?= e($product['description']) ?></p>
                <p class="muted"><?= e(t('common.stock')) ?>: <?= (int) $product['stock'] ?></p>
                <p class="product-price"><?= e(currency((float) $product['price'])) ?></p>
                <form method="post" class="inline-form">
                    <input type="hidden" name="action" value="add_to_cart">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <button type="submit"><?= e(t('common.add_to_cart')) ?></button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if ($hasMoreProducts && $productLimit < 30): ?>
        <div class="load-more-row">
            <a class="btn btn-secondary" href="index.php?limit=<?= $nextLimit ?>">
                <?= e(t('common.view_more_products')) ?>
            </a>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../bootstrap.php';

$pageTitle = $pageTitle ?? t('brand.name');
$currentPage = $currentPage ?? '';
$flash = get_flash();
$user = current_user();
$cartCount = cart_count_for_current_user();

$navItems = [
    'home' => ['label' => t('nav.home'), 'href' => 'index.php'],
    'contact' => ['label' => t('nav.contact'), 'href' => 'contact.php'],
    'profile' => ['label' => t('nav.profile'), 'href' => 'profile.php'],
    'cart' => ['label' => t('nav.cart') . ($cartCount > 0 ? ' (' . $cartCount . ')' : ''), 'href' => 'cart.php'],
];

if (!$user) {
    $navItems['login'] = ['label' => t('nav.login'), 'href' => 'login.php'];
    $navItems['register'] = ['label' => t('nav.register'), 'href' => 'register.php'];
}

if ($user && is_staff()) {
    $navItems['admin'] = ['label' => is_admin() ? t('nav.admin') : t('nav.staff'), 'href' => 'admin.php'];
}

if ($user) {
    $navItems['logout'] = ['label' => t('nav.logout'), 'href' => 'logout.php'];
}
?>
<!DOCTYPE html>
<html lang="<?= e(current_locale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | <?= e(t('brand.name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="index.php">
                <span class="brand-mark">CJ</span>
                <span>
                    <strong><?= e(t('brand.name')) ?></strong>
                    <small><?= e(t('brand.tagline')) ?></small>
                </span>
            </a>

            <div class="nav-actions">
                <nav class="main-nav">
                    <?php foreach ($navItems as $key => $item): ?>
                        <a class="<?= $currentPage === $key ? 'active' : '' ?>" href="<?= htmlspecialchars($item['href']) ?>">
                            <?= htmlspecialchars($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <div class="locale-switcher" aria-label="Language switcher">
                    <a class="<?= current_locale() === 'en' ? 'active' : '' ?>" href="<?= e(locale_url('en')) ?>"><?= e(t('lang.en')) ?></a>
                    <a class="<?= current_locale() === 'vi' ? 'active' : '' ?>" href="<?= e(locale_url('vi')) ?>"><?= e(t('lang.vi')) ?></a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <?php if ($flash): ?>
                <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
        </div>

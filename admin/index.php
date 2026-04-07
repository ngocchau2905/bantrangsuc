<?php
require __DIR__ . '/bootstrap.php';
require_staff();

$pageTitle = t('page.admin');
$currentPage = 'admin';
$editProduct = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_product') {
        $errors = create_product($_POST);
        set_flash($errors ? 'error' : 'success', $errors ? implode(' ', $errors) : t('admin.create_success'));
        redirect('admin.php');
    }

    if ($action === 'update_product') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $errors = update_product($productId, $_POST);
        set_flash($errors ? 'error' : 'success', $errors ? implode(' ', $errors) : t('admin.update_success'));
        redirect('admin.php?edit=' . $productId);
    }

    if ($action === 'delete_product') {
        delete_product((int) ($_POST['product_id'] ?? 0));
        set_flash('success', t('admin.delete_success'));
        redirect('admin.php');
    }

    if ($action === 'update_user_role') {
        require_admin();
        $userId = (int) ($_POST['user_id'] ?? 0);
        $errors = update_user_role($userId, (string) ($_POST['role'] ?? 'user'));
        set_flash($errors ? 'error' : 'success', $errors ? implode(' ', $errors) : t('admin.role_success'));
        redirect('admin.php');
    }

    if ($action === 'update_order_status') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $errors = update_order_status($orderId, (string) ($_POST['status'] ?? 'pending'));
        set_flash($errors ? 'error' : 'success', $errors ? implode(' ', $errors) : t('admin.order_status_success'));
        redirect('admin.php');
    }
}

if (isset($_GET['edit'])) {
    $editProduct = find_product((int) $_GET['edit']);
}

$products = all_products();
$users = is_admin() ? all_users() : [];
$orders = all_orders();

require __DIR__ . '/includes/header.php';
?>

<section class="container">
    <div class="section-heading">
        <h1><?= is_admin() ? e(t('admin.dashboard')) : e(t('admin.staff_dashboard')) ?></h1>
        <p>
            <?= is_admin()
                ? e(t('admin.description_admin'))
                : e(t('admin.description_staff')) ?>
        </p>
    </div>

    <div class="grid-2 admin-layout">
        <div class="form-card">
            <h3><?= $editProduct ? e(t('admin.edit_product')) : e(t('admin.add_product')) ?></h3>
            <form method="post" action="admin.php<?= $editProduct ? '?edit=' . (int) $editProduct['id'] : '' ?>">
                <input type="hidden" name="action" value="<?= $editProduct ? 'update_product' : 'create_product' ?>">
                <?php if ($editProduct): ?>
                    <input type="hidden" name="product_id" value="<?= (int) $editProduct['id'] ?>">
                <?php endif; ?>
                <label>
                    <?= e(t('admin.product_name')) ?>
                    <input type="text" name="name" value="<?= e($editProduct['name'] ?? '') ?>" required>
                </label>
                <label>
                    <?= e(t('common.description')) ?>
                    <textarea name="description"><?= e($editProduct['description'] ?? '') ?></textarea>
                </label>
                <div class="form-grid">
                    <label>
                        <?= e(t('common.price')) ?>
                        <input type="number" step="0.01" min="0" name="price" value="<?= e(isset($editProduct['price']) ? (string) $editProduct['price'] : '') ?>" required>
                    </label>
                    <label>
                        <?= e(t('common.stock')) ?>
                        <input type="number" min="0" name="stock" value="<?= e(isset($editProduct['stock']) ? (string) $editProduct['stock'] : '') ?>" required>
                    </label>
                </div>
                <div class="form-grid">
                    <label>
                        <?= e(t('common.badge')) ?>
                        <input type="text" name="badge" value="<?= e($editProduct['badge'] ?? '') ?>" placeholder="<?= e(t('admin.badge_placeholder')) ?>">
                    </label>
                    <label>
                        <?= e(t('common.image_url')) ?>
                        <input type="text" name="image_url" value="<?= e($editProduct['image_url'] ?? '') ?>" placeholder="<?= e(t('admin.image_placeholder')) ?>">
                    </label>
                </div>
                <?php if ($editProduct): ?>
                    <div class="admin-image-preview">
                        <img class="admin-thumb" src="<?= e(product_image_url($editProduct)) ?>" alt="<?= e($editProduct['name']) ?>">
                    </div>
                <?php endif; ?>
                <div class="button-row">
                    <button type="submit"><?= $editProduct ? e(t('admin.save_product')) : e(t('admin.add_product_button')) ?></button>
                    <?php if ($editProduct): ?>
                        <a class="btn btn-secondary" href="admin.php"><?= e(t('common.cancel')) ?></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="form-card">
            <h3><?= e(t('admin.current_inventory')) ?></h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th><?= e(t('common.image')) ?></th>
                        <th><?= e(t('common.name')) ?></th>
                        <th><?= e(t('common.price')) ?></th>
                        <th><?= e(t('common.stock')) ?></th>
                        <th><?= e(t('common.action')) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img class="admin-thumb admin-thumb-small" src="<?= e(product_image_url($product)) ?>" alt="<?= e($product['name']) ?>"></td>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e(currency((float) $product['price'])) ?></td>
                            <td><?= (int) $product['stock'] ?></td>
                            <td class="table-actions">
                                <a class="table-link" href="admin.php?edit=<?= (int) $product['id'] ?>"><?= e(t('common.edit')) ?></a>
                                <form method="post">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                    <button type="submit" class="link-button"><?= e(t('common.delete')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="container section">
    <div class="form-card">
        <h3><?= e(t('admin.manage_orders')) ?></h3>
        <p class="muted"><?= e(t('admin.orders_description')) ?></p>
        <?php if (!$orders): ?>
            <p class="muted"><?= e(t('admin.no_orders')) ?></p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table orders-table">
                    <thead>
                    <tr>
                        <th><?= e(t('common.order_code')) ?></th>
                        <th><?= e(t('common.customer')) ?></th>
                        <th><?= e(t('common.products')) ?></th>
                        <th><?= e(t('common.total')) ?></th>
                        <th><?= e(t('common.status')) ?></th>
                        <th><?= e(t('common.order_date')) ?></th>
                        <th><?= e(t('common.action')) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <strong>#<?= (int) $order['id'] ?></strong>
                                <div class="muted small-text"><?= e($order['shipping_phone']) ?></div>
                            </td>
                            <td>
                                <strong><?= e($order['shipping_name']) ?></strong>
                                <div class="muted small-text"><?= e($order['shipping_email']) ?></div>
                                <div class="muted small-text"><?= e($order['shipping_address']) ?></div>
                            </td>
                            <td>
                                <div class="order-items-list">
                                    <?php foreach ($order['items'] as $item): ?>
                                        <div>
                                            <?= e($item['product_name']) ?>
                                            <span class="muted">x<?= (int) $item['quantity'] ?></span>
                                            <span class="muted"><?= e(currency((float) $item['line_total'])) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (!empty($order['notes'])): ?>
                                    <div class="muted small-text"><?= e(t('common.notes')) ?>: <?= e($order['notes']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e(currency((float) $order['total'])) ?></td>
                            <td>
                                <span class="status-badge status-<?= e($order['status']) ?>">
                                    <?= e(order_status_label((string) $order['status'])) ?>
                                </span>
                            </td>
                            <td><?= e(date('Y-m-d H:i', strtotime((string) $order['created_at']))) ?></td>
                            <td>
                                <form method="post" class="role-form">
                                    <input type="hidden" name="action" value="update_order_status">
                                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                    <select name="status">
                                        <?php foreach (order_statuses() as $status): ?>
                                            <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                <?= e(order_status_label($status)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit"><?= e(t('common.update')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (is_admin()): ?>
    <section class="container section">
        <div class="form-card">
            <h3><?= e(t('admin.user_roles')) ?></h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th><?= e(t('common.name')) ?></th>
                        <th><?= e(t('common.email')) ?></th>
                        <th><?= e(t('common.current_role')) ?></th>
                        <th><?= e(t('common.change_role')) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $managedUser): ?>
                        <tr>
                            <td><?= e($managedUser['first_name'] . ' ' . $managedUser['last_name']) ?></td>
                            <td><?= e($managedUser['email']) ?></td>
                            <td><?= e(role_label($managedUser['role'])) ?></td>
                            <td>
                                <form method="post" class="role-form">
                                    <input type="hidden" name="action" value="update_user_role">
                                    <input type="hidden" name="user_id" value="<?= (int) $managedUser['id'] ?>">
                                    <select name="role">
                                        <option value="user" <?= $managedUser['role'] === 'user' ? 'selected' : '' ?>><?= e(t('role.user')) ?></option>
                                        <option value="staff" <?= $managedUser['role'] === 'staff' ? 'selected' : '' ?>><?= e(t('role.staff')) ?></option>
                                        <option value="admin" <?= $managedUser['role'] === 'admin' ? 'selected' : '' ?>><?= e(t('role.admin')) ?></option>
                                    </select>
                                    <button type="submit"><?= e(t('common.save_role')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

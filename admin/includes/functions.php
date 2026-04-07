<?php

declare(strict_types=1);

function supported_locales(): array
{
    return ['en', 'vi'];
}

function set_locale(?string $locale): void
{
    if ($locale !== null && in_array($locale, supported_locales(), true)) {
        $_SESSION['locale'] = $locale;
    }
}

function current_locale(): string
{
    $locale = $_SESSION['locale'] ?? 'en';
    return in_array($locale, supported_locales(), true) ? $locale : 'en';
}

function translations(): array
{
    static $translations;

    if ($translations !== null) {
        return $translations;
    }

    $translations = [
        'en' => [
            'brand.name' => 'Crystal Jewellery',
            'brand.tagline' => 'Sales Management System',
            'nav.home' => 'Home',
            'nav.contact' => 'Contact',
            'nav.profile' => 'Profile',
            'nav.cart' => 'My Cart',
            'nav.login' => 'Login',
            'nav.register' => 'Register',
            'nav.admin' => 'Admin',
            'nav.staff' => 'Staff',
            'nav.logout' => 'Logout',
            'lang.en' => 'EN',
            'lang.vi' => 'VI',
            'page.home' => 'Home',
            'page.contact' => 'Contact',
            'page.login' => 'Login',
            'page.register' => 'Register',
            'page.profile' => 'Profile',
            'page.cart' => 'My Cart',
            'page.admin' => 'Admin',
            'common.stock' => 'Stock',
            'common.in_stock' => 'In stock',
            'common.items' => 'Items',
            'common.subtotal' => 'Subtotal',
            'common.shipping' => 'Shipping',
            'common.discount' => 'Discount',
            'common.total' => 'Total',
            'common.price' => 'Price',
            'common.name' => 'Name',
            'common.email' => 'Email',
            'common.phone' => 'Phone',
            'common.address' => 'Address',
            'common.joined' => 'Joined',
            'common.description' => 'Description',
            'common.subject' => 'Subject',
            'common.message' => 'Message',
            'common.full_name' => 'Full Name',
            'common.first_name' => 'First Name',
            'common.last_name' => 'Last Name',
            'common.email_address' => 'Email Address',
            'common.phone_number' => 'Phone Number',
            'common.password' => 'Password',
            'common.confirm_password' => 'Confirm Password',
            'common.role' => 'Role',
            'common.current_role' => 'Current Role',
            'common.change_role' => 'Change Role',
            'common.action' => 'Action',
            'common.image' => 'Image',
            'common.image_url' => 'Image URL',
            'common.badge' => 'Badge',
            'common.cancel' => 'Cancel',
            'common.save_changes' => 'Save Changes',
            'common.save_role' => 'Save Role',
            'common.send_message' => 'Send Message',
            'common.update' => 'Update',
            'common.remove' => 'Remove',
            'common.edit' => 'Edit',
            'common.delete' => 'Delete',
            'common.confirm_order' => 'Confirm Order',
            'common.place_order' => 'Place Order',
            'common.browse_products' => 'Browse Products',
            'common.add_to_cart' => 'Add to Cart',
            'common.view_more_products' => 'View More Products',
            'common.open_dashboard' => 'Open Dashboard',
            'common.open_profile' => 'Open My Profile',
            'common.create_account' => 'Create Account',
            'common.staff_login' => 'Staff / Admin Login',
            'common.customer' => 'Customer',
            'common.status' => 'Status',
            'common.order_code' => 'Order Code',
            'common.order_date' => 'Order Date',
            'common.quantity' => 'Quantity',
            'common.notes' => 'Notes',
            'common.products' => 'Products',
            'footer.about' => 'Elegant jewellery collections with a streamlined sales management experience.',
            'footer.hours' => 'Store Hours',
            'footer.hours.week' => 'Mon - Sat: 9:00 AM - 8:00 PM',
            'footer.hours.weekend' => 'Sun: 10:00 AM - 6:00 PM',
            'footer.contact' => 'Contact',
            'home.tag' => 'Luxury retail dashboard',
            'home.title' => 'Crystal Jewellery crafted for timeless elegance.',
            'home.description' => 'Manage jewellery sales with customer accounts, product inventory, persistent carts, and an administrator dashboard in one streamlined PHP and MySQL system.',
            'home.metric.products' => 'Products ready to manage',
            'home.metric.mysql' => 'Real user and product data',
            'home.metric.admin' => 'Inventory control and updates',
            'home.featured_services' => 'Featured Services',
            'home.snapshot.title' => 'Store Snapshot',
            'home.snapshot.body' => 'Track accounts, update profiles, manage inventory, and keep each customer cart saved in the database.',
            'home.features.title' => 'Built Features',
            'home.features.item1' => 'Real register and login flow',
            'home.features.item2' => 'Persistent profile and cart storage',
            'home.features.item3' => 'Admin product management',
            'home.system.title' => 'System Features',
            'home.system.body' => 'The project now includes backend flows for accounts, cart records, and product administration.',
            'home.auth.title' => 'Authentication',
            'home.auth.body' => 'Users, staff, and administrators sign in from the same login form and are redirected by role.',
            'home.cart.title' => 'Persistent Cart',
            'home.cart.body' => 'Each signed-in user has a database-backed cart with quantity updates, remove actions, and totals.',
            'home.admin.title' => 'Product Admin',
            'home.admin.body' => 'Staff manage products, while administrators also manage account permissions.',
            'home.collection.title' => 'Featured Collection',
            'home.collection.body' => 'Products are now loaded from MySQL and can be added directly to the cart.',
            'cart.heading' => 'My Cart',
            'cart.description' => 'Review selected jewellery pieces and update quantities before checkout.',
            'cart.empty_title' => 'Your cart is empty',
            'cart.empty_body' => 'Browse the home page and add products to start an order.',
            'cart.summary' => 'Order Summary',
            'cart.checkout_note' => 'Your profile information will be used as the shipping information for this order.',
            'contact.heading' => 'Contact Crystal Jewellery',
            'contact.description' => 'Reach the store for product inquiries, order support, or collaboration requests.',
            'contact.send_title' => 'Send a Message',
            'contact.subject_placeholder' => 'Order support, product question...',
            'contact.message_placeholder' => 'Write your message',
            'contact.store_info' => 'Store Information',
            'contact.customer_care' => 'Customer Care',
            'contact.care1' => 'Product consultation and sizing support',
            'contact.care2' => 'Order tracking and payment assistance',
            'contact.care3' => 'Warranty and jewellery care guidance',
            'login.heading' => 'Login to Your Account',
            'login.description' => 'Users access shopping features, while staff and admin are redirected to the management dashboard after login.',
            'login.member' => 'Member Login',
            'login.password_placeholder' => 'Enter password',
            'login.show' => 'Show',
            'login.hide' => 'Hide',
            'login.show_aria' => 'Show password',
            'login.hide_aria' => 'Hide password',
            'login.access_title' => 'Role-Based Access',
            'login.access1' => 'User login goes to profile and cart pages.',
            'login.access2' => 'Staff login goes to the product management dashboard.',
            'login.access3' => 'Admin login goes to the full administration dashboard.',
            'login.demo' => 'Demo Accounts',
            'register.heading' => 'Create a New Account',
            'register.description' => 'Register to shop, track your cart, and manage your Crystal Jewellery profile.',
            'register.submit' => 'Register Account',
            'register.address_placeholder' => 'Your shipping address',
            'profile.heading' => 'My Profile',
            'profile.description' => 'Manage your personal information, delivery details, and account status.',
            'profile.customer' => 'Customer Profile',
            'profile.update' => 'Update Information',
            'admin.dashboard' => 'Administration Dashboard',
            'admin.staff_dashboard' => 'Staff Dashboard',
            'admin.description_admin' => 'Manage products and assign permissions for users, staff, and administrators.',
            'admin.description_staff' => 'Manage jewellery products stored in MySQL.',
            'admin.edit_product' => 'Edit Product',
            'admin.add_product' => 'Add Product',
            'admin.product_name' => 'Product Name',
            'admin.badge_placeholder' => 'Best Seller',
            'admin.image_placeholder' => 'Optional image URL',
            'admin.save_product' => 'Save Product',
            'admin.add_product_button' => 'Add Product',
            'admin.current_inventory' => 'Current Inventory',
            'admin.user_roles' => 'User Role Management',
            'admin.manage_orders' => 'Manage Orders',
            'admin.orders_description' => 'Review customer orders, inspect shipping details, and update fulfilment status.',
            'admin.no_orders' => 'No orders have been placed yet.',
            'admin.create_success' => 'Product created successfully.',
            'admin.update_success' => 'Product updated successfully.',
            'admin.delete_success' => 'Product deleted successfully.',
            'admin.role_success' => 'User role updated successfully.',
            'admin.order_status_success' => 'Order status updated successfully.',
            'order.status.pending' => 'Pending',
            'order.status.processing' => 'Processing',
            'order.status.completed' => 'Completed',
            'order.status.cancelled' => 'Cancelled',
            'role.admin' => 'Administrator',
            'role.staff' => 'Staff',
            'role.user' => 'User',
            'flash.staff_required' => 'Staff or administrator access is required.',
            'flash.login_required' => 'Please login to continue.',
            'flash.admin_required' => 'Administrator access is required.',
            'flash.required_fields' => 'All required fields must be completed.',
            'flash.invalid_email' => 'Email address is invalid.',
            'flash.password_mismatch' => 'Password confirmation does not match.',
            'flash.password_length' => 'Password must be at least 6 characters.',
            'flash.email_registered' => 'This email is already registered.',
            'flash.name_required' => 'First name and last name are required.',
            'flash.email_used' => 'Email address is already used by another account.',
            'flash.product_name_required' => 'Product name is required.',
            'flash.product_price_invalid' => 'Product price must be a valid number.',
            'flash.product_stock_invalid' => 'Product stock must be zero or greater.',
            'flash.invalid_role' => 'Invalid role selected.',
            'flash.add_to_cart_success' => 'Product added to cart.',
            'flash.add_to_cart_error' => 'Product is unavailable or out of stock.',
            'flash.cart_updated' => 'Cart updated.',
            'flash.cart_removed' => 'Item removed from cart.',
            'flash.cart_empty' => 'Your cart is empty.',
            'flash.order_created' => 'Order placed successfully.',
            'flash.order_failed' => 'Unable to place the order. Please review stock and shipping information.',
            'flash.invalid_order_status' => 'Invalid order status selected.',
            'flash.contact_received' => 'Your message has been received. We will contact you soon.',
            'flash.login_success' => 'Login successful.',
            'flash.login_error' => 'Invalid email or password.',
            'flash.register_success' => 'Account created successfully.',
            'flash.profile_updated' => 'Profile updated successfully.',
            'flash.logout' => 'You have been logged out.',
        ],
        'vi' => [
            'brand.name' => 'Crystal Jewellery',
            'brand.tagline' => 'He thong quan ly ban hang',
            'nav.home' => 'Trang chu',
            'nav.contact' => 'Lien he',
            'nav.profile' => 'Ho so',
            'nav.cart' => 'Gio hang',
            'nav.login' => 'Dang nhap',
            'nav.register' => 'Dang ky',
            'nav.admin' => 'Quan tri',
            'nav.staff' => 'Nhan vien',
            'nav.logout' => 'Dang xuat',
            'lang.en' => 'EN',
            'lang.vi' => 'VI',
            'page.home' => 'Trang chu',
            'page.contact' => 'Lien he',
            'page.login' => 'Dang nhap',
            'page.register' => 'Dang ky',
            'page.profile' => 'Ho so',
            'page.cart' => 'Gio hang',
            'page.admin' => 'Quan tri',
            'common.stock' => 'Ton kho',
            'common.in_stock' => 'Con hang',
            'common.items' => 'San pham',
            'common.subtotal' => 'Tam tinh',
            'common.shipping' => 'Phi van chuyen',
            'common.discount' => 'Giam gia',
            'common.total' => 'Tong cong',
            'common.price' => 'Gia',
            'common.name' => 'Ten',
            'common.email' => 'Email',
            'common.phone' => 'So dien thoai',
            'common.address' => 'Dia chi',
            'common.joined' => 'Ngay tham gia',
            'common.description' => 'Mo ta',
            'common.subject' => 'Chu de',
            'common.message' => 'Noi dung',
            'common.full_name' => 'Ho va ten',
            'common.first_name' => 'Ten',
            'common.last_name' => 'Ho',
            'common.email_address' => 'Dia chi email',
            'common.phone_number' => 'So dien thoai',
            'common.password' => 'Mat khau',
            'common.confirm_password' => 'Xac nhan mat khau',
            'common.role' => 'Vai tro',
            'common.current_role' => 'Vai tro hien tai',
            'common.change_role' => 'Doi vai tro',
            'common.action' => 'Thao tac',
            'common.image' => 'Hinh anh',
            'common.image_url' => 'Duong dan anh',
            'common.badge' => 'Nhan',
            'common.cancel' => 'Huy',
            'common.save_changes' => 'Luu thay doi',
            'common.save_role' => 'Luu vai tro',
            'common.send_message' => 'Gui tin nhan',
            'common.update' => 'Cap nhat',
            'common.remove' => 'Xoa',
            'common.edit' => 'Sua',
            'common.delete' => 'Xoa',
            'common.confirm_order' => 'Xac nhan don hang',
            'common.place_order' => 'Dat hang',
            'common.browse_products' => 'Xem san pham',
            'common.add_to_cart' => 'Them vao gio',
            'common.view_more_products' => 'Xem them san pham',
            'common.open_dashboard' => 'Mo bang dieu khien',
            'common.open_profile' => 'Mo ho so cua toi',
            'common.create_account' => 'Tao tai khoan',
            'common.staff_login' => 'Dang nhap nhan vien / quan tri',
            'common.customer' => 'Khach hang',
            'common.status' => 'Trang thai',
            'common.order_code' => 'Ma don',
            'common.order_date' => 'Ngay dat',
            'common.quantity' => 'So luong',
            'common.notes' => 'Ghi chu',
            'common.products' => 'San pham',
            'footer.about' => 'Bo suu tap trang suc cao cap di kem trai nghiem quan ly ban hang gon gang.',
            'footer.hours' => 'Gio mo cua',
            'footer.hours.week' => 'Thu 2 - Thu 7: 9:00 - 20:00',
            'footer.hours.weekend' => 'Chu nhat: 10:00 - 18:00',
            'footer.contact' => 'Lien he',
            'home.tag' => 'Bang dieu khien ban le cao cap',
            'home.title' => 'Crystal Jewellery cho ve dep vuot thoi gian.',
            'home.description' => 'Quan ly ban hang trang suc voi tai khoan khach hang, ton kho san pham, gio hang luu ben vung va bang dieu khien quan tri trong mot he thong PHP va MySQL thong nhat.',
            'home.metric.products' => 'San pham san sang quan ly',
            'home.metric.mysql' => 'Du lieu nguoi dung va san pham thuc',
            'home.metric.admin' => 'Kiem soat ton kho va cap nhat',
            'home.featured_services' => 'Dich vu noi bat',
            'home.snapshot.title' => 'Tong quan cua hang',
            'home.snapshot.body' => 'Theo doi tai khoan, cap nhat ho so, quan ly ton kho va luu gio hang cua moi khach trong co so du lieu.',
            'home.features.title' => 'Tinh nang da co',
            'home.features.item1' => 'Quy trinh dang ky va dang nhap thuc',
            'home.features.item2' => 'Luu tru ho so va gio hang ben vung',
            'home.features.item3' => 'Quan ly san pham cho admin',
            'home.system.title' => 'Tinh nang he thong',
            'home.system.body' => 'Du an hien co day du luong xu ly tai khoan, gio hang va quan tri san pham.',
            'home.auth.title' => 'Xac thuc',
            'home.auth.body' => 'Nguoi dung, nhan vien va quan tri dang nhap tu cung mot form va duoc dieu huong theo vai tro.',
            'home.cart.title' => 'Gio hang luu ben vung',
            'home.cart.body' => 'Moi nguoi dung dang nhap deu co gio hang luu trong co so du lieu voi cap nhat so luong, xoa san pham va tinh tong.',
            'home.admin.title' => 'Quan tri san pham',
            'home.admin.body' => 'Nhan vien quan ly san pham, con quan tri vien co them quyen quan ly vai tro tai khoan.',
            'home.collection.title' => 'Bo suu tap noi bat',
            'home.collection.body' => 'San pham duoc tai tu MySQL va co the them truc tiep vao gio hang.',
            'cart.heading' => 'Gio hang cua toi',
            'cart.description' => 'Xem lai trang suc da chon va cap nhat so luong truoc khi dat hang.',
            'cart.empty_title' => 'Gio hang dang trong',
            'cart.empty_body' => 'Hay quay ve trang chu va them san pham de bat dau don hang.',
            'cart.summary' => 'Tom tat don hang',
            'cart.checkout_note' => 'Thong tin trong ho so cua ban se duoc dung lam thong tin giao hang cho don nay.',
            'contact.heading' => 'Lien he Crystal Jewellery',
            'contact.description' => 'Lien he cua hang de hoi ve san pham, ho tro don hang hoac hop tac.',
            'contact.send_title' => 'Gui tin nhan',
            'contact.subject_placeholder' => 'Ho tro don hang, hoi ve san pham...',
            'contact.message_placeholder' => 'Nhap noi dung cua ban',
            'contact.store_info' => 'Thong tin cua hang',
            'contact.customer_care' => 'Cham soc khach hang',
            'contact.care1' => 'Tu van san pham va kich thuoc',
            'contact.care2' => 'Ho tro theo doi don hang va thanh toan',
            'contact.care3' => 'Huong dan bao hanh va bao quan trang suc',
            'login.heading' => 'Dang nhap tai khoan',
            'login.description' => 'Nguoi dung truy cap tinh nang mua hang, con nhan vien va quan tri se duoc chuyen den bang quan ly sau khi dang nhap.',
            'login.member' => 'Dang nhap thanh vien',
            'login.password_placeholder' => 'Nhap mat khau',
            'login.show' => 'Hien',
            'login.hide' => 'An',
            'login.show_aria' => 'Hien mat khau',
            'login.hide_aria' => 'An mat khau',
            'login.access_title' => 'Phan quyen truy cap',
            'login.access1' => 'Tai khoan nguoi dung vao trang ho so va gio hang.',
            'login.access2' => 'Tai khoan nhan vien vao bang quan ly san pham.',
            'login.access3' => 'Tai khoan quan tri vao bang dieu khien day du.',
            'login.demo' => 'Tai khoan mau',
            'register.heading' => 'Tao tai khoan moi',
            'register.description' => 'Dang ky de mua sam, theo doi gio hang va quan ly ho so Crystal Jewellery.',
            'register.submit' => 'Dang ky tai khoan',
            'register.address_placeholder' => 'Dia chi giao hang cua ban',
            'profile.heading' => 'Ho so cua toi',
            'profile.description' => 'Quan ly thong tin ca nhan, dia chi giao hang va trang thai tai khoan.',
            'profile.customer' => 'Ho so khach hang',
            'profile.update' => 'Cap nhat thong tin',
            'admin.dashboard' => 'Bang dieu khien quan tri',
            'admin.staff_dashboard' => 'Bang dieu khien nhan vien',
            'admin.description_admin' => 'Quan ly san pham va phan quyen cho nguoi dung, nhan vien va quan tri vien.',
            'admin.description_staff' => 'Quan ly san pham trang suc duoc luu trong MySQL.',
            'admin.edit_product' => 'Sua san pham',
            'admin.add_product' => 'Them san pham',
            'admin.product_name' => 'Ten san pham',
            'admin.badge_placeholder' => 'Ban chay',
            'admin.image_placeholder' => 'Duong dan anh tuy chon',
            'admin.save_product' => 'Luu san pham',
            'admin.add_product_button' => 'Them san pham',
            'admin.current_inventory' => 'Ton kho hien tai',
            'admin.user_roles' => 'Quan ly vai tro nguoi dung',
            'admin.manage_orders' => 'Quan ly don hang',
            'admin.orders_description' => 'Xem don hang cua khach, thong tin giao hang va cap nhat trang thai xu ly.',
            'admin.no_orders' => 'Chua co don hang nao duoc tao.',
            'admin.create_success' => 'Tao san pham thanh cong.',
            'admin.update_success' => 'Cap nhat san pham thanh cong.',
            'admin.delete_success' => 'Xoa san pham thanh cong.',
            'admin.role_success' => 'Cap nhat vai tro thanh cong.',
            'admin.order_status_success' => 'Cap nhat trang thai don hang thanh cong.',
            'order.status.pending' => 'Cho xu ly',
            'order.status.processing' => 'Dang xu ly',
            'order.status.completed' => 'Hoan thanh',
            'order.status.cancelled' => 'Da huy',
            'role.admin' => 'Quan tri vien',
            'role.staff' => 'Nhan vien',
            'role.user' => 'Nguoi dung',
            'flash.staff_required' => 'Can quyen nhan vien hoac quan tri vien.',
            'flash.login_required' => 'Vui long dang nhap de tiep tuc.',
            'flash.admin_required' => 'Can quyen quan tri vien.',
            'flash.required_fields' => 'Vui long dien day du cac truong bat buoc.',
            'flash.invalid_email' => 'Dia chi email khong hop le.',
            'flash.password_mismatch' => 'Xac nhan mat khau khong khop.',
            'flash.password_length' => 'Mat khau phai co it nhat 6 ky tu.',
            'flash.email_registered' => 'Email nay da duoc dang ky.',
            'flash.name_required' => 'Ten va ho la bat buoc.',
            'flash.email_used' => 'Dia chi email da duoc tai khoan khac su dung.',
            'flash.product_name_required' => 'Ten san pham la bat buoc.',
            'flash.product_price_invalid' => 'Gia san pham phai la mot so hop le.',
            'flash.product_stock_invalid' => 'Ton kho phai lon hon hoac bang 0.',
            'flash.invalid_role' => 'Vai tro duoc chon khong hop le.',
            'flash.add_to_cart_success' => 'Da them san pham vao gio hang.',
            'flash.add_to_cart_error' => 'San pham khong kha dung hoac da het hang.',
            'flash.cart_updated' => 'Da cap nhat gio hang.',
            'flash.cart_removed' => 'Da xoa san pham khoi gio hang.',
            'flash.cart_empty' => 'Gio hang dang trong.',
            'flash.order_created' => 'Dat hang thanh cong.',
            'flash.order_failed' => 'Khong the tao don hang. Vui long kiem tra ton kho va thong tin giao hang.',
            'flash.invalid_order_status' => 'Trang thai don hang khong hop le.',
            'flash.contact_received' => 'Da nhan tin nhan cua ban. Chung toi se lien he som.',
            'flash.login_success' => 'Dang nhap thanh cong.',
            'flash.login_error' => 'Email hoac mat khau khong dung.',
            'flash.register_success' => 'Tao tai khoan thanh cong.',
            'flash.profile_updated' => 'Cap nhat ho so thanh cong.',
            'flash.logout' => 'Ban da dang xuat.',
        ],
    ];

    return $translations;
}

function t(string $key, array $replace = []): string
{
    $dictionary = translations();
    $locale = current_locale();
    $text = $dictionary[$locale][$key] ?? $dictionary['en'][$key] ?? $key;

    foreach ($replace as $name => $value) {
        $text = str_replace(':' . $name, (string) $value, $text);
    }

    return $text;
}

function locale_url(string $locale): string
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: 'index.php';
    $query = $_GET;
    $query['lang'] = $locale;
    $queryString = http_build_query($query);

    return $path . ($queryString !== '' ? '?' . $queryString : '');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function current_user(): ?array
{
    if (array_key_exists('__current_user_cache', $GLOBALS)) {
        return $GLOBALS['__current_user_cache'];
    }

    if (empty($_SESSION['user_id'])) {
        $GLOBALS['__current_user_cache'] = null;
        return null;
    }

    $statement = db()->prepare('SELECT id, first_name, last_name, email, phone, address, role, created_at FROM users WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $_SESSION['user_id']]);
    $record = $statement->fetch();

    $GLOBALS['__current_user_cache'] = $record ?: null;
    return $GLOBALS['__current_user_cache'];
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

function is_staff(): bool
{
    $user = current_user();
    return $user !== null && in_array($user['role'], ['staff', 'admin'], true);
}

function require_staff(): void
{
    require_login();

    if (!is_staff()) {
        set_flash('error', t('flash.staff_required'));
        redirect('index.php');
    }
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', t('flash.login_required'));
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        set_flash('error', t('flash.admin_required'));
        redirect('index.php');
    }
}

function role_label(string $role): string
{
    return match ($role) {
        'admin' => t('role.admin'),
        'staff' => t('role.staff'),
        default => t('role.user'),
    };
}

function role_home_path(?array $user = null): string
{
    $user ??= current_user();

    if (!$user) {
        return 'login.php';
    }

    if (in_array($user['role'], ['staff', 'admin'], true)) {
        return 'admin.php';
    }

    return 'profile.php';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function find_user_by_email(string $email): ?array
{
    $statement = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    return $user ?: null;
}

function register_user(array $data): array
{
    $errors = [];

    foreach (['first_name', 'last_name', 'email', 'phone', 'password', 'confirm_password'] as $field) {
        if (trim((string) ($data[$field] ?? '')) === '') {
            $errors[] = t('flash.required_fields');
            break;
        }
    }

    if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $errors[] = t('flash.invalid_email');
    }

    if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
        $errors[] = t('flash.password_mismatch');
    }

    if (strlen((string) ($data['password'] ?? '')) < 6) {
        $errors[] = t('flash.password_length');
    }

    if (find_user_by_email(trim((string) ($data['email'] ?? '')))) {
        $errors[] = t('flash.email_registered');
    }

    if ($errors) {
        return $errors;
    }

    $statement = db()->prepare(
        'INSERT INTO users (first_name, last_name, email, phone, password_hash, address, role) 
         VALUES (:first_name, :last_name, :email, :phone, :password_hash, :address, :role)'
    );

    $statement->execute([
        'first_name' => trim((string) $data['first_name']),
        'last_name' => trim((string) $data['last_name']),
        'email' => trim((string) $data['email']),
        'phone' => trim((string) $data['phone']),
        'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
        'address' => trim((string) ($data['address'] ?? '')),
        'role' => 'user',
    ]);

    return [];
}

function attempt_login(string $email, string $password): bool
{
    $user = find_user_by_email(trim($email));

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['user_id'] = (int) $user['id'];
    current_user_refresh();
    return true;
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
    current_user_refresh();
}

function update_profile(int $userId, array $data): array
{
    $errors = [];

    if (trim((string) ($data['first_name'] ?? '')) === '' || trim((string) ($data['last_name'] ?? '')) === '') {
        $errors[] = t('flash.name_required');
    }

    if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $errors[] = t('flash.invalid_email');
    }

    $existing = find_user_by_email(trim((string) ($data['email'] ?? '')));
    if ($existing && (int) $existing['id'] !== $userId) {
        $errors[] = t('flash.email_used');
    }

    if ($errors) {
        return $errors;
    }

    $statement = db()->prepare(
        'UPDATE users
         SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, address = :address
         WHERE id = :id'
    );

    $statement->execute([
        'id' => $userId,
        'first_name' => trim((string) $data['first_name']),
        'last_name' => trim((string) $data['last_name']),
        'email' => trim((string) $data['email']),
        'phone' => trim((string) ($data['phone'] ?? '')),
        'address' => trim((string) ($data['address'] ?? '')),
    ]);

    return [];
}

function all_products(): array
{
    $statement = db()->query('SELECT * FROM products ORDER BY created_at DESC, id DESC');
    return $statement->fetchAll();
}

function featured_products(int $limit = 6): array
{
    $statement = db()->prepare('SELECT * FROM products ORDER BY id DESC LIMIT :limit');
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

function find_product(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $product = $statement->fetch();

    return $product ?: null;
}

function create_product(array $data): array
{
    $errors = validate_product($data);

    if ($errors) {
        return $errors;
    }

    $statement = db()->prepare(
        'INSERT INTO products (name, description, price, stock, image_url, badge)
         VALUES (:name, :description, :price, :stock, :image_url, :badge)'
    );
    $statement->execute([
        'name' => trim((string) $data['name']),
        'description' => trim((string) ($data['description'] ?? '')),
        'price' => (float) $data['price'],
        'stock' => max(0, (int) $data['stock']),
        'image_url' => trim((string) ($data['image_url'] ?? '')),
        'badge' => trim((string) ($data['badge'] ?? '')),
    ]);

    return [];
}

function update_product(int $id, array $data): array
{
    $errors = validate_product($data);

    if ($errors) {
        return $errors;
    }

    $statement = db()->prepare(
        'UPDATE products
         SET name = :name, description = :description, price = :price, stock = :stock, image_url = :image_url, badge = :badge
         WHERE id = :id'
    );
    $statement->execute([
        'id' => $id,
        'name' => trim((string) $data['name']),
        'description' => trim((string) ($data['description'] ?? '')),
        'price' => (float) $data['price'],
        'stock' => max(0, (int) $data['stock']),
        'image_url' => trim((string) ($data['image_url'] ?? '')),
        'badge' => trim((string) ($data['badge'] ?? '')),
    ]);

    return [];
}

function delete_product(int $id): void
{
    $statement = db()->prepare('DELETE FROM products WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function validate_product(array $data): array
{
    $errors = [];

    if (trim((string) ($data['name'] ?? '')) === '') {
        $errors[] = t('flash.product_name_required');
    }

    if (!is_numeric($data['price'] ?? null) || (float) $data['price'] < 0) {
        $errors[] = t('flash.product_price_invalid');
    }

    if (!is_numeric($data['stock'] ?? null) || (int) $data['stock'] < 0) {
        $errors[] = t('flash.product_stock_invalid');
    }

    return $errors;
}

function cart_items(int $userId): array
{
    $statement = db()->prepare(
        'SELECT ci.id AS cart_item_id, ci.quantity, p.id, p.name, p.description, p.price, p.stock, p.image_url, p.badge
         FROM cart_items ci
         INNER JOIN products p ON p.id = ci.product_id
         WHERE ci.user_id = :user_id
         ORDER BY ci.id DESC'
    );
    $statement->execute(['user_id' => $userId]);
    return $statement->fetchAll();
}

function cart_summary(int $userId): array
{
    $items = cart_items($userId);
    $subtotal = 0.0;
    $count = 0;

    foreach ($items as &$item) {
        $item['line_total'] = (float) $item['price'] * (int) $item['quantity'];
        $subtotal += $item['line_total'];
        $count += (int) $item['quantity'];
    }
    unset($item);

    return [
        'items' => $items,
        'count' => $count,
        'subtotal' => $subtotal,
        'shipping' => $subtotal > 0 ? 0.0 : 0.0,
        'discount' => $subtotal >= 5000 ? 200.0 : 0.0,
        'total' => max(0, $subtotal - ($subtotal >= 5000 ? 200.0 : 0.0)),
    ];
}

function add_to_cart(int $userId, int $productId, int $quantity = 1): bool
{
    $product = find_product($productId);
    if (!$product || (int) $product['stock'] < 1) {
        return false;
    }

    $statement = db()->prepare('SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id LIMIT 1');
    $statement->execute([
        'user_id' => $userId,
        'product_id' => $productId,
    ]);
    $existing = $statement->fetch();

    if ($existing) {
        $newQuantity = min((int) $product['stock'], (int) $existing['quantity'] + $quantity);
        $update = db()->prepare('UPDATE cart_items SET quantity = :quantity WHERE id = :id');
        $update->execute([
            'quantity' => $newQuantity,
            'id' => $existing['id'],
        ]);
    } else {
        $insert = db()->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)');
        $insert->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => min((int) $product['stock'], max(1, $quantity)),
        ]);
    }

    return true;
}

function update_cart_item(int $userId, int $cartItemId, int $quantity): void
{
    if ($quantity <= 0) {
        remove_cart_item($userId, $cartItemId);
        return;
    }

    $statement = db()->prepare(
        'UPDATE cart_items ci
         INNER JOIN products p ON p.id = ci.product_id
         SET ci.quantity = LEAST(:quantity, p.stock)
         WHERE ci.id = :id AND ci.user_id = :user_id'
    );
    $statement->execute([
        'id' => $cartItemId,
        'user_id' => $userId,
        'quantity' => $quantity,
    ]);
}

function remove_cart_item(int $userId, int $cartItemId): void
{
    $statement = db()->prepare('DELETE FROM cart_items WHERE id = :id AND user_id = :user_id');
    $statement->execute([
        'id' => $cartItemId,
        'user_id' => $userId,
    ]);
}

function cart_count_for_current_user(): int
{
    $user = current_user();
    if (!$user) {
        return 0;
    }

    $statement = db()->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = :user_id');
    $statement->execute(['user_id' => $user['id']]);
    return (int) $statement->fetchColumn();
}

function order_statuses(): array
{
    return ['pending', 'processing', 'completed', 'cancelled'];
}

function order_status_label(string $status): string
{
    return t('order.status.' . $status);
}

function place_order_from_cart(int $userId, ?string $notes = null): bool
{
    $user = current_user();
    if (!$user || (int) $user['id'] !== $userId) {
        return false;
    }

    $summary = cart_summary($userId);
    if (!$summary['items']) {
        return false;
    }

    $shippingName = trim($user['first_name'] . ' ' . $user['last_name']);
    $shippingEmail = trim((string) $user['email']);
    $shippingPhone = trim((string) $user['phone']);
    $shippingAddress = trim((string) ($user['address'] ?? ''));

    if ($shippingName === '' || $shippingEmail === '' || $shippingPhone === '' || $shippingAddress === '') {
        return false;
    }

    $pdo = db();

    try {
        $pdo->beginTransaction();

        $productStatement = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = :id LIMIT 1 FOR UPDATE');
        $updateStockStatement = $pdo->prepare('UPDATE products SET stock = stock - :quantity WHERE id = :id AND stock >= :quantity');
        $createOrderStatement = $pdo->prepare(
            'INSERT INTO orders (user_id, status, item_count, subtotal, shipping, discount, total, shipping_name, shipping_email, shipping_phone, shipping_address, notes)
             VALUES (:user_id, :status, :item_count, :subtotal, :shipping, :discount, :total, :shipping_name, :shipping_email, :shipping_phone, :shipping_address, :notes)'
        );
        $createOrderItemStatement = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, line_total)
             VALUES (:order_id, :product_id, :product_name, :product_price, :quantity, :line_total)'
        );

        foreach ($summary['items'] as $item) {
            $productStatement->execute(['id' => $item['id']]);
            $product = $productStatement->fetch();

            if (!$product || (int) $product['stock'] < (int) $item['quantity']) {
                $pdo->rollBack();
                return false;
            }
        }

        $createOrderStatement->execute([
            'user_id' => $userId,
            'status' => 'pending',
            'item_count' => $summary['count'],
            'subtotal' => $summary['subtotal'],
            'shipping' => $summary['shipping'],
            'discount' => $summary['discount'],
            'total' => $summary['total'],
            'shipping_name' => $shippingName,
            'shipping_email' => $shippingEmail,
            'shipping_phone' => $shippingPhone,
            'shipping_address' => $shippingAddress,
            'notes' => trim((string) $notes),
        ]);

        $orderId = (int) $pdo->lastInsertId();

        foreach ($summary['items'] as $item) {
            $updateStockStatement->execute([
                'id' => $item['id'],
                'quantity' => (int) $item['quantity'],
            ]);

            if ($updateStockStatement->rowCount() < 1) {
                $pdo->rollBack();
                return false;
            }

            $createOrderItemStatement->execute([
                'order_id' => $orderId,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => (int) $item['quantity'],
                'line_total' => $item['line_total'],
            ]);
        }

        $clearCartStatement = $pdo->prepare('DELETE FROM cart_items WHERE user_id = :user_id');
        $clearCartStatement->execute(['user_id' => $userId]);

        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return false;
    }
}

function all_orders(): array
{
    $statement = db()->query(
        'SELECT
            o.*,
            u.first_name,
            u.last_name,
            u.email AS user_email
         FROM orders o
         INNER JOIN users u ON u.id = o.user_id
         ORDER BY o.created_at DESC, o.id DESC'
    );
    $orders = $statement->fetchAll();

    if (!$orders) {
        return [];
    }

    $orderIds = array_map(static fn (array $order): int => (int) $order['id'], $orders);
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $itemStatement = db()->prepare(
        "SELECT order_id, product_name, product_price, quantity, line_total
         FROM order_items
         WHERE order_id IN ($placeholders)
         ORDER BY id ASC"
    );
    $itemStatement->execute($orderIds);

    $itemsByOrder = [];
    foreach ($itemStatement->fetchAll() as $item) {
        $itemsByOrder[(int) $item['order_id']][] = $item;
    }

    foreach ($orders as &$order) {
        $order['items'] = $itemsByOrder[(int) $order['id']] ?? [];
    }
    unset($order);

    return $orders;
}

function update_order_status(int $orderId, string $status): array
{
    if (!in_array($status, order_statuses(), true)) {
        return [t('flash.invalid_order_status')];
    }

    $statement = db()->prepare('UPDATE orders SET status = :status WHERE id = :id');
    $statement->execute([
        'id' => $orderId,
        'status' => $status,
    ]);

    return [];
}

function currency(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function product_image_url(array $product): string
{
    $imageUrl = trim((string) ($product['image_url'] ?? ''));

    if ($imageUrl !== '') {
        return normalize_product_image_url($imageUrl);
    }

    $name = trim((string) ($product['name'] ?? 'Crystal Jewellery'));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 420">'
        . '<defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1">'
        . '<stop stop-color="#f6eadb"/><stop offset="1" stop-color="#d6b38a"/>'
        . '</linearGradient></defs>'
        . '<rect width="640" height="420" fill="url(#g)"/>'
        . '<circle cx="505" cy="108" r="70" fill="rgba(255,255,255,0.35)"/>'
        . '<circle cx="142" cy="314" r="92" fill="rgba(255,255,255,0.22)"/>'
        . '<text x="50%" y="47%" dominant-baseline="middle" text-anchor="middle"'
        . ' font-family="Georgia, serif" font-size="42" fill="#6f4726">Crystal Jewellery</text>'
        . '<text x="50%" y="61%" dominant-baseline="middle" text-anchor="middle"'
        . ' font-family="Arial, sans-serif" font-size="24" fill="#8b6643">' . e($name) . '</text>'
        . '</svg>';

    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function normalize_product_image_url(string $imageUrl): string
{
    $googleDriveId = google_drive_file_id($imageUrl);

    if ($googleDriveId !== null) {
        return 'https://drive.google.com/thumbnail?id=' . rawurlencode($googleDriveId) . '&sz=w1200';
    }

    return $imageUrl;
}

function google_drive_file_id(string $url): ?string
{
    if (preg_match('~drive\.google\.com/file/d/([^/]+)~', $url, $matches) === 1) {
        return $matches[1];
    }

    $parts = parse_url($url);
    if (!is_array($parts) || ($parts['host'] ?? '') === '') {
        return null;
    }

    if (!str_contains((string) $parts['host'], 'drive.google.com')) {
        return null;
    }

    if (empty($parts['query'])) {
        return null;
    }

    parse_str($parts['query'], $query);
    $id = trim((string) ($query['id'] ?? ''));

    return $id !== '' ? $id : null;
}

function all_users(): array
{
    $statement = db()->query('SELECT id, first_name, last_name, email, phone, role, created_at FROM users ORDER BY created_at DESC, id DESC');
    return $statement->fetchAll();
}

function update_user_role(int $userId, string $role): array
{
    $allowedRoles = ['user', 'staff', 'admin'];

    if (!in_array($role, $allowedRoles, true)) {
        return [t('flash.invalid_role')];
    }

    $statement = db()->prepare('UPDATE users SET role = :role WHERE id = :id');
    $statement->execute([
        'role' => $role,
        'id' => $userId,
    ]);

    if ((int) ($_SESSION['user_id'] ?? 0) === $userId) {
        current_user_refresh();
    }

    return [];
}

function current_user_refresh(): void
{
    $GLOBALS['__current_user_cache'] = null;
}

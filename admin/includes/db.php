<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $exception) {
        $errorCode = $exception->errorInfo[1] ?? null;

        if ($errorCode !== 1049) {
            throw $exception;
        }

        initialize_database($options);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    ensure_database_schema($pdo);

    return $pdo;
}

function initialize_database(array $options): void
{
    $serverDsn = 'mysql:host=' . DB_HOST . ';charset=utf8mb4';
    $serverPdo = new PDO($serverDsn, DB_USER, DB_PASS, $options);

    $schemaPath = __DIR__ . '/../database.sql';
    $schemaSql = file_get_contents($schemaPath);

    if ($schemaSql === false) {
        throw new RuntimeException('Unable to read database.sql');
    }

    foreach (split_sql_statements($schemaSql) as $statement) {
        $trimmed = trim($statement);

        if ($trimmed === '') {
            continue;
        }

        $serverPdo->exec($trimmed);
    }
}

function ensure_database_schema(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            phone VARCHAR(50) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            address TEXT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(190) NOT NULL,
            description TEXT NULL,
            price DECIMAL(10, 2) NOT NULL DEFAULT 0,
            stock INT NOT NULL DEFAULT 0,
            image_url VARCHAR(255) NULL,
            badge VARCHAR(50) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS cart_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_cart_item (user_id, product_id),
            CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'pending',
            item_count INT NOT NULL DEFAULT 0,
            subtotal DECIMAL(10, 2) NOT NULL DEFAULT 0,
            shipping DECIMAL(10, 2) NOT NULL DEFAULT 0,
            discount DECIMAL(10, 2) NOT NULL DEFAULT 0,
            total DECIMAL(10, 2) NOT NULL DEFAULT 0,
            shipping_name VARCHAR(190) NOT NULL,
            shipping_email VARCHAR(190) NOT NULL,
            shipping_phone VARCHAR(50) NOT NULL,
            shipping_address TEXT NOT NULL,
            notes TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            product_name VARCHAR(190) NOT NULL,
            product_price DECIMAL(10, 2) NOT NULL DEFAULT 0,
            quantity INT NOT NULL DEFAULT 1,
            line_total DECIMAL(10, 2) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_order_item_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
            CONSTRAINT fk_order_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
        )"
    );

    $pdo->exec("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'user'");
    $pdo->exec("UPDATE users SET role = 'user' WHERE role = 'customer' OR role = '' OR role IS NULL");

    seed_default_accounts($pdo);
    seed_default_products($pdo);
}

function seed_default_accounts(PDO $pdo): void
{
    $accounts = [
        [
            'first_name' => 'Admin',
            'last_name' => 'Crystal',
            'email' => 'admin@crystaljewellery.com',
            'phone' => '+84 900 000 000',
            'password' => 'admin123',
            'address' => 'Crystal Jewellery HQ',
            'role' => 'admin',
        ],
        [
            'first_name' => 'Staff',
            'last_name' => 'Crystal',
            'email' => 'staff@crystaljewellery.com',
            'phone' => '+84 911 111 111',
            'password' => 'staff123',
            'address' => 'Crystal Jewellery Store',
            'role' => 'staff',
        ],
    ];

    $statement = $pdo->prepare(
        'INSERT INTO users (first_name, last_name, email, phone, password_hash, address, role)
         SELECT :first_name, :last_name, :email, :phone, :password_hash, :address, :role
         WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = :email_check)'
    );

    foreach ($accounts as $account) {
        $statement->execute([
            'first_name' => $account['first_name'],
            'last_name' => $account['last_name'],
            'email' => $account['email'],
            'phone' => $account['phone'],
            'password_hash' => password_hash($account['password'], PASSWORD_DEFAULT),
            'address' => $account['address'],
            'role' => $account['role'],
            'email_check' => $account['email'],
        ]);
    }
}

function seed_default_products(PDO $pdo): void
{
    $products = [
        ['Diamond Halo Ring', 'White gold ring with brilliant-cut center stone and halo setting.', 2450.00, 8, '', 'Best Seller'],
        ['Sapphire Necklace', 'Deep-blue sapphire pendant designed for formal evening wear.', 1890.00, 12, '', 'New Arrival'],
        ['Rose Gold Bracelet', 'Minimalist bracelet with crystal accents and adjustable clasp.', 980.00, 20, '', 'Limited'],
    ];

    $statement = $pdo->prepare(
        'INSERT INTO products (name, description, price, stock, image_url, badge)
         SELECT :name, :description, :price, :stock, :image_url, :badge
         WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = :name_check)'
    );

    foreach ($products as $product) {
        $statement->execute([
            'name' => $product[0],
            'description' => $product[1],
            'price' => $product[2],
            'stock' => $product[3],
            'image_url' => $product[4],
            'badge' => $product[5],
            'name_check' => $product[0],
        ]);
    }
}

function split_sql_statements(string $sql): array
{
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    $parts = preg_split('/;(\r\n|\n|\r)/', (string) $sql);

    return array_values(array_filter(array_map('trim', $parts), static fn (string $part): bool => $part !== ''));
}

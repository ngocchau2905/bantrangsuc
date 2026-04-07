CREATE DATABASE IF NOT EXISTS crystal_jewellery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crystal_jewellery;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(190) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255) NULL,
    badge VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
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
);

CREATE TABLE IF NOT EXISTS order_items (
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
);

INSERT INTO users (first_name, last_name, email, phone, password_hash, address, role)
SELECT 'Admin', 'Crystal', 'admin@crystaljewellery.com', '+84 900 000 000', '$2y$10$I8cdZkJ99JDqV4SQ5EP1b.5ajq1ANL/mJLy9kkieScBJHsutUornO', 'Crystal Jewellery HQ', 'admin'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'admin@crystaljewellery.com'
);

INSERT INTO users (first_name, last_name, email, phone, password_hash, address, role)
SELECT 'Staff', 'Crystal', 'staff@crystaljewellery.com', '+84 911 111 111', '$2y$10$4aSDZX3aVrOamq6iWdXbCunBp/kEq2B0ShnP5xLP7dnkpahNDfa7K', 'Crystal Jewellery Store', 'staff'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'staff@crystaljewellery.com'
);

INSERT INTO products (name, description, price, stock, image_url, badge)
SELECT 'Diamond Halo Ring', 'White gold ring with brilliant-cut center stone and halo setting.', 2450.00, 8, '', 'Best Seller'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Diamond Halo Ring');

INSERT INTO products (name, description, price, stock, image_url, badge)
SELECT 'Sapphire Necklace', 'Deep-blue sapphire pendant designed for formal evening wear.', 1890.00, 12, '', 'New Arrival'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sapphire Necklace');

INSERT INTO products (name, description, price, stock, image_url, badge)
SELECT 'Rose Gold Bracelet', 'Minimalist bracelet with crystal accents and adjustable clasp.', 980.00, 20, '', 'Limited'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Rose Gold Bracelet');

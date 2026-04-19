CREATE DATABASE IF NOT EXISTS kakais_db;
USE kakais_db;

DROP TABLE IF EXISTS stock_movements;
DROP TABLE IF EXISTS sale_items;
DROP TABLE IF EXISTS sales;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier', 'stockman') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    cost_price DECIMAL(10,2) NOT NULL,
    retail_price DECIMAL(10,2) NOT NULL,
    wholesale_price DECIMAL(10,2) NOT NULL,
    packs_per_box INT NOT NULL DEFAULT 12,
    stock_qty INT NOT NULL DEFAULT 0,
    low_stock_threshold INT NOT NULL DEFAULT 10,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cashier_id INT NULL,
    sale_type ENUM('retail', 'wholesale') NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    total_profit DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sales_cashier FOREIGN KEY (cashier_id) REFERENCES users(id)
);

CREATE TABLE sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    profit DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_sale_items_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    CONSTRAINT fk_sale_items_product FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    movement_type ENUM('restock', 'deduct', 'sale') NOT NULL,
    quantity INT NOT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_stock_movements_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, role) VALUES
('owner_admin', '$2y$10$examplehashforadmin12345678901234567890123456789012', 'admin'),
('cashier_one', '$2y$10$examplehashforcashier123456789012345678901234567', 'cashier'),
('stockman_one', '$2y$10$examplehashforstockman1234567890123456789012345', 'stockman');

INSERT INTO products (sku, name, cost_price, retail_price, wholesale_price, packs_per_box, stock_qty, low_stock_threshold) VALUES
('KK-001', 'Cheese Ring Mix 250g', 18.00, 25.00, 270.00, 12, 144, 24),
('KK-002', 'Sweet Corn Chips 300g', 15.00, 22.00, 240.00, 12, 120, 24),
('KK-003', 'Spicy Cracklings 200g', 17.00, 26.00, 285.00, 12, 96, 24),
('KK-004', 'Garlic Peanut Crunch 500g', 20.00, 30.00, 330.00, 12, 72, 18),
('KK-005', 'Mixed Kutkutin Party Pack', 24.00, 36.00, 390.00, 12, 84, 18),
('KK-006', 'Caramel Banana Chips 400g', 19.00, 28.00, 300.00, 12, 60, 18);

INSERT INTO sales (cashier_id, sale_type, total_amount, total_profit, created_at) VALUES
(2, 'retail', 680.00, 246.00, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(2, 'wholesale', 1180.00, 352.00, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 'retail', 540.00, 186.00, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'retail', 910.00, 311.00, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 'wholesale', 760.00, 210.00, NOW());

INSERT INTO sale_items (sale_id, product_id, qty, unit_price, subtotal, profit) VALUES
(1, 1, 12, 25.00, 300.00, 84.00),
(1, 2, 10, 22.00, 220.00, 70.00),
(1, 3, 5, 26.00, 130.00, 45.00),
(1, 6, 1, 30.00, 30.00, 9.00),
(2, 4, 2, 330.00, 660.00, 180.00),
(2, 5, 1, 390.00, 390.00, 102.00),
(2, 2, 1, 240.00, 240.00, 60.00),
(3, 3, 6, 26.00, 156.00, 54.00),
(3, 1, 8, 25.00, 200.00, 56.00),
(3, 5, 2, 36.00, 72.00, 24.00),
(3, 2, 5, 22.00, 110.00, 35.00),
(4, 4, 8, 30.00, 240.00, 80.00),
(4, 6, 5, 28.00, 140.00, 45.00),
(4, 2, 4, 22.00, 88.00, 28.00),
(4, 5, 2, 36.00, 72.00, 24.00),
(4, 1, 5, 25.00, 125.00, 35.00),
(4, 3, 5, 26.00, 130.00, 45.00),
(4, 6, 4, 28.00, 112.00, 36.00),
(5, 1, 1, 270.00, 270.00, 54.00),
(5, 5, 1, 390.00, 390.00, 102.00),
(5, 4, 1, 330.00, 330.00, 90.00),
(5, 2, 1, 240.00, 240.00, 60.00);

INSERT INTO stock_movements (product_id, movement_type, quantity, notes) VALUES
(1, 'sale', 4, 'Seed transaction'),
(2, 'sale', 5, 'Seed transaction'),
(3, 'sale', 3, 'Seed transaction'),
(6, 'restock', 10, 'Initial stock replenishment');

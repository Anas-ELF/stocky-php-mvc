-- ============================================================
-- Gestion des Ventes et des Stocks
-- Base de données MySQL
-- ============================================================

CREATE DATABASE IF NOT EXISTS store_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE store_db;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,            -- bcrypt hash
    role        ENUM('admin','vendor','supplier','client') NOT NULL DEFAULT 'vendor',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE categories (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL UNIQUE
);

-- ============================================================
-- TABLE: suppliers
-- ============================================================
CREATE TABLE suppliers (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(150) NOT NULL,
    email   VARCHAR(150),
    phone   VARCHAR(20),
    user_id INT NULL,                             -- compte fournisseur (optionnel)
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- TABLE: products
-- ============================================================
CREATE TABLE products (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL,
    description   TEXT,
    buy_price     DECIMAL(10,2) NOT NULL,
    sell_price    DECIMAL(10,2) NOT NULL,
    quantity      INT NOT NULL DEFAULT 0,
    alert_threshold INT NOT NULL DEFAULT 5,       -- seuil d'alerte stock
    category_id   INT NULL,
    supplier_id   INT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- ============================================================
-- TABLE: sales
-- ============================================================
CREATE TABLE sales (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id   INT NOT NULL,
    total_ttc   DECIMAL(10,2) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: sale_items (lignes d'une vente)
-- ============================================================
CREATE TABLE sale_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sale_id     INT NOT NULL,
    product_id  INT NOT NULL,
    quantity    INT NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,           -- prix au moment de la vente
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================================
-- DONNÉES DE TEST
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Admin Principal', 'admin@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
-- password: password
('Vendeur Ali', 'ali@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor');

INSERT INTO categories (name) VALUES ('Électronique'), ('Alimentation'), ('Vêtements'), ('Bureautique');

INSERT INTO suppliers (name, email, phone) VALUES
('TechSupply', 'contact@techsupply.ma', '0661000001'),
('FoodDist', 'info@fooddist.ma', '0661000002');

INSERT INTO products (name, description, buy_price, sell_price, quantity, alert_threshold, category_id, supplier_id) VALUES
('Clavier USB', 'Clavier mécanique USB', 80.00, 150.00, 25, 5, 4, 1),
('Souris sans fil', 'Souris Bluetooth ergonomique', 50.00, 100.00, 3, 5, 1, 1),
('Écran 24"', 'Moniteur Full HD 24 pouces', 700.00, 1200.00, 10, 3, 1, 1),
('Cahier A4', 'Cahier 200 pages', 5.00, 12.00, 50, 10, 4, 2),
('Stylo bille', 'Lot de 10 stylos bleus', 3.00, 8.00, 2, 10, 4, 2);

-- ============================================================
-- TABLE: orders (commandes clients en ligne)
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    client_id   INT NOT NULL,
    status      ENUM('pending','confirmed','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    total_ttc   DECIMAL(10,2) NOT NULL DEFAULT 0,
    note        TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: order_items (lignes d'une commande)
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    quantity    INT NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Compte client de test
INSERT INTO users (name, email, password, role) VALUES
('Client Test', 'client@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');

-- Migration pour bases existantes (ignorer si déjà fait)
-- ALTER TABLE users MODIFY role ENUM('admin','vendor','supplier','client') NOT NULL DEFAULT 'vendor';

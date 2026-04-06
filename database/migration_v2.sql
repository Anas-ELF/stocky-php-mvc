-- ============================================================
-- MIGRATION V2 — À exécuter sur une base existante
-- Ajoute le rôle client + tables commandes
-- ============================================================

-- 1. Ajouter 'client' à l'ENUM role
ALTER TABLE users MODIFY role ENUM('admin','vendor','supplier','client') NOT NULL DEFAULT 'vendor';

-- 2. Table commandes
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

-- 3. Lignes de commande
CREATE TABLE IF NOT EXISTS order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    quantity    INT NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 4. Compte client de test (password: password)
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Client Test', 'client@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');

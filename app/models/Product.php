<?php
// app/models/Product.php

class Product {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // LECTURE
    // ------------------------------------------------------------------

    /**
     * Tous les produits avec nom catégorie et fournisseur (JOIN)
     */
    public function getAll(string $search = '', int $categoryId = 0, int $supplierId = 0): array {
        $sql = '
            SELECT p.*, c.name AS category_name, s.name AS supplier_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers  s ON p.supplier_id  = s.id
            WHERE 1=1
        ';
        $params = [];

        if ($search) {
            $sql .= ' AND p.name LIKE ?';
            $params[] = "%$search%";
        }
        if ($categoryId) {
            $sql .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($supplierId) {
            $sql .= ' AND p.supplier_id = ?';
            $params[] = $supplierId;
        }
        $sql .= ' ORDER BY p.name';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('
            SELECT p.*, c.name AS category_name, s.name AS supplier_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers  s ON p.supplier_id  = s.id
            WHERE p.id = ?
        ');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Produits sous le seuil d'alerte
     */
    public function getLowStock(): array {
        return $this->db->query('
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.quantity <= p.alert_threshold
            ORDER BY p.quantity ASC
        ')->fetchAll();
    }

    // Recherche rapide pour l'interface caisse
    public function search(string $query): array {
        $stmt = $this->db->prepare('
            SELECT id, name, sell_price, quantity
            FROM products
            WHERE name LIKE ? AND quantity > 0
            LIMIT 10
        ');
        $stmt->execute(["%$query%"]);
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------------
    // CRUD
    // ------------------------------------------------------------------

    public function create(array $data): bool {
        $stmt = $this->db->prepare('
            INSERT INTO products (name, description, buy_price, sell_price, quantity, alert_threshold, category_id, supplier_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        return $stmt->execute([
            $data['name'],
            $data['description'] ?? '',
            $data['buy_price'],
            $data['sell_price'],
            $data['quantity'],
            $data['alert_threshold'] ?? 5,
            $data['category_id'] ?: null,
            $data['supplier_id']  ?: null,
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare('
            UPDATE products
            SET name = ?, description = ?, buy_price = ?, sell_price = ?,
                quantity = ?, alert_threshold = ?, category_id = ?, supplier_id = ?
            WHERE id = ?
        ');
        return $stmt->execute([
            $data['name'],
            $data['description'] ?? '',
            $data['buy_price'],
            $data['sell_price'],
            $data['quantity'],
            $data['alert_threshold'] ?? 5,
            $data['category_id'] ?: null,
            $data['supplier_id']  ?: null,
            $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // ------------------------------------------------------------------
    // STOCK
    // ------------------------------------------------------------------

    /**
     * Décrémente le stock après une vente
     */
    public function decreaseStock(int $productId, int $qty): bool {
        $stmt = $this->db->prepare('
            UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?
        ');
        $stmt->execute([$qty, $productId, $qty]);
        return $stmt->rowCount() > 0;  // false si stock insuffisant
    }

    // ------------------------------------------------------------------
    // RÉFÉRENTIELS
    // ------------------------------------------------------------------

    public function getAllCategories(): array {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function getAllSuppliers(): array {
        return $this->db->query('SELECT * FROM suppliers ORDER BY name')->fetchAll();
    }

    /**
     * Produits pour un fournisseur donné (accès fournisseur)
     */
    public function getBySupplierUserId(int $userId): array {
        $stmt = $this->db->prepare('
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            JOIN suppliers s ON p.supplier_id = s.id
            WHERE s.user_id = ?
            ORDER BY p.name
        ');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Stats agrégées pour un fournisseur (total produits, valeur stock, alertes, unités vendues)
     */
    public function getSupplierStats(int $userId): array {
        $stmt = $this->db->prepare('
            SELECT
                COUNT(p.id)                          AS total_products,
                COALESCE(SUM(p.quantity), 0)         AS total_units,
                COALESCE(SUM(p.quantity * p.buy_price), 0) AS stock_value,
                SUM(CASE WHEN p.quantity = 0 THEN 1 ELSE 0 END) AS out_of_stock,
                SUM(CASE WHEN p.quantity > 0 AND p.quantity <= p.alert_threshold THEN 1 ELSE 0 END) AS low_stock,
                SUM(CASE WHEN p.quantity > p.alert_threshold THEN 1 ELSE 0 END) AS healthy_stock
            FROM products p
            JOIN suppliers s ON p.supplier_id = s.id
            WHERE s.user_id = ?
        ');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: [];
    }

    /**
     * Unités vendues par produit pour un fournisseur
     */
    public function getSupplierSalesStats(int $userId): array {
        $stmt = $this->db->prepare('
            SELECT p.id, p.name, p.sell_price, p.quantity, p.alert_threshold,
                   c.name AS category_name,
                   COALESCE(SUM(si.quantity), 0) AS total_sold,
                   COALESCE(SUM(si.quantity * si.unit_price), 0) AS revenue
            FROM products p
            JOIN suppliers s ON p.supplier_id = s.id
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN sale_items si ON si.product_id = p.id
            WHERE s.user_id = ?
            GROUP BY p.id
            ORDER BY total_sold DESC
        ');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}

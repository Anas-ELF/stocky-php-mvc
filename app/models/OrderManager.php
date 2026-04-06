<?php
// app/models/OrderManager.php
// Gère les commandes clients en ligne

class OrderManager {
    private PDO $db;
    private Product $productModel;

    public function __construct() {
        $this->db           = Database::getInstance();
        $this->productModel = new Product();
    }

    // ------------------------------------------------------------------
    // CRÉATION DE COMMANDE (client)
    // ------------------------------------------------------------------

    /**
     * Crée une commande depuis le panier client
     * $cart = [ ['product_id' => 1, 'quantity' => 2], ... ]
     */
    public function createOrder(array $cart, int $clientId, string $note = ''): array {
        if (empty($cart)) {
            return ['success' => false, 'message' => 'Le panier est vide.'];
        }

        $totalHT = 0;
        $lines   = [];

        foreach ($cart as $item) {
            $product = $this->productModel->getById((int)$item['product_id']);
            if (!$product) {
                return ['success' => false, 'message' => "Produit introuvable."];
            }
            if ($product['quantity'] < $item['quantity']) {
                return ['success' => false, 'message' => "Stock insuffisant pour « {$product['name']} »."];
            }
            $lines[]  = ['product' => $product, 'qty' => (int)$item['quantity']];
            $totalHT += $product['sell_price'] * $item['quantity'];
        }

        $totalTTC = round($totalHT * (1 + TAX_RATE), 2);

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO orders (client_id, total_ttc, note) VALUES (?, ?, ?)'
            );
            $stmt->execute([$clientId, $totalTTC, $note]);
            $orderId = (int)$this->db->lastInsertId();

            foreach ($lines as $line) {
                $this->db->prepare(
                    'INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
                )->execute([
                    $orderId,
                    $line['product']['id'],
                    $line['qty'],
                    $line['product']['sell_price'],
                ]);
                // Décrémenter le stock immédiatement
                $ok = $this->productModel->decreaseStock($line['product']['id'], $line['qty']);
                if (!$ok) {
                    throw new Exception("Stock insuffisant pour « {$line['product']['name']} ».");
                }
            }

            $this->db->commit();
            return ['success' => true, 'order_id' => $orderId, 'total_ttc' => $totalTTC];

        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // ------------------------------------------------------------------
    // LECTURE
    // ------------------------------------------------------------------

    public function getOrdersByClient(int $clientId): array {
        $stmt = $this->db->prepare('
            SELECT o.*, COUNT(oi.id) AS nb_items
            FROM orders o
            LEFT JOIN order_items oi ON oi.order_id = o.id
            WHERE o.client_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ');
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function getAllOrders(): array {
        return $this->db->query('
            SELECT o.*, u.name AS client_name, u.email AS client_email,
                   COUNT(oi.id) AS nb_items
            FROM orders o
            JOIN users u ON o.client_id = u.id
            LEFT JOIN order_items oi ON oi.order_id = o.id
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ')->fetchAll();
    }

    public function getOrderDetails(int $orderId): array {
        $stmt = $this->db->prepare('
            SELECT oi.*, p.name AS product_name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function getOrderById(int $orderId): array|false {
        $stmt = $this->db->prepare('
            SELECT o.*, u.name AS client_name
            FROM orders o
            JOIN users u ON o.client_id = u.id
            WHERE o.id = ?
        ');
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }

    public function updateStatus(int $orderId, string $status): bool {
        $allowed = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed)) return false;
        $stmt = $this->db->prepare('UPDATE orders SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $orderId]);
    }

    // ------------------------------------------------------------------
    // STATS CLIENT
    // ------------------------------------------------------------------

    public function getClientStats(int $clientId): array {
        $stmt = $this->db->prepare('
            SELECT
                COUNT(*)                            AS total_orders,
                COALESCE(SUM(total_ttc), 0)         AS total_spent,
                COALESCE(AVG(total_ttc), 0)         AS avg_order,
                SUM(CASE WHEN status="pending"   THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status="confirmed" THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN status="delivered" THEN 1 ELSE 0 END) AS delivered,
                SUM(CASE WHEN status="cancelled" THEN 1 ELSE 0 END) AS cancelled
            FROM orders WHERE client_id = ?
        ');
        $stmt->execute([$clientId]);
        return $stmt->fetch() ?: [];
    }
}

<?php
// app/models/SaleManager.php
// Gère la création d'une vente et le calcul du panier

class SaleManager {
    private PDO $db;
    private Product $productModel;

    public function __construct() {
        $this->db           = Database::getInstance();
        $this->productModel = new Product();
    }

    // ------------------------------------------------------------------
    // CRÉATION D'UNE VENTE
    // ------------------------------------------------------------------

    /**
     * Valide le panier, crée la vente, décrémente les stocks
     * $cart = [ ['product_id' => 1, 'quantity' => 2], ... ]
     * Retourne ['success' => bool, 'sale_id' => int|null, 'message' => string]
     */
    public function processSale(array $cart, int $vendorId): array {
        if (empty($cart)) {
            return ['success' => false, 'message' => 'Le panier est vide.'];
        }

        // Calculer le total TTC
        $totalHT = 0;
        $lines   = [];

        foreach ($cart as $item) {
            $product = $this->productModel->getById((int)$item['product_id']);
            if (!$product) {
                return ['success' => false, 'message' => "Produit introuvable (ID {$item['product_id']})."];
            }
            if ($product['quantity'] < $item['quantity']) {
                return ['success' => false, 'message' => "Stock insuffisant pour « {$product['name']} »."];
            }
            $lines[]   = ['product' => $product, 'qty' => (int)$item['quantity']];
            $totalHT  += $product['sell_price'] * $item['quantity'];
        }

        $totalTTC = $totalHT * (1 + TAX_RATE);

        // Transaction : tout ou rien
        $this->db->beginTransaction();
        try {
            // Créer l'entête de vente
            $stmt = $this->db->prepare(
                'INSERT INTO sales (vendor_id, total_ttc) VALUES (?, ?)'
            );
            $stmt->execute([$vendorId, round($totalTTC, 2)]);
            $saleId = (int)$this->db->lastInsertId();

            // Créer les lignes et décrémenter les stocks
            foreach ($lines as $line) {
                $this->db->prepare(
                    'INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
                )->execute([
                    $saleId,
                    $line['product']['id'],
                    $line['qty'],
                    $line['product']['sell_price'],
                ]);

                $ok = $this->productModel->decreaseStock($line['product']['id'], $line['qty']);
                if (!$ok) {
                    throw new Exception("Stock insuffisant pour « {$line['product']['name']} ».");
                }
            }

            $this->db->commit();
            return ['success' => true, 'sale_id' => $saleId, 'total_ttc' => $totalTTC];

        } catch (Exception $e) {
            $this->db->rollBack();
            // Empêcher la fuite de détails techniques (Information Disclosure)
            $msg = $e instanceof PDOException ? "Erreur interne lors de la transaction." : $e->getMessage();
            return ['success' => false, 'message' => $msg];
        }
    }

    // ------------------------------------------------------------------
    // HISTORIQUE
    // ------------------------------------------------------------------

    public function getAllSales(): array {
        return $this->db->query('
            SELECT s.*, u.name AS vendor_name
            FROM sales s
            JOIN users u ON s.vendor_id = u.id
            ORDER BY s.created_at DESC
        ')->fetchAll();
    }

    public function getSalesByVendor(int $vendorId): array {
        $stmt = $this->db->prepare('
            SELECT s.*, u.name AS vendor_name
            FROM sales s
            JOIN users u ON s.vendor_id = u.id
            WHERE s.vendor_id = ?
            ORDER BY s.created_at DESC
        ');
        $stmt->execute([$vendorId]);
        return $stmt->fetchAll();
    }

    public function getSaleDetails(int $saleId): array {
        $stmt = $this->db->prepare('
            SELECT si.*, p.name AS product_name
            FROM sale_items si
            JOIN products p ON si.product_id = p.id
            WHERE si.sale_id = ?
        ');
        $stmt->execute([$saleId]);
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------------
    // STATISTIQUES (admin dashboard)
    // ------------------------------------------------------------------

    public function getTotalRevenue(): float {
        $result = $this->db->query('SELECT COALESCE(SUM(total_ttc), 0) AS total FROM sales')->fetch();
        return (float)$result['total'];
    }

    public function getRevenueByMonth(): array {
        return $this->db->query('
            SELECT DATE_FORMAT(created_at, "%Y-%m") AS month,
                   SUM(total_ttc) AS revenue,
                   COUNT(*) AS nb_sales
            FROM sales
            GROUP BY month
            ORDER BY month DESC
            LIMIT 12
        ')->fetchAll();
    }

    public function getTopProducts(int $limit = 5): array {
        $stmt = $this->db->prepare('
            SELECT p.name, SUM(si.quantity) AS total_sold
            FROM sale_items si
            JOIN products p ON si.product_id = p.id
            GROUP BY si.product_id
            ORDER BY total_sold DESC
            LIMIT ?
        ');
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    // Stats pour un vendeur spécifique
    public function getVendorStats(int $vendorId): array {
        $stmt = $this->db->prepare('
            SELECT
                COUNT(*)                        AS total_sales,
                COALESCE(SUM(total_ttc), 0)     AS total_revenue,
                COALESCE(AVG(total_ttc), 0)     AS avg_sale,
                COALESCE(MAX(total_ttc), 0)     AS best_sale,
                SUM(CASE WHEN DATE(created_at)=CURDATE() THEN 1 ELSE 0 END) AS today_sales,
                COALESCE(SUM(CASE WHEN DATE(created_at)=CURDATE() THEN total_ttc ELSE 0 END),0) AS today_revenue
            FROM sales WHERE vendor_id = ?
        ');
        $stmt->execute([$vendorId]);
        return $stmt->fetch() ?: [];
    }

    public function getVendorSalesByMonth(int $vendorId): array {
        $stmt = $this->db->prepare('
            SELECT DATE_FORMAT(created_at,"%Y-%m") AS month,
                   SUM(total_ttc) AS revenue, COUNT(*) AS nb_sales
            FROM sales WHERE vendor_id = ?
            GROUP BY month ORDER BY month DESC LIMIT 6
        ');
        $stmt->execute([$vendorId]);
        return $stmt->fetchAll();
    }

    public function getVendorTopProducts(int $vendorId, int $limit = 5): array {
        $stmt = $this->db->prepare('
            SELECT p.name, SUM(si.quantity) AS total_sold,
                   SUM(si.quantity * si.unit_price) AS revenue
            FROM sale_items si
            JOIN sales s ON si.sale_id = s.id
            JOIN products p ON si.product_id = p.id
            WHERE s.vendor_id = ?
            GROUP BY si.product_id ORDER BY total_sold DESC LIMIT ?
        ');
        $stmt->execute([$vendorId, $limit]);
        return $stmt->fetchAll();
    }

    // Stats globales admin enrichies
    public function getAdminStats(): array {
        return $this->db->query('
            SELECT
                COUNT(*)                    AS total_sales,
                COALESCE(SUM(total_ttc),0)  AS total_revenue,
                COALESCE(AVG(total_ttc),0)  AS avg_sale,
                SUM(CASE WHEN DATE(created_at)=CURDATE() THEN 1 ELSE 0 END) AS today_sales,
                COALESCE(SUM(CASE WHEN DATE(created_at)=CURDATE() THEN total_ttc ELSE 0 END),0) AS today_revenue,
                SUM(CASE WHEN YEARWEEK(created_at)=YEARWEEK(NOW()) THEN 1 ELSE 0 END) AS week_sales,
                COALESCE(SUM(CASE WHEN YEARWEEK(created_at)=YEARWEEK(NOW()) THEN total_ttc ELSE 0 END),0) AS week_revenue
            FROM sales
        ')->fetch() ?: [];
    }

    public function getTopVendors(int $limit = 5): array {
        $stmt = $this->db->prepare('
            SELECT u.name, COUNT(s.id) AS nb_sales, SUM(s.total_ttc) AS revenue
            FROM sales s JOIN users u ON s.vendor_id = u.id
            GROUP BY s.vendor_id ORDER BY revenue DESC LIMIT ?
        ');
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}

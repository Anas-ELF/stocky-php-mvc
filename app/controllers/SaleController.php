<?php
// app/controllers/SaleController.php

class SaleController {
    private SaleManager $saleManager;

    public function __construct() {
        $this->saleManager = new SaleManager();
    }

    // ------------------------------------------------------------------
    // INTERFACE CAISSE (POS)
    // ------------------------------------------------------------------
    public function pos(): void {
        User::requireRole('admin', 'vendor');
        require APP_PATH . '/views/vendor/pos.php';
    }

    // ------------------------------------------------------------------
    // TRAITEMENT DE LA VENTE (POST JSON depuis JS)
    // ------------------------------------------------------------------
    public function process(): void {
        User::requireRole('admin', 'vendor');

        // Supprimer tout output précédent (warnings PHP) et forcer JSON
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        try {
            $body = json_decode(file_get_contents('php://input'), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['success' => false, 'message' => 'Données JSON invalides.']);
                exit;
            }
            $cart     = $body['cart'] ?? [];
            $vendorId = (int)User::currentUser()['id'];
            $result   = $this->saleManager->processSale($cart, $vendorId);
            echo json_encode($result);
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // HISTORIQUE DES VENTES
    // ------------------------------------------------------------------
    public function history(): void {
        User::requireRole('admin', 'vendor');

        $user  = User::currentUser();
        $sales = User::hasRole('admin')
            ? $this->saleManager->getAllSales()
            : $this->saleManager->getSalesByVendor((int)$user['id']);

        require APP_PATH . '/views/vendor/sales_history.php';
    }

    // ------------------------------------------------------------------
    // DÉTAIL D'UNE VENTE
    // ------------------------------------------------------------------
    public function detail(): void {
        User::requireRole('admin', 'vendor');

        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        $id    = (int)($_GET['id'] ?? 0);
        echo json_encode($this->saleManager->getSaleDetails($id));
        exit;
    }

    // ------------------------------------------------------------------
    // DASHBOARD ADMIN
    // ------------------------------------------------------------------
    public function dashboard(): void {
        User::requireRole('admin');

        $productModel   = new Product();
        $orderManager   = new OrderManager();

        $totalRevenue   = $this->saleManager->getTotalRevenue();
        $revenueByMonth = $this->saleManager->getRevenueByMonth();
        $topProducts    = $this->saleManager->getTopProducts();
        $lowStock       = $productModel->getLowStock();
        $allSales       = $this->saleManager->getAllSales();
        $adminStats     = $this->saleManager->getAdminStats();
        $topVendors     = $this->saleManager->getTopVendors();
        $allOrders      = $orderManager->getAllOrders();

        require APP_PATH . '/views/admin/dashboard.php';
    }

    public function vendorStats(): void {
        User::requireRole('admin', 'vendor');
        $vendorId    = (int)User::currentUser()['id'];
        $vendorStats = $this->saleManager->getVendorStats($vendorId);
        $monthStats  = $this->saleManager->getVendorSalesByMonth($vendorId);
        $topProducts = $this->saleManager->getVendorTopProducts($vendorId);
        $recentSales = $this->saleManager->getSalesByVendor($vendorId);
        require APP_PATH . '/views/vendor/vendor_stats.php';
    }
}

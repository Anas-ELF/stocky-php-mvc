<?php
// app/controllers/OrderController.php

class OrderController {
    private OrderManager $orderManager;
    private Product $productModel;

    public function __construct() {
        $this->orderManager = new OrderManager();
        $this->productModel = new Product();
    }

    // Boutique client — catalogue + panier
    public function shop(): void {
        User::requireRole('client');
        $search   = trim($_GET['q'] ?? '');
        $category = (int)($_GET['cat'] ?? 0);
        $products    = $this->productModel->getAll($search, $category);
        $categories  = $this->productModel->getAllCategories();
        require APP_PATH . '/views/client/shop.php';
    }

    // Historique commandes client
    public function myOrders(): void {
        User::requireRole('client');
        $clientId = (int)User::currentUser()['id'];
        $orders   = $this->orderManager->getOrdersByClient($clientId);
        $stats    = $this->orderManager->getClientStats($clientId);
        require APP_PATH . '/views/client/my_orders.php';
    }

    // Passer une commande (POST JSON)
    public function place(): void {
        User::requireRole('client');
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $body = json_decode(file_get_contents('php://input'), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['success' => false, 'message' => 'Données JSON invalides.']);
                exit;
            }
            $cart     = $body['cart'] ?? [];
            $note     = trim($body['note'] ?? '');
            $clientId = (int)User::currentUser()['id'];
            echo json_encode($this->orderManager->createOrder($cart, $clientId, $note));
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
        }
        exit;
    }

    // Détail commande (JSON pour modal)
    public function orderDetail(): void {
        User::requireRole('client', 'admin');
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        $id = (int)($_GET['id'] ?? 0);
        echo json_encode($this->orderManager->getOrderDetails($id));
        exit;
    }

    // Admin — liste des commandes
    public function adminOrders(): void {
        User::requireRole('admin');
        $orders = $this->orderManager->getAllOrders();
        require APP_PATH . '/views/admin/orders.php';
    }

    // Admin — changer le statut d'une commande
    public function updateStatus(): void {
        User::requireRole('admin');
        $id     = (int)($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $this->orderManager->updateStatus($id, $status);
        header('Location: ' . BASE_URL . '/index.php?page=admin_orders&updated=1');
        exit;
    }
}

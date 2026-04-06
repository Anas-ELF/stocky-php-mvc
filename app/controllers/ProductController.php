<?php
// app/controllers/ProductController.php

class ProductController {
    private Product $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    // ------------------------------------------------------------------
    // CATALOGUE (admin)
    // ------------------------------------------------------------------
    public function index(): void {
        User::requireRole('admin');

        $search     = trim($_GET['search']      ?? '');
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $supplierId = (int)($_GET['supplier_id'] ?? 0);

        $products   = $this->productModel->getAll($search, $categoryId, $supplierId);
        $categories = $this->productModel->getAllCategories();
        $suppliers  = $this->productModel->getAllSuppliers();

        require APP_PATH . '/views/admin/products.php';
    }

    // ------------------------------------------------------------------
    // AJOUT
    // ------------------------------------------------------------------
    public function create(): void {
        User::requireRole('admin');

        $categories = $this->productModel->getAllCategories();
        $suppliers  = $this->productModel->getAllSuppliers();
        $error      = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeForm($_POST);
            if ($this->validate($data, $error)) {
                $this->productModel->create($data);
                header('Location: ' . BASE_URL . '/index.php?page=products&success=1');
                exit;
            }
        }
        require APP_PATH . '/views/admin/product_form.php';
    }

    // ------------------------------------------------------------------
    // MODIFICATION
    // ------------------------------------------------------------------
    public function edit(): void {
        User::requireRole('admin');

        $id         = (int)($_GET['id'] ?? 0);
        $product    = $this->productModel->getById($id);
        $categories = $this->productModel->getAllCategories();
        $suppliers  = $this->productModel->getAllSuppliers();
        $error      = '';

        if (!$product) {
            header('Location: ' . BASE_URL . '/index.php?page=products');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeForm($_POST);
            if ($this->validate($data, $error)) {
                $this->productModel->update($id, $data);
                header('Location: ' . BASE_URL . '/index.php?page=products&success=1');
                exit;
            }
        }
        require APP_PATH . '/views/admin/product_form.php';
    }

    // ------------------------------------------------------------------
    // SUPPRESSION
    // ------------------------------------------------------------------
    public function delete(): void {
        User::requireRole('admin');

        $id = (int)($_GET['id'] ?? 0);
        $this->productModel->delete($id);
        header('Location: ' . BASE_URL . '/index.php?page=products&deleted=1');
        exit;
    }

    // ------------------------------------------------------------------
    // RECHERCHE AJAX (pour la caisse)
    // ------------------------------------------------------------------
    public function searchAjax(): void {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        User::requireRole('admin', 'vendor');

        $q       = trim($_GET['q'] ?? '');
        $results = $q ? $this->productModel->search($q) : [];

        echo json_encode($results);
        exit;
    }

    // ------------------------------------------------------------------
    // VUE FOURNISSEUR
    // ------------------------------------------------------------------
    public function supplierStock(): void {
        User::requireRole('supplier');

        $userId   = (int)User::currentUser()['id'];
        $products = $this->productModel->getSupplierSalesStats($userId);
        $stats    = $this->productModel->getSupplierStats($userId);
        require APP_PATH . '/views/vendor/supplier_stock.php';
    }

    // ------------------------------------------------------------------
    // HELPERS
    // ------------------------------------------------------------------
    private function sanitizeForm(array $post): array {
        return [
            'name'            => trim($post['name']            ?? ''),
            'description'     => trim($post['description']     ?? ''),
            'buy_price'       => (float)($post['buy_price']    ?? 0),
            'sell_price'      => (float)($post['sell_price']   ?? 0),
            'quantity'        => (int)($post['quantity']       ?? 0),
            'alert_threshold' => (int)($post['alert_threshold'] ?? 5),
            'category_id'     => (int)($post['category_id']   ?? 0),
            'supplier_id'     => (int)($post['supplier_id']   ?? 0),
        ];
    }

    private function validate(array $data, string &$error): bool {
        if (empty($data['name'])) {
            $error = 'Le nom du produit est obligatoire.'; return false;
        }
        if ($data['sell_price'] <= 0) {
            $error = 'Le prix de vente doit être positif.'; return false;
        }
        if ($data['buy_price'] < 0) {
            $error = 'Le prix d\'achat ne peut pas être négatif.'; return false;
        }
        return true;
    }
}

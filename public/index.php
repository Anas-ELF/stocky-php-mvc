<?php
// public/index.php
ob_start(); // Buffer output to prevent JSON corruption by PHP warnings
// Front Controller — point d'entrée unique de l'application

define('APP_PATH', dirname(__DIR__) . '/app');

require dirname(__DIR__) . '/config/config.php';

// Chargement des modèles
require APP_PATH . '/models/Database.php';
require APP_PATH . '/models/User.php';
require APP_PATH . '/models/Product.php';
require APP_PATH . '/models/SaleManager.php';
require APP_PATH . '/models/OrderManager.php';

// Chargement des contrôleurs
require APP_PATH . '/controllers/AuthController.php';
require APP_PATH . '/controllers/ProductController.php';
require APP_PATH . '/controllers/SaleController.php';
require APP_PATH . '/controllers/UserController.php';
require APP_PATH . '/controllers/OrderController.php';

// ------------------------------------------------------------------
// ROUTING
// ------------------------------------------------------------------
$page = $_GET['page'] ?? 'login';

// Pages accessibles sans authentification
$public_pages = ['login', 'logout', 'register'];

if (!in_array($page, $public_pages) && !User::isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php?page=login');
    exit;
}

// Dispatcher
switch ($page) {

    // --- AUTH ---
    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    // --- ADMIN ---
    case 'dashboard':
        (new SaleController())->dashboard();
        break;

    case 'products':
        (new ProductController())->index();
        break;

    case 'product_create':
        (new ProductController())->create();
        break;

    case 'product_edit':
        (new ProductController())->edit();
        break;

    case 'product_delete':
        (new ProductController())->delete();
        break;

    case 'users':
        (new UserController())->index();
        break;

    case 'user_create':
        (new UserController())->create();
        break;

    case 'user_edit':
        (new UserController())->edit();
        break;

    case 'user_delete':
        (new UserController())->delete();
        break;

    // --- VENDOR ---
    case 'pos':
        (new SaleController())->pos();
        break;

    case 'sale_process':
        (new SaleController())->process();
        break;

    case 'sales_history':
        (new SaleController())->history();
        break;

    case 'sale_detail':
        (new SaleController())->detail();
        break;

    // --- AJAX ---
    case 'product_search':
        (new ProductController())->searchAjax();
        break;

    // --- SUPPLIER ---
    case 'supplier_stock':
        (new ProductController())->supplierStock();
        break;

    // --- CLIENT ---
    case 'register':
        (new AuthController())->register();
        break;

    case 'shop':
        (new OrderController())->shop();
        break;

    case 'my_orders':
        (new OrderController())->myOrders();
        break;

    case 'order_place':
        (new OrderController())->place();
        break;

    case 'order_detail':
        (new OrderController())->orderDetail();
        break;

    // --- ADMIN ORDERS ---
    case 'admin_orders':
        (new OrderController())->adminOrders();
        break;

    case 'order_status':
        (new OrderController())->updateStatus();
        break;

    // --- VENDOR STATS ---
    case 'vendor_stats':
        (new SaleController())->vendorStats();
        break;

    // --- 403 ---
    case 'unauthorized':
        http_response_code(403);
        require APP_PATH . '/views/shared/unauthorized.php';
        break;

    default:
        http_response_code(404);
        require APP_PATH . '/views/shared/404.php';
}

<?php
session_start();

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/AuditLog.php';
require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/models/Product.php';
require_once __DIR__ . '/../src/models/Sale.php';

// Load .env file
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0)
            continue;
        [$key, $value] = explode('=', $line, 2);
        putenv($key . '=' . $value);
    }
}

use StoreKeeper\{Database, Auth, Response, AuditLog};
use StoreKeeper\Models\{User, Product, Sale};

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api/', '', $path);

// Parse request body
$input = json_decode(file_get_contents('php://input'), true) ?? $_GET;

try {
    // Routes
    if ($path === 'login' && $method === 'POST') {
        $username = $input['username'] ?? null;
        $password = $input['password'] ?? null;

        if (!$username || !$password) {
            Response::json(Response::error('Username and password required'), 400);
        }

        $result = Auth::login($username, $password);
        Response::json($result, $result['success'] ? 200 : 401);
    }

    if ($path === 'logout' && $method === 'POST') {
        Auth::requireLogin();
        $result = Auth::logout();
        Response::json($result);
    }

    // Products endpoints
    if ($path === 'products/list' && $method === 'GET') {
        Auth::requireLogin();
        $productModel = new Product();
        $products = $productModel->getAll();
        Response::json(Response::success('Products retrieved', $products));
    }

    if ($path === 'products/search' && $method === 'GET') {
        Auth::requireLogin();
        $query = $input['q'] ?? '';
        if (strlen($query) < 2) {
            Response::json(Response::error('Query too short'), 400);
        }
        $productModel = new Product();
        $products = $productModel->search($query);
        Response::json(Response::success('Products found', $products));
    }

    if ($path === 'products/add' && $method === 'POST') {
        Auth::requireAdmin();
        $productModel = new Product();
        $id = $productModel->create(
            $input['name'] ?? null,
            $input['price'] ?? 0,
            $input['stock'] ?? 0,
            $input['min_alert'] ?? 10,
            $input['expiry_date'] ?? null
        );
        Response::json(Response::success('Product created', ['id' => $id]));
    }

    if ($path === 'products/update' && $method === 'POST') {
        Auth::requireAdmin();
        $id = $input['id'] ?? null;
        if (!$id) {
            Response::json(Response::error('Product ID required'), 400);
        }
        $productModel = new Product();
        $productModel->update($id, array_filter($input, fn($k) => !in_array($k, ['id']), ARRAY_FILTER_USE_KEY));
        Response::json(Response::success('Product updated'));
    }

    if ($path === 'products/update-stock' && $method === 'POST') {
        Auth::requireAdmin();
        $productModel = new Product();
        $result = $productModel->updateStock($input['id'] ?? null, $input['quantity'] ?? 0);
        Response::json($result, $result['success'] ? 200 : 400);
    }

    // Sales endpoints
    if ($path === 'sales/add' && $method === 'POST') {
        Auth::requireLogin();
        $saleModel = new Sale();
        $result = $saleModel->create(
            $input['product_id'] ?? null,
            $input['quantity'] ?? 0,
            $input['total_amount'] ?? 0,
            $input['payment_method'] ?? 'cash'
        );
        Response::json($result, $result['success'] ? 201 : 400);
    }

    if ($path === 'sales/today' && $method === 'GET') {
        Auth::requireLogin();
        $saleModel = new Sale();
        $sales = $saleModel->getTodaySales();
        Response::json(Response::success('Today sales retrieved', $sales));
    }

    if ($path === 'sales/all' && $method === 'GET') {
        Auth::requireLogin();
        $saleModel = new Sale();
        $sales = $saleModel->getAll();
        Response::json(Response::success('All sales retrieved', $sales));
    }

    // Alerts endpoints
    if ($path === 'alerts/low-stock' && $method === 'GET') {
        Auth::requireLogin();
        $productModel = new Product();
        $products = $productModel->getLowStockProducts();
        Response::json(Response::success('Low stock alerts', $products));
    }

    if ($path === 'alerts/expiring' && $method === 'GET') {
        Auth::requireLogin();
        $productModel = new Product();
        $expiring = $productModel->getExpiringProducts();
        $expired = $productModel->getExpiredProducts();
        Response::json(Response::success('Expiry alerts', ['expiring' => $expiring, 'expired' => $expired]));
    }

    // Reports endpoints
    if ($path === 'reports/daily' && $method === 'GET') {
        Auth::requireLogin();
        $saleModel = new Sale();
        $stats = $saleModel->getTodayStats();
        $sales = $saleModel->getTodaySales();
        Response::json(Response::success('Daily report', ['stats' => $stats, 'sales' => $sales]));
    }

    if ($path === 'reports/monthly' && $method === 'GET') {
        Auth::requireLogin();
        $saleModel = new Sale();
        $stats = $saleModel->getMonthlyStats();
        Response::json(Response::success('Monthly report', $stats));
    }

    // Audit endpoints
    if ($path === 'audit/logs' && $method === 'GET') {
        Auth::requireAdmin();
        $logs = AuditLog::getLogs();
        Response::json(Response::success('Audit logs', $logs));
    }

    // Not found
    Response::json(Response::notFound('Endpoint not found'), 404);

} catch (\Exception $e) {
    error_log('API Error: ' . $e->getMessage());
    Response::json(Response::error('Server error: ' . $e->getMessage()), 500);
}

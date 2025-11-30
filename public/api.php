<?php
session_start();

require_once  '../src/Database.php';
require_once  '../src/Auth.php';
require_once  '../src/AuditLog.php';
require_once  '../src/Response.php';
require_once  '../src/models/User.php';
require_once  '../src/models/Product.php';
require_once  '../src/models/Sale.php';

// Load .env file
$envFile =  __DIR__ . '/../.env';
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
// $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// $path = str_replace('/api/', '', $path);
$path = explode('=', $_SERVER['REQUEST_URI'])[1] ?? '';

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

    if (str_starts_with($path, 'products/search') && $method === 'GET') {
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
        // Check if PIN is verified for price changes
        if (isset($input['price']) && !Auth::isAdminPINVerified()) {
            Response::json(Response::error('PIN verification required for price changes'), 403);
        }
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
        // Check if PIN is verified for stock changes
        if (!Auth::isAdminPINVerified()) {
            Response::json(Response::error('PIN verification required for stock changes'), 403);
        }
        $productModel = new Product();
        $result = $productModel->updateStock($input['id'] ?? null, $input['quantity'] ?? 0);
        Response::json($result, $result['success'] ? 200 : 400);
    }

    if ($path === 'products/delete' && $method === 'POST') {
        Auth::requireAdmin();
        // Check if PIN is verified for delete operations
        if (!Auth::isAdminPINVerified()) {
            Response::json(Response::error('PIN verification required for delete operations'), 403);
        }
        $id = $input['id'] ?? null;
        if (!$id) {
            Response::json(Response::error('Product ID required'), 400);
        }
        $productModel = new Product();
        $result = $productModel->delete($id);
        Response::json($result ? Response::success('Product deleted successfully') : Response::error('Failed to delete product'));
    }

    // Sales endpoints
    if ($path === 'sales/add' && $method === 'POST') {
        Auth::requireLogin();
        $saleModel = new Sale();
        
        // If staff_id is provided and user is admin, use that staff_id; otherwise use current user
        $staffId = null;
        if (isset($input['staff_id']) && Auth::getCurrentUser()['role'] === 'admin') {
            $staffId = $input['staff_id'];
        }
        
        $result = $saleModel->create(
            $input['product_id'] ?? null,
            $input['quantity'] ?? 0,
            $input['total_amount'] ?? 0,
            $input['payment_method'] ?? 'cash',
            $staffId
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

    if ($path === 'sales/range' && $method === 'GET') {
        Auth::requireLogin();
        $startDate = $input['start'] ?? null;
        $endDate = $input['end'] ?? null;

        if (!$startDate || !$endDate) {
            Response::json(Response::error('Start and end dates required'), 400);
        }

        $saleModel = new Sale();
        $sales = $saleModel->getSalesByDateRange($startDate, $endDate);
        Response::json(Response::success('Sales retrieved', $sales));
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

    // PIN verification endpoint
    if ($path === 'admin/verify-pin' && $method === 'POST') {
        Auth::requireAdmin();
        $pin = $input['pin'] ?? null;
        
        if (!$pin) {
            Response::json(Response::error('PIN required'), 400);
        }

        $user = Auth::getCurrentUser();
        $db = Database::getInstance();
        $adminUser = $db->fetchOne("SELECT admin_pin FROM users WHERE id = ?", [$user['id']]);

        if (!$adminUser || !Auth::verifyAdminPIN($pin, $adminUser['admin_pin'])) {
            Response::json(Response::error('Invalid PIN'), 401);
        }

        Response::json(Response::success('PIN verified successfully'));
    }

    // Export reports as CSV
    if ($path === 'reports/daily/export' && $method === 'GET') {
        Auth::requireAdmin();
        $saleModel = new Sale();
        $stats = $saleModel->getTodayStats();
        $sales = $saleModel->getTodaySales();

        $csv = "Daily Sales Report - " . date('Y-m-d') . "\n";
        $csv .= "SUMMARY\n";
        $csv .= "Total Sales,Total Quantity,Total Revenue,Unique Products\n";
        $csv .= $stats['total_sales'] . "," . $stats['total_quantity'] . "," . $stats['total_revenue'] . "," . $stats['unique_products'] . "\n\n";
        
        $csv .= "SALES DETAILS\n";
        $csv .= "ID,Product,Quantity,Amount,Payment Method,Staff,Time\n";
        
        foreach ($sales as $sale) {
            $csv .= $sale['id'] . ",\"" . $sale['product_name'] . "\"," . $sale['quantity'] . "," . $sale['total_amount'] . "," . $sale['payment_method'] . ",\"" . $sale['staff_name'] . "\"," . $sale['created_at'] . "\n";
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="daily_report_' . date('Y-m-d') . '.csv"');
        echo $csv;
        exit;
    }

    if ($path === 'reports/monthly/export' && $method === 'GET') {
        Auth::requireAdmin();
        $saleModel = new Sale();
        $stats = $saleModel->getMonthlyStats();

        $csv = "Monthly Sales Report - " . date('F Y') . "\n";
        $csv .= "Date,Total Sales,Total Quantity,Total Revenue\n";
        
        foreach ($stats as $stat) {
            $csv .= $stat['date'] . "," . $stat['total_sales'] . "," . $stat['total_quantity'] . "," . $stat['total_revenue'] . "\n";
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="monthly_report_' . date('Y-m') . '.csv"');
        echo $csv;
        exit;
    }

    if ($path === 'sales/export' && $method === 'GET') {
        Auth::requireAdmin();
        $saleModel = new Sale();
        $startDate = $input['start'] ?? null;
        $endDate = $input['end'] ?? null;

        if ($startDate && $endDate) {
            $sales = $saleModel->getSalesByDateRange($startDate, $endDate);
            $title = "Sales Report - $startDate to $endDate";
            $filename = "sales_report_${startDate}_to_${endDate}.csv";
        } else {
            $sales = $saleModel->getAll();
            $title = "All Sales Report - " . date('Y-m-d');
            $filename = "all_sales_report_" . date('Y-m-d') . ".csv";
        }

        $csv = "$title\n\n";
        $csv .= "ID,Product,Quantity,Amount,Payment Method,Staff,Date/Time\n";
        
        foreach ($sales as $sale) {
            $csv .= $sale['id'] . ",\"" . $sale['product_name'] . "\"," . $sale['quantity'] . "," . $sale['total_amount'] . "," . $sale['payment_method'] . ",\"" . $sale['staff_name'] . "\"," . $sale['created_at'] . "\n";
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $csv;
        exit;
    }

    // Offline sync endpoint
    if ($path === 'sync/sales' && $method === 'POST') {
        Auth::requireLogin();
        $offlineSales = $input['sales'] ?? [];
        
        if (empty($offlineSales)) {
            Response::json(Response::error('No sales to sync'), 400);
        }

        $db = Database::getInstance();
        $saleModel = new Sale();
        $syncedCount = 0;
        $failedCount = 0;
        $errors = [];

        foreach ($offlineSales as $salData) {
            try {
                // Create the sale
                $result = $saleModel->create(
                    $salData['product_id'] ?? null,
                    $salData['quantity'] ?? 0,
                    $salData['total_amount'] ?? 0,
                    $salData['payment_method'] ?? 'cash'
                );

                if ($result['success']) {
                    $syncedCount++;
                } else {
                    $failedCount++;
                    $errors[] = $result['message'];
                }
            } catch (\Exception $e) {
                $failedCount++;
                $errors[] = $e->getMessage();
            }
        }

        AuditLog::log(Auth::getCurrentUser()['id'], 'OFFLINE_SYNC', "Synced $syncedCount offline sales");

        Response::json(Response::success('Sync completed', [
            'synced' => $syncedCount,
            'failed' => $failedCount,
            'errors' => $errors
        ]));
    }

    // User management endpoints
    if ($path === 'users/create' && $method === 'POST') {
        Auth::requireAdmin();
        
        $name = $input['name'] ?? null;
        $username = $input['username'] ?? null;
        $password = $input['password'] ?? null;
        $role = $input['role'] ?? 'staff';

        if (!$name || !$username || !$password) {
            Response::json(Response::error('Name, username, and password required'), 400);
        }

        if (!in_array($role, ['admin', 'staff'])) {
            Response::json(Response::error('Invalid role'), 400);
        }

        $result = Auth::createUser($name, $username, $password, $role);
        Response::json($result, $result['success'] ? 201 : 400);
    }

    if ($path === 'users/list' && $method === 'GET') {
        Auth::requireAdmin();
        $users = Auth::getUsers();
        Response::json(Response::success('Users retrieved', $users));
    }

    if ($path === 'users/reset-password' && $method === 'POST') {
        Auth::requireAdmin();
        
        $userId = $input['user_id'] ?? null;
        $newPassword = $input['password'] ?? null;

        if (!$userId || !$newPassword) {
            Response::json(Response::error('User ID and password required'), 400);
        }

        $result = Auth::updateUserPassword($userId, $newPassword);
        Response::json($result);
    }

    // Not found
    Response::json(Response::notFound('Endpoint not found ' . $path ), 404);

} catch (\Exception $e) {
    error_log('API Error: ' . $e->getMessage());
    Response::json(Response::error('Server error: ' . $e->getMessage()), 500);
}

<?php

namespace StoreKeeper\Models;

use StoreKeeper\Database;
use StoreKeeper\AuditLog;
use StoreKeeper\Auth;

class Sale
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($productId, $quantity, $totalAmount, $paymentMethod, $staffId = null)
    {
        $user = Auth::getCurrentUser();
        
        // Use provided staff_id if admin is recording sale for staff, otherwise use current user
        $recordedStaffId = $staffId ?? $user['id'];

        // Update product stock
        $product = new Product();
        $result = $product->updateStock($productId, -$quantity);

        if (!$result['success']) {
            return $result;
        }

        $saleId = $this->db->insert('sales', [
            'product_id' => $productId,
            'quantity' => $quantity,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod,
            'staff_id' => $recordedStaffId,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $productDetails = $product->getById($productId);
        AuditLog::log($user['id'], 'SALE_RECORDED', "Sale of {$productDetails['name']} (Qty: $quantity, Amount: $totalAmount) recorded");

        return ['success' => true, 'saleId' => $saleId];
    }

    public function getById($id)
    {
        return $this->db->fetchOne(
            "SELECT s.*, p.name as product_name, p.price, u.name as staff_name 
             FROM sales s 
             JOIN products p ON s.product_id = p.id 
             JOIN users u ON s.staff_id = u.id 
             WHERE s.id = ?",
            [$id]
        );
    }

    public function getAll($limit = 500, $offset = 0)
    {
        return $this->db->fetchAll(
            "SELECT s.*, p.name as product_name, p.price, u.name as staff_name 
             FROM sales s 
             JOIN products p ON s.product_id = p.id 
             JOIN users u ON s.staff_id = u.id 
             ORDER BY s.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function getTodaySales()
    {
        return $this->db->fetchAll(
            "SELECT s.*, p.name as product_name, p.price, u.name as staff_name 
             FROM sales s 
             JOIN products p ON s.product_id = p.id 
             JOIN users u ON s.staff_id = u.id 
             WHERE DATE(s.created_at) = DATE(NOW())
             ORDER BY s.created_at DESC"
        );
    }

    public function getSalesByDate($date)
    {
        return $this->db->fetchAll(
            "SELECT s.*, p.name as product_name, p.price, u.name as staff_name 
             FROM sales s 
             JOIN products p ON s.product_id = p.id 
             JOIN users u ON s.staff_id = u.id 
             WHERE DATE(s.created_at) = ?
             ORDER BY s.created_at DESC",
            [$date]
        );
    }

    public function getSalesByDateRange($startDate, $endDate)
    {
        return $this->db->fetchAll(
            "SELECT s.*, p.name as product_name, p.price, u.name as staff_name 
             FROM sales s 
             JOIN products p ON s.product_id = p.id 
             JOIN users u ON s.staff_id = u.id 
             WHERE DATE(s.created_at) BETWEEN ? AND ?
             ORDER BY s.created_at DESC",
            [$startDate, $endDate]
        );
    }

    public function getTodayStats()
    {
        $stats = $this->db->fetchOne(
            "SELECT 
                COUNT(*) as total_sales,
                SUM(quantity) as total_quantity,
                SUM(total_amount) as total_revenue,
                COUNT(DISTINCT product_id) as unique_products
             FROM sales 
             WHERE DATE(created_at) = DATE(NOW())"
        );

        return $stats;
    }

    public function getMonthlyStats()
    {
        return $this->db->fetchAll(
            "SELECT 
                DATE(created_at) as date,
                COUNT(*) as total_sales,
                SUM(quantity) as total_quantity,
                SUM(total_amount) as total_revenue
             FROM sales 
             WHERE MONTH(created_at) = MONTH(NOW()) 
             AND YEAR(created_at) = YEAR(NOW())
             GROUP BY DATE(created_at)
             ORDER BY date DESC"
        );
    }

    public function getStaffStats($staffId, $startDate = null, $endDate = null)
    {
        if (!$startDate) {
            $startDate = date('Y-01-01');
        }
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }

        return $this->db->fetchOne(
            "SELECT 
                COUNT(*) as total_sales,
                SUM(quantity) as total_quantity,
                SUM(total_amount) as total_revenue
             FROM sales 
             WHERE staff_id = ? 
             AND DATE(created_at) BETWEEN ? AND ?",
            [$staffId, $startDate, $endDate]
        );
    }

    public function getSalesByPaymentMethod()
    {
        return $this->db->fetchAll(
            "SELECT 
                payment_method,
                COUNT(*) as count,
                SUM(total_amount) as total_revenue
             FROM sales 
             WHERE DATE(created_at) = DATE(NOW())
             GROUP BY payment_method"
        );
    }
}

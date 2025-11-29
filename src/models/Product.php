<?php

namespace StoreKeeper\Models;

use StoreKeeper\Database;
use StoreKeeper\AuditLog;
use StoreKeeper\Auth;

class Product
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($name, $price, $stock, $minAlert = 10, $expiryDate = null)
    {
        $user = Auth::getCurrentUser();

        $productId = $this->db->insert('products', [
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'min_alert' => $minAlert,
            'expiry_date' => $expiryDate,
            'created_by' => $user['id'],
            'created_at' => date('Y-m-d H:i:s')
        ]);

        AuditLog::log($user['id'], 'PRODUCT_CREATED', "Product '$name' created with ID $productId");

        return $productId;
    }

    public function getById($id)
    {
        return $this->db->fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    }

    public function getAll()
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name as created_by_name FROM products p 
             LEFT JOIN users u ON p.created_by = u.id 
             ORDER BY p.created_at DESC"
        );
    }

    public function search($query)
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name as created_by_name FROM products p 
             LEFT JOIN users u ON p.created_by = u.id 
             WHERE LOWER(p.name) LIKE ? 
             ORDER BY p.name ASC",
            ['%' . strtolower($query) . '%']
        );
    }

    public function update($id, $data)
    {
        $user = Auth::getCurrentUser();

        $this->db->update('products', $data, 'id = ?', [$id]);

        $changedFields = implode(', ', array_keys($data));
        AuditLog::log($user['id'], 'PRODUCT_UPDATED', "Product ID $id updated: $changedFields");

        return true;
    }

    public function updateStock($id, $quantity)
    {
        $product = $this->getById($id);
        $newStock = $product['stock'] + $quantity;

        if ($newStock < 0) {
            return ['success' => false, 'message' => 'Insufficient stock'];
        }

        $user = Auth::getCurrentUser();

        $this->db->update('products', ['stock' => $newStock], 'id = ?', [$id]);

        $action = $quantity > 0 ? 'STOCK_ADDED' : 'STOCK_REMOVED';
        $description = $quantity > 0
            ? "Added $quantity units to {$product['name']}"
            : "Removed " . abs($quantity) . " units from {$product['name']}";

        AuditLog::log($user['id'], $action, $description);

        return ['success' => true, 'newStock' => $newStock];
    }

    public function getLowStockProducts()
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name as created_by_name FROM products p 
             LEFT JOIN users u ON p.created_by = u.id 
             WHERE p.stock <= p.min_alert 
             ORDER BY p.stock ASC"
        );
    }

    public function getExpiringProducts($days = 30)
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name as created_by_name FROM products p 
             LEFT JOIN users u ON p.created_by = u.id 
             WHERE p.expiry_date IS NOT NULL 
             AND DATE(p.expiry_date) <= DATE_ADD(NOW(), INTERVAL ? DAY)
             AND DATE(p.expiry_date) > NOW()
             ORDER BY p.expiry_date ASC",
            [$days]
        );
    }

    public function getExpiredProducts()
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name as created_by_name FROM products p 
             LEFT JOIN users u ON p.created_by = u.id 
             WHERE p.expiry_date IS NOT NULL 
             AND DATE(p.expiry_date) < NOW()
             ORDER BY p.expiry_date ASC"
        );
    }

    public function delete($id)
    {
        $product = $this->getById($id);
        $user = Auth::getCurrentUser();

        $this->db->delete('products', 'id = ?', [$id]);

        AuditLog::log($user['id'], 'PRODUCT_DELETED', "Product '{$product['name']}' (ID: $id) deleted");

        return true;
    }
}

<?php

namespace StoreKeeper;

class AuditLog
{
    public static function log($userId, $action, $description)
    {
        try {
            $db = Database::getInstance();
            $db->insert('audit_logs', [
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            error_log('Audit Log Error: ' . $e->getMessage());
        }
    }

    public static function getLogs($limit = 100, $offset = 0)
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT al.*, u.name, u.username FROM audit_logs al 
             JOIN users u ON al.user_id = u.id 
             ORDER BY al.created_at DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public static function getLogsByAction($action, $limit = 50)
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT al.*, u.name, u.username FROM audit_logs al 
             JOIN users u ON al.user_id = u.id 
             WHERE al.action = ? 
             ORDER BY al.created_at DESC LIMIT ?",
            [$action, $limit]
        );
    }

    public static function getLogsByUser($userId, $limit = 50)
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT al.*, u.name, u.username FROM audit_logs al 
             JOIN users u ON al.user_id = u.id 
             WHERE al.user_id = ? 
             ORDER BY al.created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public static function getLogsByDateRange($startDate, $endDate, $limit = 500)
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT al.*, u.name, u.username FROM audit_logs al 
             JOIN users u ON al.user_id = u.id 
             WHERE DATE(al.created_at) BETWEEN ? AND ? 
             ORDER BY al.created_at DESC LIMIT ?",
            [$startDate, $endDate, $limit]
        );
    }
}

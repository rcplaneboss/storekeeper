<?php

namespace StoreKeeper\Models;

use StoreKeeper\Database;
use StoreKeeper\AuditLog;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($name, $username, $password, $role = 'staff')
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $userId = $this->db->insert('users', [
            'name' => $name,
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        AuditLog::log($userId, 'USER_CREATED', "User $username created with role $role");

        return $userId;
    }

    public function getById($id)
    {
        return $this->db->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function getByUsername($username)
    {
        return $this->db->fetchOne("SELECT * FROM users WHERE username = ?", [$username]);
    }

    public function getAll()
    {
        return $this->db->fetchAll("SELECT id, name, username, role, created_at FROM users ORDER BY created_at DESC");
    }

    public function update($id, $data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        $this->db->update('users', $data, 'id = ?', [$id]);
        AuditLog::log($id, 'USER_UPDATED', "User ID $id updated");

        return true;
    }

    public function changePassword($id, $oldPassword, $newPassword)
    {
        $user = $this->getById($id);

        if (!password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $this->db->update('users', ['password' => $hashedPassword], 'id = ?', [$id]);

        AuditLog::log($id, 'PASSWORD_CHANGED', "Password changed for user ID $id");

        return ['success' => true, 'message' => 'Password changed successfully'];
    }
}

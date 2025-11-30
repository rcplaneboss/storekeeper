<?php

namespace StoreKeeper;

class Auth
{
    private static $currentUser = null;
    const SESSION_KEY = 'storekeeper_user';
    const SESSION_ADMIN_PIN = 'admin_pin_verified';

    public static function login($username, $password)
    {
        $db = Database::getInstance();
        $user = $db->fetchOne("SELECT * FROM users WHERE username = ?", [$username]);

        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid password', 'pass' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 10])];
        }

        $_SESSION[self::SESSION_KEY] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'username' => $user['username'],
            'role' => $user['role'],
            'logged_in_at' => time()
        ];

        // Log activity
        AuditLog::log($user['id'], 'LOGIN', "User {$user['username']} logged in");

        return ['success' => true, 'message' => 'Login successful', 'user' => $_SESSION[self::SESSION_KEY]];
    }

    public static function logout()
    {
        if (isset($_SESSION[self::SESSION_KEY])) {
            $userId = $_SESSION[self::SESSION_KEY]['id'];
            AuditLog::log($userId, 'LOGOUT', "User logged out");
            unset($_SESSION[self::SESSION_KEY]);
        }
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    public static function isLoggedIn()
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    public static function getCurrentUser()
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    public static function isAdmin()
    {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'admin';
    }

    public static function isStaff()
    {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'staff';
    }

    public static function requireLogin()
    {
        if (!self::isLoggedIn()) {
            http_response_code(401);
            exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit(json_encode(['success' => false, 'message' => 'Admin access required']));
        }
    }

    public static function verifyAdminPIN($pin, $adminPin)
    {
        if ($pin !== $adminPin) {
            return false;
        }
        $_SESSION[self::SESSION_ADMIN_PIN] = true;
        $_SESSION[self::SESSION_ADMIN_PIN . '_time'] = time();
        return true;
    }

    public static function isAdminPINVerified()
    {
        if (!isset($_SESSION[self::SESSION_ADMIN_PIN])) {
            return false;
        }

        $verifiedTime = $_SESSION[self::SESSION_ADMIN_PIN . '_time'] ?? 0;
        $timeout = 30 * 60; // 30 minutes

        if (time() - $verifiedTime > $timeout) {
            unset($_SESSION[self::SESSION_ADMIN_PIN]);
            unset($_SESSION[self::SESSION_ADMIN_PIN . '_time']);
            return false;
        }

        return true;
    }

    public static function getSessionTimeout()
    {
        $timeout = getenv('SESSION_TIMEOUT') ?: 3600;
        $lastActivity = $_SESSION[self::SESSION_KEY]['logged_in_at'] ?? time();

        if (time() - $lastActivity > $timeout) {
            self::logout();
            return true; // Session expired
        }

        return false;
    }

    public static function requirePIN()
    {
        self::requireAdmin();
        if (!self::isAdminPINVerified()) {
            http_response_code(403);
            exit(json_encode(['success' => false, 'message' => 'PIN verification required']));
        }
    }

    public static function createUser($name, $username, $password, $role = 'staff')
    {
        $db = Database::getInstance();
        $existing = $db->fetchOne("SELECT id FROM users WHERE username = ?", [$username]);

        if ($existing) {
            return ['success' => false, 'message' => 'Username already exists'];
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

        $userId = $db->insert('users', [
            'name' => $name,
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        AuditLog::log(self::getCurrentUser()['id'], 'USER_CREATED', "User '$username' created with role '$role'");

        return ['success' => true, 'userId' => $userId, 'message' => 'User created successfully'];
    }

    public static function getUsers()
    {
        $db = Database::getInstance();
        return $db->fetchAll("SELECT id, name, username, role, created_at FROM users ORDER BY created_at DESC");
    }

    public static function updateUserPassword($userId, $newPassword)
    {
        $db = Database::getInstance();
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);
        $db->update('users', ['password' => $hashedPassword], 'id = ?', [$userId]);

        AuditLog::log(self::getCurrentUser()['id'], 'PASSWORD_RESET', "Password reset for user ID $userId");

        return ['success' => true, 'message' => 'Password updated successfully'];
    }
}

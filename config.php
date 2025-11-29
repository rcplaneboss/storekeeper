<?php
/**
 * Configuration file for StoreKeeper Guard
 */

return array(
    'app' => array(
        'name' => getenv('APP_NAME') ?: 'StoreKeeper Guard',
        'env' => getenv('APP_ENV') ?: 'production',
        'debug' => getenv('APP_ENV') === 'development',
    ),

    'database' => array(
        'host' => getenv('DB_HOST') ?: 'localhost',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'name' => getenv('DB_NAME') ?: 'storekeeper_guard',
        'port' => getenv('DB_PORT') ?: 3306,
    ),

    'auth' => array(
        'session_timeout' => getenv('SESSION_TIMEOUT') ?: 3600,
        'jwt_secret' => getenv('JWT_SECRET') ?: 'change-me-in-production',
        'pin_length' => getenv('PIN_LENGTH') ?: 4,
        'pin_timeout' => 30 * 60,
    ),

    'security' => array(
        'password_min_length' => 8,
        'max_login_attempts' => 5,
        'lockout_duration' => 15 * 60,
        'enable_2fa' => false,
    ),

    'pagination' => array(
        'default_per_page' => 50,
        'max_per_page' => 500,
    ),

    'reports' => array(
        'auto_send_to_owner' => true,
        'send_time' => '22:00',
    ),

    'alerts' => array(
        'low_stock_threshold' => 10,
        'expiry_warning_days' => 30,
        'email_on_alert' => false,
    ),

    'features' => array(
        'offline_mode' => true,
        'auto_sync_interval' => 5 * 60,
        'audit_logging' => true,
        'export_reports' => true,
    ),
);

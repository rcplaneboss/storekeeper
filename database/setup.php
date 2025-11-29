<?php
/**
 * Setup script for StoreKeeper Guard System
 * Run this to initialize the database
 */

require_once __DIR__ . '/../src/Database.php';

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

use StoreKeeper\Database;

$db = Database::getInstance();
$conn = $db->getConnection();

// Read and execute schema
$schema = file_get_contents(__DIR__ . '/schema.sql');
$statements = array_filter(array_map('trim', explode(';', $schema)));

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if (!$conn->query($statement)) {
            die('Error executing statement: ' . $conn->error);
        }
    }
}

echo "Database initialized successfully!\n";
echo "Admin credentials: username=admin, password=admin123\n";
echo "Staff credentials: username=staff, password=staff123\n";

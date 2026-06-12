<?php
// backend/config/database.php

$host = 'localhost';
$db = 'geekrepairpro';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    if (!defined('DB_BYPASSED')) {
        define('DB_BYPASSED', false);
    }
} catch (PDOException $e) {
    error_log('Database connection failure: ' . $e->getMessage());
    if (!defined('DB_BYPASSED')) {
        define('DB_BYPASSED', true);
    }

    http_response_code(500);
    exit('Database connection failed. Please start MySQL in XAMPP and import the geekrepairpro database.');
}

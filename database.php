<?php
declare(strict_types=1);

$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    http_response_code(500);
    exit('Database configuration is missing. Copy config.example.php to config.php and add your database details.');
}
$config = require $configPath;

$host = $config['db_host'] ?? 'localhost';
$db   = $config['db_name'] ?? '';
$user = $config['db_user'] ?? '';
$pass = $config['db_pass'] ?? '';
$charset = $config['db_charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Unable to connect to the database. Check your configuration and try again.');
}

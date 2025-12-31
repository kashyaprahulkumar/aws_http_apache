<?php
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';   // fallback for local dev
$port = $_ENV['DB_PORT'] ?? 3306;
$db   = $_ENV['DB_NAME'] ?? 'project';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? 'rajree';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    die('DB: ' . $e->getMessage());
}
session_start();
?>

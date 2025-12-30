<?php
$host = 'db.cr68e8qamuya.eu-north-1.rds.amazonaws.com';   // e.g. db.cr68e8qamuya.eu-north-1.rds.amazonaws.com
$db   = 'project';
$user = 'admin';
$pass = '9702345645';
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
session_start();
?>

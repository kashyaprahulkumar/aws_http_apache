<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$user, $hash]);
        header("Location: index.html?registered=1");
    } catch (PDOException $e) {
        echo "Username already taken.";
    }
}
?>

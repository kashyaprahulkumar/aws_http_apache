<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    if ($user === '') {
        die('Username cannot be empty.');
    }
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$user, $hash]);
        header("Location: index.html?registered=1");
        exit;
    } catch (PDOException $e) {
        // 23000 = duplicate entry (unique constraint)
        if ($e->errorInfo[1] === '23000') {
            echo "Username already taken.";
        } else {
            echo "Error: " . $e->getMessage();   // show real error while developing
        }
    }
}
?>

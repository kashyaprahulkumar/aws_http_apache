<?php
require 'config.php';
if (!isset($_SESSION['uid'])) {
    header("Location: index.html");
    exit;
}
?>
<!doctype html>
<title>Welcome</title>
<h2>Welcome, you are logged in!</h2>
<a href="logout.php">Logout</a>

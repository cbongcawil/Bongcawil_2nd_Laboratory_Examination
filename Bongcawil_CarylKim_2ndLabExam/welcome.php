<?php
require 'functions.php';
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Hello, <?= e($_SESSION['user']) ?>!</h1>
        <div class="message success">Login successful.</div>
        <p class="switch"><a href="logout.php">Log out</a></p>
    </div>
</body>
</html>
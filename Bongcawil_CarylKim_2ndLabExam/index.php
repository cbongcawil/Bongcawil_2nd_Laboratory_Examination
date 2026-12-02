<?php
require 'functions.php';

$errors = [];
$email = '';
$success = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (!$errors) {
        $users = get_users();
        if (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
            $_SESSION['user'] = $users[$email]['name'];
            header('Location: welcome.php');
            exit;
        }
        $errors[] = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Log in to your account</p>

        <?php if ($success): ?>
            <div class="message success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <div class="message error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">

            <button type="submit">Log In</button>
        </form>

        <p class="switch">Don't have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>
<?php
require 'functions.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') {
        $errors[] = 'Full name is required.';
    }
    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one letter and one number.';
    }
    if ($confirm === '') {
        $errors[] = 'Please confirm your password.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $users = get_users();
        if (isset($users[$email])) {
            $errors[] = 'This email is already registered.';
        } else {
            $users[$email] = [
                'name' => $name,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            save_users($users);
            $_SESSION['flash'] = 'Registration successful! You can now log in.';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Create Account</h1>
        <p class="subtitle">Sign up to get started</p>

        <?php foreach ($errors as $error): ?>
            <div class="message error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST" novalidate>
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" placeholder="Juan Dela Cruz">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters">

            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" placeholder="Re-enter your password">

            <button type="submit">Register</button>
        </form>

        <p class="switch">Already have an account? <a href="index.php">Log in</a></p>
    </div>
</body>
</html>
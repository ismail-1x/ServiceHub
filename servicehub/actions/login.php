<?php

require_once __DIR__ . '/../app/csrf.php';
require_once __DIR__ . '/../app/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($email) || !is_string($password)) {
    http_response_code(400);
    exit('Invalid input.');
}

$email = trim($email);

if ($email === '' || $password === '') {
    header('Location: ../auth/login.php?error=empty', true, 303);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 150
    || strlen($password) > 72) {
    header('Location: ../auth/login.php?error=invalid', true, 303);
    exit;
}

try {
    $pdo = require __DIR__ . '/../config/database.php';

    $user = findUserByEmail($pdo, $email);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        header('Location: ../auth/login.php?error=invalid', true, 303);
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    if ($user['role'] === 'provider') {
        header('Location: ../provider/dashboard.php', true, 303);
    } else {
        header('Location: ../customer/dashboard.php', true, 303);
    }

    exit;

} catch (Throwable $e) {
    error_log('Login failed: ' . get_class($e));

    header('Location: ../auth/login.php?error=failed', true, 303);
    exit;
}

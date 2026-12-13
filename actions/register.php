<?php

require_once '../app/csrf.php';
require_once '../app/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Read form values safely.
function postValue($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

$name = trim(postValue('name'));
$email = trim(postValue('email'));
$password = postValue('password');
$confirmPassword = postValue('confirm_password');
$role = postValue('role');

// Preserve safe values if registration fails.
$_SESSION['old'] = [
    'name' => strlen($name) <= 400 ? $name : '',
    'email' => strlen($email) <= 150 ? $email : '',
    'role' => $role === 'provider' ? 'provider' : 'customer'
];

// Redirect when there is an error.
function registerError($error) {
    header('Location: ../auth/register.php?error=' . $error, true, 303);
    exit;
}

// Validate input.
if ($name === '' || $email === '' || $password === '') {
    registerError('empty');
}

if (mb_strlen($name) > 100) {
    registerError('name_invalid');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 150) {
    registerError('email_invalid');
}

if (mb_strlen($password) < 8) {
    registerError('password_short');
}

if (strlen($password) > 72 || str_contains($password, "\0")) {
    registerError('password_invalid');
}

if ($password !== $confirmPassword) {
    registerError('password_mismatch');
}

if (!in_array($role, ['customer', 'provider'], true)) {
    registerError('role_invalid');
}

try {
    $pdo = require '../config/database.php';

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    createUser($pdo, $name, $email, $passwordHash, $role);

} catch (PDOException $e) {

    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        registerError('email_taken');
    }

    error_log('Registration database error: ' . $e->getCode());
    registerError('failed');

} catch (Throwable $e) {
    error_log('Registration failed: ' . get_class($e));
    registerError('failed');
}

unset($_SESSION['old']);

header('Location: ../auth/login.php?registered=1', true, 303);
exit;
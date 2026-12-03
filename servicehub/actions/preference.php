<?php

require_once '../app/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$view = $_POST['view'] ?? '';

if (!in_array($view, ['cards', 'list'], true)) {
    http_response_code(400);
    exit('Invalid preference.');
}

setcookie('service_view', $view, [
    'expires' => time() + (30 * 24 * 60 * 60),
    'path' => '/servicehub/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off'
]);

header('Location: ../services.php', true, 303);
exit;
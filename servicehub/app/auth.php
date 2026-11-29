<?php

require_once __DIR__ . '/csrf.php';

function requireLogin() {

    if (!isset($_SESSION['user_id'])) {
        header('Location: /servicehub/auth/login.php?error=login_required');
        exit;
    }
}

function requireRole($role) {

    requireLogin();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}

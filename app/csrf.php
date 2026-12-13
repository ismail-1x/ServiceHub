<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off'
    ]);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


function csrf_valid($token) {

    if (!is_string($token)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}
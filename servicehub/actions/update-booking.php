<?php

require_once '../app/auth.php';
require_once '../app/appointments.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$role = $_SESSION['role'];

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid appointment.');
}

if (!in_array($role, ['customer', 'provider'], true)) {
    http_response_code(403);
    exit('Access denied.');
}

if (!in_array($status, ['confirmed', 'cancelled', 'completed'], true)) {
    http_response_code(400);
    exit('Invalid status.');
}

try {

    $pdo = require '../config/database.php';

    $updated = updateAppointment(
        $pdo,
        $id,
        $_SESSION['user_id'],
        $role,
        $status
    );

    if ($updated) {
        $_SESSION['appointment_message'] = 'Appointment updated.';
    } else {
        $_SESSION['appointment_error'] =
            'This appointment cannot be updated.';
    }

} catch (Throwable $e) {

    error_log('Appointment update failed: ' . $e->getCode());

    $_SESSION['appointment_error'] =
        'Unable to update appointment.';
}

header('Location: ../' . $role . '/appointments.php', true, 303);
exit;
<?php

require_once '../app/auth.php';
require_once '../app/availability.php';

requireRole('provider');

date_default_timezone_set('Europe/Vilnius');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

function availabilityError($message, $field = 'general') {

    $_SESSION['availability_error'] = [
        $field => $message
    ];

    header('Location: ../provider/availability.php', true, 303);
    exit;
}

// Validate date and time format.
function readTime($value) {

    if (!is_string($value)) {
        return false;
    }

    $date = DateTime::createFromFormat('!Y-m-d\TH:i', $value);

    if (!$date || $date->format('Y-m-d\TH:i') !== $value) {
        return false;
    }

    return $date;
}

$action = $_POST['action'] ?? '';
$providerId = $_SESSION['user_id'];

$pdo = null;

try {

    $pdo = require '../config/database.php';

    if ($action === 'add') {

        $start = readTime($_POST['start_time'] ?? '');
        $end = readTime($_POST['end_time'] ?? '');

        $_SESSION['availability_old'] = [
            'start_time' => $start ? $start->format('Y-m-d\TH:i') : '',
            'end_time' => $end ? $end->format('Y-m-d\TH:i') : ''
        ];

        if (!$start || $start->getTimestamp() <= time()) {
            availabilityError('Select a future start time.', 'start');
        }

        if (!$end || $end <= $start) {
            availabilityError('End time must be after start time.', 'end');
        }

        $added = addAvailability(
            $pdo,
            $providerId,
            $start->format('Y-m-d H:i:s'),
            $end->format('Y-m-d H:i:s')
        );

        if (!$added) {
            availabilityError('This time overlaps an existing slot.', 'start');
        }

        $message = 'Time slot added successfully.';

    } elseif ($action === 'toggle' || $action === 'delete') {

        $id = filter_var(
            $_POST['id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            availabilityError('Invalid time slot.');
        }

        if ($action === 'toggle') {

            $changed = toggleAvailability($pdo, $id, $providerId);
            $message = 'Availability updated.';

        } else {

            if (($_POST['confirm'] ?? '') !== 'yes') {
                availabilityError('Please confirm deletion.');
            }

            $changed = deleteAvailability($pdo, $id, $providerId);
            $message = 'Time slot deleted.';
        }

        if (!$changed) {
            http_response_code(404);
            exit('Time slot not found.');
        }

    } else {
        http_response_code(400);
        exit('Invalid action.');
    }

} catch (Throwable $e) {

    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof PDOException
        && (int) ($e->errorInfo[1] ?? 0) === 1451) {
        availabilityError('Cannot delete a slot with appointments.');
    }

    error_log('Availability error: ' . $e->getCode());

    availabilityError('Unable to complete the request.');
}

unset($_SESSION['availability_old']);
unset($_SESSION['availability_error']);

$_SESSION['availability_success'] = $message;

header('Location: ../provider/availability.php', true, 303);
exit;

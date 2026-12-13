<?php

require_once '../app/auth.php';
require_once '../app/appointments.php';

requireRole('customer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$serviceId = filter_var(
    $_POST['service_id'] ?? '', FILTER_VALIDATE_INT
);

$slotId = filter_var(
    $_POST['availability_id'] ?? '', FILTER_VALIDATE_INT
);

if (!$serviceId || $serviceId < 1) {
    http_response_code(400);
    exit('Invalid service.');
}

function bookingError($serviceId, $message, $slotId = 0) {

    $_SESSION['booking_error'] = $message;
    $_SESSION['booking_service'] = $serviceId;
    $_SESSION['booking_slot'] = $slotId;

    header(
        'Location: ../customer/book.php?id=' . $serviceId,
        true,
        303
    );

    exit;
}

if (!$slotId || $slotId < 1) {
    bookingError($serviceId, 'Select a valid time slot.');
}

$pdo = null;

try {

    $pdo = require '../config/database.php';

    $booked = bookAppointment(
        $pdo,
        $_SESSION['user_id'],
        $serviceId,
        $slotId
    );

    if (!$booked) {
        bookingError($serviceId, 'This time slot is unavailable.');
    }

} catch (Throwable $e) {

    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof PDOException
        && (int) ($e->errorInfo[1] ?? 0) === 1062) {

        bookingError($serviceId, 'This slot is already booked.');
    }

    error_log('Booking failed: ' . $e->getCode());

    bookingError($serviceId, 'Unable to book appointment.', $slotId);
}

unset($_SESSION['booking_error']);
unset($_SESSION['booking_service']);
unset($_SESSION['booking_slot']);

$_SESSION['booking_success'] = 'Appointment booked successfully.';

header('Location: ../customer/appointments.php', true, 303);
exit;
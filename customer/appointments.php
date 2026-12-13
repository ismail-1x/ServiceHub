<?php

require_once '../app/auth.php';
require_once '../app/services.php';
require_once '../app/appointments.php';

requireRole('customer');

try {

    $pdo = require '../config/database.php';

    $appointments = getCustomerAppointments(
        $pdo,
        $_SESSION['user_id']
    );

} catch (Throwable $e) {

    error_log('Appointment loading failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to load appointments.');
}

$message = $_SESSION['booking_success'] ?? '';
unset($_SESSION['booking_success']);

$pageTitle = 'My Appointments';

$notice = $_SESSION['appointment_message'] ?? '';
$error = $_SESSION['appointment_error'] ?? '';

unset($_SESSION['appointment_message']);
unset($_SESSION['appointment_error']);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>My Appointments</h2>


    <?php if ($message): ?>
        <p class="message message-success" role="status"><?= serviceEscape($message) ?></p>
    <?php endif; ?>

    <?php if ($notice): ?>
        <p class="message message-success" role="status"><?= serviceEscape($notice) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="message message-error" role="alert"><?= serviceEscape($error) ?></p>
    <?php endif; ?>

    <?php if (empty($appointments)): ?>
        <p class="empty-state">You have no appointments yet.</p>
    <?php endif; ?>

    <?php foreach ($appointments as $appointment): ?>

        <article class="appointment-card">

            <h3><?= serviceEscape($appointment['title']) ?></h3>

            <p>Start: <?= serviceEscape($appointment['start_time']) ?></p>

            <p>End: <?= serviceEscape($appointment['end_time']) ?></p>

            <p>Price: €<?= number_format($appointment['total_price'], 2) ?></p>

            <p>Status: <span class="status status-<?= serviceEscape($appointment['status']) ?>"><?= serviceEscape($appointment['status']) ?></span></p>
            <?php if (
                in_array($appointment['status'], ['pending', 'confirmed'])
                && $appointment['start_time'] > date('Y-m-d H:i:s')
                ): ?>
                <form method="post" action="../actions/update-booking.php">

                <input type="hidden" name="id"
                value="<?= (int) $appointment['id'] ?>">
                <input type="hidden" name="csrf_token"
                value="<?= serviceEscape($_SESSION['csrf_token']) ?>">
                <button type="submit" name="status" value="cancelled" class="button-danger">
                    Cancel Booking
                </button>
            </form>
            <?php endif; ?>

        </article>

    <?php endforeach; ?>

    <a href="../services.php" class="button">Browse Services</a>

</main>

<?php include '../includes/footer.php'; ?>

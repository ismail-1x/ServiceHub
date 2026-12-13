<?php

require_once '../app/auth.php';
require_once '../app/services.php';
require_once '../app/appointments.php';

requireRole('provider');

$pageTitle = 'Manage Appointments';

try {

    $pdo = require '../config/database.php';

    $appointments = getProviderAppointments(
        $pdo,
        $_SESSION['user_id']
    );

} catch (Throwable $e) {

    error_log('Appointment loading failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to load appointments.');
}

$message = $_SESSION['appointment_message'] ?? '';
$error = $_SESSION['appointment_error'] ?? '';

unset($_SESSION['appointment_message']);
unset($_SESSION['appointment_error']);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>Manage Appointments</h2>

    <?php if ($message): ?>
        <p class="message message-success" role="status"><?= serviceEscape($message) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="message message-error" role="alert"><?= serviceEscape($error) ?></p>
    <?php endif; ?>

    <?php if (empty($appointments)): ?>
        <p class="empty-state">No appointments received yet.</p>
    <?php endif; ?>

    <?php foreach ($appointments as $appointment): ?>

        <article class="appointment-card">

            <h3><?= serviceEscape($appointment['title']) ?></h3>

            <p>Customer: <?= serviceEscape($appointment['customer']) ?></p>

            <p>Start: <?= serviceEscape($appointment['start_time']) ?></p>

            <p>End: <?= serviceEscape($appointment['end_time']) ?></p>

            <p>Price: €<?= number_format($appointment['total_price'], 2) ?></p>

            <p>Status: <span class="status status-<?= serviceEscape($appointment['status']) ?>"><?= serviceEscape($appointment['status']) ?></span></p>

            <form method="post" action="../actions/update-booking.php">

                <input type="hidden" name="id"
                       value="<?= (int) $appointment['id'] ?>">

                <input type="hidden" name="csrf_token"
                       value="<?= serviceEscape($_SESSION['csrf_token']) ?>">

                <?php if (
                    $appointment['status'] === 'pending'
                    && $appointment['start_time'] > date('Y-m-d H:i:s')
                ): ?>

                    <button name="status" value="confirmed">
                        Confirm
                    </button>

                <?php endif; ?>

                <?php if (
                    $appointment['status'] === 'confirmed'
                    && $appointment['end_time'] <= date('Y-m-d H:i:s')
                ): ?>

                    <button name="status" value="completed">
                        Complete
                    </button>

                <?php endif; ?>

                <?php if (in_array(
                    $appointment['status'],
                    ['pending', 'confirmed']
                )): ?>

                    <button name="status" value="cancelled" class="button-danger">
                        Cancel
                    </button>

                <?php endif; ?>

            </form>

        </article>

    <?php endforeach; ?>

</main>

<?php include '../includes/footer.php'; ?>

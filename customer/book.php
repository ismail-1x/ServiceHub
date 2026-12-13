<?php

require_once '../app/auth.php';
require_once '../app/services.php';
require_once '../app/appointments.php';

requireRole('customer');

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid service.');
}

try {

    $pdo = require '../config/database.php';
    $service = getPublicService($pdo, $id);

    if (!$service) {
        http_response_code(404);
        exit('Service not found.');
    }

    $slots = getAvailableSlots($pdo, $service);

} catch (Throwable $e) {

    error_log('Booking page failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to load booking page.');
}

$error = '';
$oldSlot = 0;

if (($_SESSION['booking_service'] ?? 0) === $id) {
    $error = $_SESSION['booking_error'] ?? '';
    $oldSlot = $_SESSION['booking_slot'] ?? 0;
}

unset($_SESSION['booking_error']);
unset($_SESSION['booking_service']);
unset($_SESSION['booking_slot']);

$pageTitle = 'Book Service';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <section class="booking-summary">

    <h2>Book a Service</h2>

    <h3><?= serviceEscape($service['title']) ?></h3>

    <p>Provider: <?= serviceEscape($service['provider']) ?></p>

    <p>Price: €<?= number_format($service['price'], 2) ?></p>

    <p>Duration: <?= (int) $service['duration_minutes'] ?> minutes</p>

    </section>

    <?php if ($error): ?>
        <p id="booking-error" class="message message-error" role="alert">
            <?= serviceEscape($error) ?>
        </p>
    <?php endif; ?>

    <?php if (empty($slots)): ?>

        <p class="empty-state">No available time slots.</p>

    <?php else: ?>

        <form method="post" action="../actions/book.php" class="form-box">

            <input type="hidden" name="service_id"
                   value="<?= $id ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= serviceEscape($_SESSION['csrf_token']) ?>">

            <label for="slot">Choose an available time</label>

            <select id="slot" name="availability_id" required
                    <?= $error ? 'aria-describedby="booking-error"' : '' ?>>

                <option value="">Select a time slot</option>

                <?php foreach ($slots as $slot): ?>

                    <option value="<?= (int) $slot['id'] ?>"
                        <?= $oldSlot == $slot['id'] ? 'selected' : '' ?>>

                        <?= serviceEscape($slot['start_time']) ?>
                        -
                        <?= serviceEscape($slot['end_time']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Confirm Booking</button>

        </form>

    <?php endif; ?>

    <a href="../services.php" class="back-link">Back to Services</a>

</main>

<?php include '../includes/footer.php'; ?>

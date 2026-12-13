<?php

require_once '../app/auth.php';
require_once '../app/availability.php';

requireRole('provider');

$pageTitle = 'My Availability';

try {

    $pdo = require '../config/database.php';

    $slots = getAvailability($pdo, $_SESSION['user_id']);

} catch (Throwable $e) {
    error_log('Availability loading failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load availability.');
}

$errors = $_SESSION['availability_error'] ?? [];
$message = $_SESSION['availability_success'] ?? '';
$old = $_SESSION['availability_old'] ?? [];

unset($_SESSION['availability_error']);
unset($_SESSION['availability_success']);
unset($_SESSION['availability_old']);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>My Availability</h2>

    <?php if ($message): ?>
        <p class="message message-success" role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($errors): ?>
        <p class="message message-error" role="alert">
            <?= htmlspecialchars($errors['general']
                ?? 'Please correct the time slot.') ?>
        </p>
    <?php endif; ?>

    <section>

    <h3>Add Time Slot</h3>

    <p>All times are in Lithuanian local time.</p>

    <form method="post" action="../actions/availability.php">

        <input type="hidden" name="action" value="add">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label for="start">Start time</label>
        <input type="datetime-local" id="start"
               name="start_time"
               value="<?= htmlspecialchars($old['start_time'] ?? '') ?>"
               aria-describedby="start-error" required>

        <p id="start-error">
            <?= htmlspecialchars($errors['start'] ?? '') ?>
        </p>

        <label for="end">End time</label>
        <input type="datetime-local" id="end"
               name="end_time"
               value="<?= htmlspecialchars($old['end_time'] ?? '') ?>"
               aria-describedby="end-error" required>

        <p id="end-error">
            <?= htmlspecialchars($errors['end'] ?? '') ?>
        </p>

        <button type="submit">Add Time Slot</button>

    </form>

    </section>

    <h3>My Time Slots</h3>

    <?php if (empty($slots)): ?>
        <p class="empty-state">No time slots added yet.</p>
    <?php endif; ?>

    <?php foreach ($slots as $slot): ?>

        <article class="availability-card">

            <p>
                Start: <?= htmlspecialchars($slot['start_time']) ?>
            </p>

            <p>
                End: <?= htmlspecialchars($slot['end_time']) ?>
            </p>

            <p>
                Booking setting:
                <?= $slot['is_available'] ? 'Open' : 'Closed' ?>
            </p>

            <form method="post" action="../actions/availability.php">

                <input type="hidden" name="action" value="toggle">

                <input type="hidden" name="id"
                       value="<?= (int) $slot['id'] ?>">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit">
                    <?= $slot['is_available'] ? 'Close Slot' : 'Open Slot' ?>
                </button>

            </form>

            <form method="post" action="../actions/availability.php">

                <input type="hidden" name="action" value="delete">

                <input type="hidden" name="id"
                       value="<?= (int) $slot['id'] ?>">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <label>
                    <input type="checkbox" name="confirm"
                           value="yes" required>
                    Confirm deletion of this slot
                </label>

                <button type="submit" class="button-danger">Delete</button>

            </form>

        </article>

    <?php endforeach; ?>

</main>

<?php include '../includes/footer.php'; ?>

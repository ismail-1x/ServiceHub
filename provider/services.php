<?php

require_once '../app/auth.php';
require_once '../app/services.php';

requireRole('provider');

$pageTitle = 'My Services';

try {
    $pdo = require '../config/database.php';
    $services = getProviderServices($pdo, $_SESSION['user_id']);
} catch (Throwable $e) {
    error_log('Service loading failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load services.');
}

$message = $_SESSION['service_success'] ?? '';
unset($_SESSION['service_success']);
$error = $_SESSION['service_list_error'] ?? '';
unset($_SESSION['service_list_error']);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>My Services</h2>

    <a href="add-service.php" class="button">Add New Service</a>

    <?php if ($message): ?>
        <p class="message message-success" role="status"><?= serviceEscape($message) ?></p>
    <?php endif; ?>

    <?php if (empty($services)): ?>
        <p class="empty-state">No services added yet.</p>
    <?php endif; ?>

    <?php foreach ($services as $service): ?>

        <article class="service-card">

            <h3><?= serviceEscape($service['title']) ?></h3>

            <p><?= serviceEscape($service['category']) ?></p>

            <p><?= serviceEscape($service['description']) ?></p>

            <p>Price: €<?= number_format($service['price'], 2) ?></p>

            <p>Duration: <?= (int) $service['duration_minutes'] ?> minutes</p>

            <p>Location: <?= serviceEscape($service['location']) ?></p>

            <div class="card-actions">
                <a href="add-service.php?id=<?= (int) $service['id'] ?>" class="button">
                    Edit
                </a>

                <a href="delete-service.php?id=<?= (int) $service['id'] ?>" class="button button-danger">
                    Delete
                </a>
            </div>

           <?php if ($error): ?>
            <p class="message message-error" role="alert">
                <?= serviceEscape($error) ?>
            </p>
            <?php endif; ?>

        </article>

    <?php endforeach; ?>

</main>

<?php include '../includes/footer.php'; ?>

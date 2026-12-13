<?php

require_once 'app/services.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid service ID.');
}

try {
    $pdo = require 'config/database.php';

    $service = getPublicService($pdo, $id);

} catch (Throwable $e) {
    error_log('Service loading failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load service.');
}

if (!$service) {
    http_response_code(404);
    exit('Service not found.');
}

$pageTitle = $service['title'];

include 'includes/header.php';
include 'includes/navbar.php';

?>

<main>

    <a href="services.php" class="back-link">Back to Services</a>

    <section class="service-details">

    <h2><?= serviceEscape($service['title']) ?></h2>

    <p>Provider: <?= serviceEscape($service['provider']) ?></p>

    <p>Category: <?= serviceEscape($service['category']) ?></p>

    <p><?= serviceEscape($service['description']) ?></p>

    <p class="service-price">Price: €<?= number_format($service['price'], 2) ?></p>

    <p>Duration: <?= (int) $service['duration_minutes'] ?> minutes</p>

    <p>Location: <?= serviceEscape($service['location']) ?></p>

    <?php if (!isset($_SESSION['user_id'])): ?>

        <a href="auth/login.php" class="button">Log in to book</a>

    <?php elseif ($_SESSION['role'] === 'customer'): ?>

        <a href="customer/book.php?id=<?= (int) $service['id'] ?>" class="button">
            Book Now

        </a>

    <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

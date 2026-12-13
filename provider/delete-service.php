<?php

require_once '../app/auth.php';
require_once '../app/services.php';

requireRole('provider');

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid service ID.');
}

try {
    $pdo = require '../config/database.php';
    $service = getService($pdo, $id, $_SESSION['user_id']);
} catch (Throwable $e) {
    error_log('Service loading failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load service.');
}

if (!$service) {
    http_response_code(404);
    exit('Service not found.');
}

$pageTitle = 'Delete Service';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <section>

    <h2>Delete Service</h2>

    <p>Are you sure you want to delete this service?</p>

    <h3><?= serviceEscape($service['title']) ?></h3>

    <form method="post" action="../actions/delete-service.php">

        <input type="hidden" name="id" value="<?= $id ?>">

        <input type="hidden" name="csrf_token"
               value="<?= serviceEscape($_SESSION['csrf_token']) ?>">

        <button type="submit" class="button-danger">Confirm Delete</button>

        <a href="services.php" class="button button-light">Cancel</a>

    </form>

    </section>

</main>

<?php include '../includes/footer.php'; ?>
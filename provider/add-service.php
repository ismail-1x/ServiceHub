<?php

require_once '../app/auth.php';
require_once '../app/services.php';

requireRole('provider');

$id = 0;
$service = [];

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        exit('Invalid service ID.');
    }
}

$pageTitle = $id ? 'Edit Service' : 'Add Service';

try {
    $pdo = require '../config/database.php';
    $categories = getCategories($pdo);

    if ($id) {
        $service = getService($pdo, $id, $_SESSION['user_id']);

        if (!$service) {
            http_response_code(404);
            exit('Service not found.');
        }
    }

} catch (Throwable $e) {
    error_log('Service loading failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load service.');
}

$old = $service;
$error = '';

if (($_SESSION['service_form_id'] ?? null) === $id) {
    $old = $_SESSION['service_old'] ?? $service;
    $error = $_SESSION['service_error'] ?? '';
}

unset($_SESSION['service_old']);
unset($_SESSION['service_error']);
unset($_SESSION['service_form_id']);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2><?= $pageTitle ?></h2>

    <?php if ($error): ?>
        <p class="message message-error" role="alert">
            <?= serviceEscape($error) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="../actions/save-service.php" class="form-box">

        <input type="hidden" name="id" value="<?= $id ?>">

        <input type="hidden" name="csrf_token"
               value="<?= serviceEscape($_SESSION['csrf_token']) ?>">

        <label for="title">Service name</label>
        <input type="text" id="title" name="title"
               value="<?= serviceEscape($old['title'] ?? '') ?>"
               maxlength="150" required>

        <label for="category">Category</label>
        <select id="category" name="category_id" required>

            <option value="">Select category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= (int) $category['id'] ?>"
                    <?= ($old['category_id'] ?? '') == $category['id']
                        ? 'selected' : '' ?>>

                    <?= serviceEscape($category['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description"
                  maxlength="5000" required><?= serviceEscape($old['description'] ?? '') ?></textarea>

        <label for="price">Price (€)</label>
        <input type="number" id="price" name="price"
               min="0" max="99999999.99" step="0.01"
               value="<?= serviceEscape($old['price'] ?? '') ?>"
               required>

        <label for="duration">Duration (minutes)</label>
        <input type="number" id="duration" name="duration_minutes"
               min="1" max="1440"
               value="<?= serviceEscape($old['duration_minutes'] ?? '') ?>"
               required>

        <label for="location">Location</label>
        <input type="text" id="location" name="location"
               value="<?= serviceEscape($old['location'] ?? '') ?>"
               maxlength="150">

        <button type="submit">
        <?= $id ? 'Save Changes' : 'Add Service' ?>
        </button>

    </form>

    <a href="services.php" class="back-link">Back to My Services</a>

</main>

<?php include '../includes/footer.php'; ?>

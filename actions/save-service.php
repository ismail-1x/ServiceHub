<?php

require_once '../app/auth.php';
require_once '../app/services.php';

requireRole('provider');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$id = filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT);

if ($id === false || $id < 0) {
    http_response_code(400);
    exit('Invalid service ID.');
}

$_SESSION['service_form_id'] = $id;

function postValue($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$data = [
    'title' => postValue('title'),
    'category_id' => postValue('category_id'),
    'description' => postValue('description'),
    'price' => postValue('price'),
    'duration_minutes' => postValue('duration_minutes'),
    'location' => postValue('location')
];

// Preserve form values if something goes wrong.
foreach ($data as $key => $value) {
    $_SESSION['service_old'][$key] = mb_substr($value, 0, 5000);
}

function serviceError($message) {

    $_SESSION['service_error'] = $message;

    $id = $_SESSION['service_form_id'];

    header(
        'Location: ../provider/add-service.php'
        . ($id ? '?id=' . $id : ''),
        true,
        303
    );

    exit;
}

// Validate the submitted information.
if ($data['title'] === '' || mb_strlen($data['title']) > 150) {
    serviceError('Enter a service title of 1–150 characters.');
}

if ($data['description'] === '' || mb_strlen($data['description']) > 5000) {
    serviceError('Enter a description of 1–5000 characters.');
}

if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $data['price'])) {
    serviceError('Enter a valid price.');
}

if (!filter_var($data['duration_minutes'], FILTER_VALIDATE_INT)
    || $data['duration_minutes'] < 1
    || $data['duration_minutes'] > 1440) {
    serviceError('Enter a duration between 1 and 1440 minutes.');
}

if (mb_strlen($data['location']) > 150) {
    serviceError('Location cannot exceed 150 characters.');
}

if (!filter_var($data['category_id'], FILTER_VALIDATE_INT)
    || $data['category_id'] < 1) {
    serviceError('Select a valid category.');
}

try {
    $pdo = require '../config/database.php';

    if (!categoryExists($pdo, $data['category_id'])) {
        serviceError('Category does not exist.');
    }

    if ($id) {

    if (!getService($pdo, $id, $_SESSION['user_id'])) {
        http_response_code(404);
        exit('Service not found.');
    }

    updateService($pdo, $id, $_SESSION['user_id'], $data);

} else {

    createService($pdo, $_SESSION['user_id'], $data);

}

} catch (Throwable $e) {
    error_log('Service creation failed: ' . $e->getCode());
    serviceError('Unable to save service.');
}

unset($_SESSION['service_old']);
unset($_SESSION['service_error']);

$_SESSION['service_success'] = $id
    ? 'Service updated successfully.'
    : 'Service created successfully.';

unset($_SESSION['service_form_id']);

header('Location: ../provider/services.php', true, 303);
exit;
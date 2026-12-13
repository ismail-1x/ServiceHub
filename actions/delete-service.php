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

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid service ID.');
}

try {

    $pdo = require '../config/database.php';

    $deleted = deleteService(
        $pdo,
        $id,
        $_SESSION['user_id']
    );

    if (!$deleted) {
        http_response_code(404);
        exit('Service not found.');
    }

    $_SESSION['service_success'] = 'Service deleted successfully.';

} catch (PDOException $e) {

    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        $_SESSION['service_list_error'] =
            'Cannot delete a service that has appointments.';
    } else {
        error_log('Delete failed: ' . $e->getCode());

        $_SESSION['service_list_error'] =
            'Unable to delete service.';
    }

} catch (Throwable $e) {
    error_log('Delete failed: ' . get_class($e));

    $_SESSION['service_list_error'] =
        'Unable to delete service.';
}

header('Location: ../provider/services.php', true, 303);
exit;
<?php

try {
    $pdo = require __DIR__ . '/config/database.php';

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM services"
    );

    $totalServices = $stmt->fetchColumn();

} catch (Throwable $e) {
    error_log('ServiceHub database test failed: '
        . get_class($e) . ' - ' . $e->getCode());

    http_response_code(500);
    exit('Database connection failed.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Database Test</title>
</head>

<body>

    <h1>ServiceHub Database Test</h1>

    <p>Database connected successfully!</p>

    <p>
        Total services:
        <?= (int) $totalServices ?>
    </p>

</body>
</html>

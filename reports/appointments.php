<?php

require_once '../app/auth.php';
require_once '../app/appointments.php';
require_once '../app/services.php';

requireRole('provider');

$pageTitle = 'Appointment Report';

try {
    $pdo = require '../config/database.php';

    $providerId = $_SESSION['user_id'];

    $stats = getProviderStats($pdo, $providerId);

    $appointments = getProviderAppointments($pdo, $providerId);

} catch (Throwable $e) {

    error_log('Report failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to load report.');
}

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>Appointment Report</h2>

    <p>Provider: <?= serviceEscape($_SESSION['name']) ?></p>

    <p>Report date: <?= date('d/m/Y') ?></p>

    <section class="report-summary">

        <h3>Summary</h3>

        <p>Total appointments: <?= (int) $stats['total'] ?></p>

        <p>Completed appointments: <?= (int) $stats['completed'] ?></p>

        <p>
            Total completed booking revenue:
            €<?= number_format($stats['revenue'], 2) ?>
        </p>

        <p>
            Revenue is calculated by adding the recorded prices
            of all completed appointments.
        </p>

    </section>

    <h3>Appointment History</h3>

    <?php if (empty($appointments)): ?>

        <p>No appointments available.</p>

    <?php else: ?>

        <div class="table-container">

            <table>

                <caption>Provider appointment records</caption>

                <thead>
                    <tr>
                        <th scope="col">Service</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Date</th>
                        <th scope="col">Price</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($appointments as $item): ?>

                        <tr>
                            <td><?= serviceEscape($item['title']) ?></td>
                            <td><?= serviceEscape($item['customer']) ?></td>
                            <td><?= serviceEscape($item['start_time']) ?></td>
                            <td>€<?= number_format($item['total_price'], 2) ?></td>
                            <td><span class="status status-<?= serviceEscape($item['status']) ?>"><?= serviceEscape($item['status']) ?></span></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <p class="no-print">
        Press Ctrl + P to print or save this report as PDF.
    </p>

    <a href="/servicehub/reports/export.php" class="no-print button">
        Download CSV
    </a>

    <a class="no-print button button-light" href="../provider/dashboard.php">
        Back to Dashboard
    </a>

</main>

<?php include '../includes/footer.php'; ?>

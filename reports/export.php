<?php

require_once '../app/auth.php';
require_once '../app/appointments.php';

requireRole('provider');

try {

    $pdo = require '../config/database.php';

    $appointments = getProviderAppointments(
        $pdo,
        $_SESSION['user_id']
    );

} catch (Throwable $e) {

    error_log('Export failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to export appointments.');
}

// Prevent spreadsheet formula injection.
function csvText($value) {
    $value = (string) $value;

    if (preg_match('/^\s*[=+\-@]|^[\t\r\n]/u', $value)) {
        return "'" . $value;
    }

    return $value;
}

header('Content-Type: text/csv; charset=UTF-8');

header('Content-Disposition: attachment; filename="appointments.csv"');

header('Cache-Control: no-store');

$file = fopen('php://output', 'w');

// Column headings.
fputcsv($file, [
    'Service',
    'Customer',
    'Start Time',
    'End Time',
    'Price (EUR)',
    'Status'
], ',', '"', '');

// Appointment records.
foreach ($appointments as $item) {

    fputcsv($file, [
        csvText($item['title']),
        csvText($item['customer']),
        $item['start_time'],
        $item['end_time'],
        $item['total_price'],
        $item['status']
    ], ',', '"', '');

}

fclose($file);
exit;
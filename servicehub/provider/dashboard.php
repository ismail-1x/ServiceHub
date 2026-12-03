<?php

require_once __DIR__ . '/../app/auth.php';

requireRole('provider');

$pageTitle = 'Provider Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>
    <a href="services.php">Manage My Services</a>
    <a href="availability.php">Manage Availability</a>
    <a href="appointments.php">Manage Appointments</a>
    <a href="../reports/appointments.php">View Appointment Report</a>
    <h2>Provider Dashboard</h2>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
    </p>

    <p>Manage your services, availability and bookings.</p>

</main>

<?php include '../includes/footer.php'; ?>

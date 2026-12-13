<?php

require_once __DIR__ . '/../app/auth.php';

requireRole('provider');

$pageTitle = 'Provider Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <section>
        <h2>Provider Dashboard</h2>

        <p>
            Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
        </p>

        <p>Manage your services, availability and bookings.</p>
    </section>

    <div class="dashboard-links">
        <a href="services.php" class="button">Manage My Services</a>
        <a href="availability.php" class="button">Manage Availability</a>
        <a href="appointments.php" class="button">Manage Appointments</a>
        <a href="../reports/appointments.php" class="button">View Appointment Report</a>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

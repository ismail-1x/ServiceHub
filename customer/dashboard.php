<?php

require_once __DIR__ . '/../app/auth.php';

requireRole('customer');

$pageTitle = 'Customer Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <section>
        <h2>Customer Dashboard</h2>

        <p>
            Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
        </p>

        <p>Find services and manage your appointments.</p>
    </section>

    <div class="dashboard-links">
        <a href="../services.php" class="button">Browse Services</a>
        <a href="appointments.php" class="button">My Appointments</a>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

<?php

require_once __DIR__ . '/../app/auth.php';

requireRole('customer');

$pageTitle = 'Customer Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>Customer Dashboard</h2>
    <a href="../services.php">Browse Services</a>
    <a href="appointments.php">My Appointments</a>
    <p>
        Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
    </p>

    <p>Find services and manage your appointments.</p>

</main>

<?php include '../includes/footer.php'; ?>

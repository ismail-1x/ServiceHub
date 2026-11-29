<?php

require_once __DIR__ . '/../app/auth.php';

requireRole('provider');

$pageTitle = 'Provider Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';

?>

<main>

    <h2>Provider Dashboard</h2>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
    </p>

    <p>Manage your services, availability and bookings.</p>

</main>

<?php include '../includes/footer.php'; ?>

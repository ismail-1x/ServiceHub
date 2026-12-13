<?php
$pageTitle = "Home";

require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/navbar.php";
?>

    <main>

        <section class="hero">
            <h2>Welcome to ServiceHub</h2>

            <p>
                Find and book local services
                quickly and easily.
            </p>

            <a href="services.php" class="button">
                Get Services
            </a>

        </section>

        <section id="how-it-works">
            <h2>How It Works</h2>

            <ol>
                <li>Find a local service.</li>
                <li>Choose your appointment date.</li>
                <li>Manage your booking.</li>
            </ol>
        </section>


        

    </main>

  
<?php
require __DIR__ . "/includes/footer.php";
?>
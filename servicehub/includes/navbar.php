
<header>
    <h1>ServiceHub</h1>

    <nav aria-label="Main navigation">

        <a href="/servicehub/index.php">Home</a>

        <a href="/servicehub/services.php">Services</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <?php if ($_SESSION['role'] === 'provider'): ?>

                <a href="/servicehub/provider/dashboard.php">
                    Dashboard
                </a>

            <?php else: ?>

                <a href="/servicehub/customer/dashboard.php">
                    Dashboard
                </a>

            <?php endif; ?>

            <form method="post"
                  action="/servicehub/actions/logout.php">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit">Log out</button>

            </form>

        <?php else: ?>

            <a href="/servicehub/auth/login.php">Log in</a>

            <a href="/servicehub/auth/register.php">Register</a>

        <?php endif; ?>

    </nav>
</header>

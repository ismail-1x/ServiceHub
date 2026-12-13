<?php
$currentFile = basename($_SERVER['SCRIPT_NAME']);
$currentFolder = basename(dirname($_SERVER['SCRIPT_NAME']));
?>

<header>
    <h1>ServiceHub</h1>

    <nav aria-label="Main navigation">

        <a href="/servicehub/index.php"<?= $currentFile === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a>

        <a href="/servicehub/services.php"<?= ($currentFile === 'services.php' || $currentFile === 'service.php') && $currentFolder === 'servicehub' ? ' aria-current="page"' : '' ?>>Services</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <?php if ($_SESSION['role'] === 'provider'): ?>

                <a href="/servicehub/provider/dashboard.php"<?= $currentFolder === 'provider' || $currentFolder === 'reports' ? ' aria-current="page"' : '' ?>>
                    Dashboard
                </a>

            <?php else: ?>

                <a href="/servicehub/customer/dashboard.php"<?= $currentFolder === 'customer' ? ' aria-current="page"' : '' ?>>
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

            <a href="/servicehub/auth/login.php"<?= $currentFile === 'login.php' ? ' aria-current="page"' : '' ?>>Log in</a>

            <a href="/servicehub/auth/register.php"<?= $currentFile === 'register.php' ? ' aria-current="page"' : '' ?>>Register</a>

        <?php endif; ?>

    </nav>
</header>

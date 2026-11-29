<?php
require_once __DIR__ . '/../app/csrf.php';
$pageTitle = 'Log in';

$messages = [
    'empty'          => 'Please enter your email and password.',
    'invalid'        => 'Wrong email or password.',
    'login_required' => 'Please log in to see that page.',
    'failed'         => 'Login failed. Please try again.',
];

$error = $_GET['error'] ?? '';
if (!is_string($error)) {
    $error = '';
}

$justRegistered = isset($_GET['registered']);

include '../includes/header.php';
include '../includes/navbar.php';
?>

    <main>

        <section>
            <h2>Log in</h2>

            <?php if ($justRegistered): ?>
                <p class="message message-success" role="status">
                    Your account was created. You can log in now.
                </p>
            <?php endif; ?>

            <?php if (isset($messages[$error])): ?>
                <p class="message message-error" role="alert">
                    <?php echo $messages[$error]; ?>
                </p>
            <?php endif; ?>

            <!-- Ismail: this form is processed by actions/login.php -->
            <form method="post" action="/servicehub/actions/login.php">

                <label for="email">Email address</label>
                <input type="email" id="email" name="email" maxlength="150"
                       autocomplete="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       autocomplete="current-password" required>

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit">Log in</button>
            </form>

            <p>No account yet? <a href="/servicehub/auth/register.php">Register</a></p>
        </section>

    </main>

<?php include '../includes/footer.php'; ?>

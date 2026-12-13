
<?php
require_once '../app/csrf.php';

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$pageTitle = 'Register';

$messages = [
    'empty'             => 'Please fill in every field.',
    'email_invalid'     => 'Please enter a valid email address.',
    'email_taken'       => 'That email is already registered. Try logging in.',
    'password_short'    => 'The password must have at least 8 characters.',
    'password_mismatch' => 'The two passwords do not match.',
    'failed'            => 'Something went wrong. Please try again.',
    'name_invalid'      => 'Name cannot exceed 100 characters.',
    'role_invalid'      => 'Select a valid account type.',
    'password_invalid'  => 'Password exceeds the supported limit or contains an invalid character.',
];

$error = $_GET['error'] ?? '';
if (!is_string($error)) {
    $error = '';
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<main>

    <section>
        <h2>Create an account</h2>

        <?php if (isset($messages[$error])): ?>
            <p class="message message-error" role="alert">
                <?php echo $messages[$error]; ?>
            </p>
        <?php endif; ?>

        <form method="post" action="/servicehub/actions/register.php">

            <label for="name">Full name</label>
            <input type="text" id="name" name="name" maxlength="100"
                   autocomplete="name"
                   value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <label for="email">Email address</label>
            <input type="email" id="email" name="email" maxlength="150"
                   autocomplete="email"
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8"
                   autocomplete="new-password" aria-describedby="password-hint" required>

            <p class="hint" id="password-hint">At least 8 characters.</p>

            <label for="confirm_password">Repeat password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   minlength="8" autocomplete="new-password" required>

            <label for="role">I want to</label>
            <select id="role" name="role" required>

                <option value="customer">
                    Book services (customer)
                </option>

                <option value="provider"
                    <?= ($old['role'] ?? '') === 'provider' ? 'selected' : '' ?>>
                    Offer services (provider)
                </option>

            </select>

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit">Register</button>

        </form>

        <p>Already have an account? <a href="/servicehub/auth/login.php">Log in</a></p>

    </section>

</main>

<?php include '../includes/footer.php'; ?>

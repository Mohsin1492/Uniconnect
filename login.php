<?php
require_once __DIR__ . '/includes/functions.php';
if (logged_in()) redirect_dashboard();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password, role, status FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password'], $user['status']);
        $_SESSION['user'] = $user;
        redirect_dashboard();
    } else {
        $error = 'Invalid email or password, or your account is inactive.';
    }
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="eyebrow">UNIVERSITY PORTAL</div>
        <h1>Welcome back</h1>
        <p class="muted">Sign in to access your academic dashboard.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <div class="demo-login-options" role="group" aria-label="Choose a demo account">
            <button class="btn btn-demo" type="button" data-demo-email="student@uniconnect.test" data-demo-password="student12345" aria-pressed="false">Student</button>
            <button class="btn btn-demo" type="button" data-demo-email="faculty@uniconnect.test" data-demo-password="faculty12345" aria-pressed="false">Faculty</button>
            <button class="btn btn-demo" type="button" data-demo-email="admin@uniconnect.test" data-demo-password="admin12345" aria-pressed="false">Admin</button>
        </div>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="login-email">Email address</label>
            <input id="login-email" type="email" name="email" required placeholder="name@university.edu" autocomplete="username">
            <label for="login-password">Password</label>
            <input id="login-password" type="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
            <button class="btn btn-primary full" type="submit">Sign in</button>
        </form>
        <p class="muted small">Choose a demo role above to fill in its login credentials.</p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

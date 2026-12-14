<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
if ($user['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nameInput = $_POST['name'] ?? '';
    $emailInput = $_POST['email'] ?? '';
    $name = is_string($nameInput) ? trim($nameInput) : '';
    $email = is_string($emailInput) ? trim($emailInput) : '';
    if ($name === '' || strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        flash('Enter a valid name and email address.','error');
    } else {
        $duplicate = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
        $duplicate->execute([$email, $user['id']]);
        if ($duplicate->fetch()) {
            flash('That email address is already in use.','error');
        } else {
            $update = $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ? AND role = "admin"');
            $update->execute([$name, $email, $user['id']]);
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            flash('Profile updated.');
        }
    }
    header('Location: /UniConnect/profile.php');
    exit;
}
$details = [];
if ($user['role'] === 'student') {
    $s = $pdo->prepare('SELECT s.student_no, s.phone, d.name AS department FROM students s LEFT JOIN departments d ON d.id=s.department_id WHERE s.user_id=?');
    $s->execute([$user['id']]); $details = $s->fetch() ?: [];
} elseif ($user['role'] === 'faculty') {
    $s = $pdo->prepare('SELECT f.employee_no, f.phone, d.name AS department FROM faculty f LEFT JOIN departments d ON d.id=f.department_id WHERE f.user_id=?');
    $s->execute([$user['id']]); $details = $s->fetch() ?: [];
}
$pageTitle = 'My Profile';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACCOUNT</div><h1>My Profile</h1><p class="muted">Your registered account information.</p></div></div>
<div class="panel profile-panel">
    <div class="avatar"><?= e(strtoupper(substr($user['name'],0,1))) ?></div>
    <?php if ($user['role'] === 'admin'): ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="field"><label for="profile-name">Name</label><input id="profile-name" name="name" value="<?= e($user['name']) ?>" maxlength="150" required></div>
        <div class="field"><label for="profile-email">Email</label><input id="profile-email" name="email" type="email" value="<?= e($user['email']) ?>" maxlength="190" required></div>
        <button class="btn btn-primary" type="submit">Save profile</button>
    </form>
    <p><span class="tag"><?= e(ucfirst($user['role'])) ?></span></p>
    <?php else: ?>
    <div><h2><?= e($user['name']) ?></h2><p class="muted"><?= e($user['email']) ?></p><span class="tag"><?= e(ucfirst($user['role'])) ?></span></div>
    <?php endif; ?>
    <?php if ($details): ?><hr><?php endif; ?>
    <?php foreach ($details as $key => $value): ?>
        <div class="detail-row"><span><?= e(ucwords(str_replace('_',' ',$key))) ?></span><strong><?= e($value ?: 'Not provided') ?></strong></div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
    $role=$_POST['role']??''; $password=$_POST['password']??'';
    $studentNo=trim($_POST['student_no']??''); $employeeNo=trim($_POST['employee_no']??'');
    if ($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($password)>=8 && in_array($role,['student','faculty'],true)) {
        try {
            $pdo->beginTransaction();
            $q=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
            $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            $uid=(int)$pdo->lastInsertId();
            if ($role==='student') {
                $q=$pdo->prepare('INSERT INTO students(user_id,student_no) VALUES(?,?)');
                $q->execute([$uid,$studentNo ?: 'STU-'.$uid]);
            } else {
                $q=$pdo->prepare('INSERT INTO faculty(user_id,employee_no) VALUES(?,?)');
                $q->execute([$uid,$employeeNo ?: 'FAC-'.$uid]);
            }
            $pdo->commit(); flash('User created successfully.');
        } catch (PDOException $ex) { $pdo->rollBack(); flash('Could not create user. Check whether the email or ID already exists.','error'); }
    } else flash('Enter valid details. Password must contain at least 8 characters.','error');
    header('Location: /UniConnect/admin/users.php'); exit;
}
$users=$pdo->query('SELECT id,name,email,role,status,created_at FROM users ORDER BY id DESC')->fetchAll();
$pageTitle='Manage Users';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ADMINISTRATION</div><h1>Manage Users</h1><p class="muted">Create and review student and faculty accounts.</p></div></div>
<div class="panel"><h2>Create user</h2><form method="post" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="user-name">Full name</label><input id="user-name" name="name" required></div>
<div class="field"><label for="user-email">Email</label><input id="user-email" type="email" name="email" required></div>
<div class="field"><label for="user-password">Temporary password</label><input id="user-password" type="password" name="password" minlength="8" required></div>
<div class="field"><label for="userRole">Role</label><select name="role" id="userRole"><option value="student">Student</option><option value="faculty">Faculty</option></select></div>
<div class="field" id="studentNo"><label for="student-number">Student number</label><input id="student-number" name="student_no"></div>
<div class="field hidden" id="employeeNo"><label for="employee-number">Employee number</label><input id="employee-number" name="employee_no"></div>
<div class="field full"><button class="btn btn-primary">Create account</button></div>
</form></div>
<div class="panel table-panel"><h2>All accounts</h2><div class="table-scroll"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e(ucfirst($u['role'])) ?></td><td><?= e($u['status']) ?></td><td><?= e($u['created_at']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

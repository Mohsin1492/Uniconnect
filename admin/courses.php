<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $code=strtoupper(trim($_POST['course_code']??'')); $title=trim($_POST['title']??'');
    $credits=(int)($_POST['credit_hours']??3); $department=(int)($_POST['department_id']??0);
    $facultyUser=(int)($_POST['faculty_user_id']??0);
    if ($code && $title && $credits>0 && $department>0) {
        try {
            $q=$pdo->prepare('INSERT INTO courses(course_code,title,credit_hours,department_id,faculty_user_id) VALUES(?,?,?,?,NULLIF(?,0))');
            $q->execute([$code,$title,$credits,$department,$facultyUser]);
            flash('Course created successfully.');
        } catch(PDOException $e) { flash('Could not create course. Course code may already exist.','error'); }
    } else flash('Complete all required course fields.','error');
    header('Location: /UniConnect/admin/courses.php'); exit;
}
$departments=$pdo->query('SELECT id,name FROM departments ORDER BY name')->fetchAll();
$faculty=$pdo->query('SELECT u.id,u.name FROM users u WHERE u.role="faculty" AND u.status="active" ORDER BY u.name')->fetchAll();
$courses=$pdo->query('SELECT c.*,d.name AS department,u.name AS faculty_name FROM courses c JOIN departments d ON d.id=c.department_id LEFT JOIN users u ON u.id=c.faculty_user_id ORDER BY c.id DESC')->fetchAll();
$pageTitle='Manage Courses';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ADMINISTRATION</div><h1>Manage Courses</h1><p class="muted">Create courses and assign faculty members.</p></div></div>
<div class="panel"><h2>Add course</h2><form method="post" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="course-code">Course code</label><input id="course-code" name="course_code" required></div>
<div class="field"><label for="course-title">Course title</label><input id="course-title" name="title" required></div>
<div class="field"><label for="credit-hours">Credit hours</label><input id="credit-hours" type="number" name="credit_hours" min="1" max="6" value="3" required></div>
<div class="field"><label for="course-department">Department</label><select id="course-department" name="department_id" required><option value="">Select department</option><?php foreach($departments as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="course-faculty">Faculty</label><select id="course-faculty" name="faculty_user_id"><option value="0">Not assigned</option><?php foreach($faculty as $f): ?><option value="<?= (int)$f['id'] ?>"><?= e($f['name']) ?></option><?php endforeach; ?></select></div>
<div class="field full"><button class="btn btn-primary">Add course</button></div>
</form></div>
<div class="panel table-panel"><h2>Course catalogue</h2><div class="table-scroll"><table><thead><tr><th>Code</th><th>Title</th><th>Department</th><th>Faculty</th><th>Credits</th><th>Status</th></tr></thead><tbody>
<?php foreach($courses as $c): ?><tr><td><?= e($c['course_code']) ?></td><td><?= e($c['title']) ?></td><td><?= e($c['department']) ?></td><td><?= e($c['faculty_name']??'Unassigned') ?></td><td><?= (int)$c['credit_hours'] ?></td><td><?= e($c['status']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

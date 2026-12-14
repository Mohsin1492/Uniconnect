<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('faculty');
$fid=faculty_id($pdo);
$q=$pdo->prepare('SELECT c.id,c.course_code,c.title,c.credit_hours,COUNT(e.id) AS students FROM courses c LEFT JOIN enrollments e ON e.course_id=c.id AND e.status="enrolled" WHERE c.faculty_user_id=? GROUP BY c.id ORDER BY c.course_code');
$q->execute([current_user()['id']]); $courses=$q->fetchAll();
$pageTitle='My Courses';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">FACULTY</div><h1>My Courses</h1><p class="muted">Courses assigned to your account.</p></div></div>
<div class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Code</th><th>Course</th><th>Credits</th><th>Enrolled students</th></tr></thead><tbody>
<?php foreach($courses as $c): ?><tr><td><?= e($c['course_code']) ?></td><td><?= e($c['title']) ?></td><td><?= (int)$c['credit_hours'] ?></td><td><?= (int)$c['students'] ?></td></tr><?php endforeach; ?>
<?php if(!$courses): ?><tr><td colspan="4">No courses assigned. Ask an administrator to assign a course.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

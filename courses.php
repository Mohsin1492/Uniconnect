<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student');
$sid = student_id($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $courseId = (int)($_POST['course_id'] ?? 0);
    $check = $pdo->prepare('SELECT id FROM courses WHERE id=? AND status="active"');
    $check->execute([$courseId]);
    if ($check->fetch()) {
        $ins = $pdo->prepare('INSERT INTO enrollments (student_id, course_id, status) VALUES (?, ?, "enrolled") ON DUPLICATE KEY UPDATE status="enrolled"');
        $ins->execute([$sid, $courseId]);
        flash('Course registration saved.');
    } else flash('Selected course is not available.', 'error');
    header('Location: /UniConnect/courses.php'); exit;
}
$sql = 'SELECT c.*, d.name AS department, u.name AS faculty_name,
        CASE WHEN e.id IS NULL THEN 0 ELSE 1 END AS enrolled
        FROM courses c LEFT JOIN departments d ON d.id=c.department_id
        LEFT JOIN users u ON u.id=c.faculty_user_id
        LEFT JOIN enrollments e ON e.course_id=c.id AND e.student_id=? AND e.status="enrolled"
        ORDER BY c.course_code';
$stmt = $pdo->prepare($sql); $stmt->execute([$sid]); $courses = $stmt->fetchAll();
$pageTitle = 'Courses';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACADEMICS</div><h1>Courses & Registration</h1><p class="muted">Browse active courses and register for your subjects.</p></div></div>
<div class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Code</th><th>Course</th><th>Department</th><th>Faculty</th><th>Credits</th><th>Action</th></tr></thead><tbody>
<?php foreach ($courses as $c): ?><tr>
<td><?= e($c['course_code']) ?></td><td><strong><?= e($c['title']) ?></strong></td><td><?= e($c['department']) ?></td><td><?= e($c['faculty_name'] ?? 'Not assigned') ?></td><td><?= e($c['credit_hours']) ?></td>
<td><?php if ($c['enrolled']): ?><span class="tag success">Enrolled</span><?php else: ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="course_id" value="<?= (int)$c['id'] ?>"><button class="btn btn-primary btn-small" aria-label="Register for <?= e($c['title']) ?>">Register</button></form><?php endif; ?></td>
</tr><?php endforeach; ?>
<?php if (!$courses): ?><tr><td colspan="6">No active courses available.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

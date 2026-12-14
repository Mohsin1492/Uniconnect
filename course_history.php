<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student');
$sid = student_id($pdo);
$stmt = $pdo->prepare('SELECT c.course_code, c.title, c.credit_hours, e.status, e.enrolled_at
    FROM enrollments e
    JOIN courses c ON c.id = e.course_id
    WHERE e.student_id = ?
    ORDER BY e.enrolled_at DESC, c.course_code');
$stmt->execute([$sid]);
$rows = $stmt->fetchAll();
$pageTitle = 'My Course History';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACADEMIC PLANNING</div><h1>My Course History</h1><p class="muted">Review courses you have registered for.</p></div></div>
<div class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Course</th><th>Course title</th><th>Credits</th><th>Status</th><th>Registered</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= e($row['course_code']) ?></td><td><?= e($row['title']) ?></td><td><?= (int)$row['credit_hours'] ?></td><td><span class="tag <?= $row['status'] === 'enrolled' ? 'success' : '' ?>"><?= e(ucfirst($row['status'])) ?></span></td><td><?= e($row['enrolled_at']) ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5">No course registrations found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

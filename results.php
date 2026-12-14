<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student');
$sid = student_id($pdo);
$stmt = $pdo->prepare('SELECT c.course_code, c.title, r.semester_label, r.marks, r.grade, r.published_at FROM results r JOIN courses c ON c.id=r.course_id WHERE r.student_id=? ORDER BY r.published_at DESC');
$stmt->execute([$sid]); $rows = $stmt->fetchAll();
$pageTitle = 'Results';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACADEMICS</div><h1>My Results</h1><p class="muted">View published course marks and grades.</p></div></div>
<div class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Course</th><th>Course title</th><th>Semester</th><th>Marks</th><th>Grade</th><th>Published</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['course_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['semester_label']) ?></td><td><?= e($r['marks']) ?></td><td><span class="tag"><?= e($r['grade']) ?></span></td><td><?= e($r['published_at']) ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">No results have been published.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

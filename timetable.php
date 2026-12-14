<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student');
$sid = student_id($pdo);
$stmt = $pdo->prepare('SELECT t.day_name, t.start_time, t.end_time, t.room, c.course_code, c.title FROM timetables t JOIN courses c ON c.id=t.course_id JOIN enrollments e ON e.course_id=c.id WHERE e.student_id=? AND e.status="enrolled" ORDER BY FIELD(t.day_name,"Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"), t.start_time');
$stmt->execute([$sid]); $rows = $stmt->fetchAll();
$pageTitle = 'Timetable';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACADEMICS</div><h1>Class Timetable</h1><p class="muted">Your weekly class schedule.</p></div></div>
<div class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Day</th><th>Time</th><th>Course</th><th>Classroom</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['day_name']) ?></td><td><?= e(substr($r['start_time'],0,5).' – '.substr($r['end_time'],0,5)) ?></td><td><?= e($r['course_code'].' · '.$r['title']) ?></td><td><?= e($r['room']) ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">No timetable entries found for your enrolled courses.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student');
$sid = student_id($pdo);
$stmt = $pdo->prepare('SELECT c.id AS course_id,c.course_code,c.title,a.attendance_date,a.status
    FROM attendance a JOIN courses c ON c.id=a.course_id
    WHERE a.student_id=?
    ORDER BY c.course_code,a.attendance_date DESC');
$stmt->execute([$sid]); $rows = $stmt->fetchAll();
$courses = [];
foreach ($rows as $row) {
    $courseId = (int)$row['course_id'];
    if (!isset($courses[$courseId])) {
        $courses[$courseId] = [
            'course_code' => $row['course_code'],
            'title' => $row['title'],
            'present' => 0,
            'absent' => 0,
            'records' => [],
        ];
    }
    $courses[$courseId][$row['status']]++;
    $courses[$courseId]['records'][] = $row;
}
$pageTitle = 'Attendance';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">ACADEMICS</div><h1>Attendance</h1><p class="muted">Review your attendance records.</p></div></div>
<?php if (!$courses): ?>
<div class="panel muted">No attendance records found yet.</div>
<?php else: ?>
<?php foreach ($courses as $course): ?>
<section class="panel table-panel course-attendance-panel">
    <div class="panel-heading attendance-history-heading">
        <div><h2><?= e($course['course_code']) ?> — <?= e($course['title']) ?></h2><p class="muted small"><?= (int)$course['present'] ?> present · <?= (int)$course['absent'] ?> absent · <?= count($course['records']) ?> total</p></div>
    </div>
    <div class="table-scroll"><table><thead><tr><th>Date</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($course['records'] as $record): ?><tr>
        <td><?= e($record['attendance_date']) ?></td>
        <td><span class="tag <?= $record['status']==='present'?'success':'danger' ?>"><?= e(ucfirst($record['status'])) ?></span></td>
    </tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

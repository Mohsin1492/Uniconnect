<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('faculty');
$courseQ=$pdo->prepare('SELECT id,course_code,title FROM courses WHERE faculty_user_id=? ORDER BY course_code');
$courseQ->execute([current_user()['id']]); $courses=$courseQ->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $course=(int)($_POST['course_id']??0); $date=$_POST['attendance_date']??date('Y-m-d');
    $student=(int)($_POST['student_id']??0); $status=$_POST['status']??'present';
    $owned=$pdo->prepare('SELECT id FROM courses WHERE id=? AND faculty_user_id=?');
    $owned->execute([$course,current_user()['id']]);
    if ($owned->fetch() && in_array($status,['present','absent'],true)) {
        $en=$pdo->prepare('SELECT id FROM enrollments WHERE student_id=? AND course_id=? AND status="enrolled"');
        $en->execute([$student,$course]);
        if ($en->fetch()) {
            $q=$pdo->prepare('INSERT INTO attendance(student_id,course_id,attendance_date,status,marked_by) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),marked_by=VALUES(marked_by)');
            $q->execute([$student,$course,$date,$status,current_user()['id']]);
            flash('Attendance saved.');
        } else flash('Student is not enrolled in this course.','error');
    } else flash('Invalid course or attendance status.','error');
    header('Location: /UniConnect/faculty/attendance.php?course_id=' . $course); exit;
}
$selected=(int)($_GET['course_id']??($courses[0]['id']??0));
$owned=$pdo->prepare('SELECT id FROM courses WHERE id=? AND faculty_user_id=?'); $owned->execute([$selected,current_user()['id']]);
$students=[];
$hasSelectedCourse=(bool)$owned->fetch();
if($hasSelectedCourse){
    $q=$pdo->prepare('SELECT s.id,s.student_no,u.name FROM enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id WHERE e.course_id=? AND e.status="enrolled" ORDER BY u.name');
    $q->execute([$selected]); $students=$q->fetchAll();
}
$history = [];
if($hasSelectedCourse){
    $q=$pdo->prepare('SELECT a.attendance_date,a.status,s.student_no,u.name
        FROM attendance a
        JOIN students s ON s.id=a.student_id
        JOIN users u ON u.id=s.user_id
        WHERE a.course_id=?
        ORDER BY a.attendance_date DESC,u.name');
    $q->execute([$selected]); $history=$q->fetchAll();
}
$pageTitle='Manage Attendance';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">FACULTY</div><h1>Manage Attendance</h1><p class="muted">Record attendance for students enrolled in your courses.</p></div></div>
<div class="panel">
<form method="get" class="inline-form"><label for="attendance-course">Course</label><select id="attendance-course" name="course_id" onchange="this.form.submit()"><?php foreach($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $selected===(int)$c['id']?'selected':'' ?>><?= e($c['course_code'].' - '.$c['title']) ?></option><?php endforeach; ?></select></form>
<?php if(!$students): ?><p class="muted">No enrolled students found for this course.</p><?php endif; ?>
<?php foreach($students as $s): ?><form method="post" class="attendance-row">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="course_id" value="<?= $selected ?>"><input type="hidden" name="student_id" value="<?= (int)$s['id'] ?>">
<strong><?= e($s['name']) ?> <span class="muted small">(<?= e($s['student_no']) ?>)</span></strong>
<label class="sr-only" for="attendance-date-<?= (int)$s['id'] ?>">Attendance date for <?= e($s['name']) ?></label>
<input id="attendance-date-<?= (int)$s['id'] ?>" type="date" name="attendance_date" value="<?= e(date('Y-m-d')) ?>" required>
<label class="sr-only" for="attendance-status-<?= (int)$s['id'] ?>">Attendance status for <?= e($s['name']) ?></label>
<select id="attendance-status-<?= (int)$s['id'] ?>" name="status"><option value="present">Present</option><option value="absent">Absent</option></select>
<button class="btn btn-primary btn-small" aria-label="Save attendance for <?= e($s['name']) ?>">Save</button>
</form><?php endforeach; ?>
</div>
<section class="panel table-panel">
    <div class="panel-heading attendance-history-heading"><h2>Attendance preview for this course</h2></div>
    <?php if(!$history): ?><p class="muted attendance-history-empty">No attendance records have been marked for this course yet.</p><?php else: ?>
    <div class="table-scroll"><table><thead><tr><th>Date</th><th>Student</th><th>Status</th></tr></thead><tbody>
    <?php foreach($history as $record): ?><tr>
        <td><?= e($record['attendance_date']) ?></td>
        <td><?= e($record['name']) ?> <span class="muted small">(<?= e($record['student_no']) ?>)</span></td>
        <td><span class="tag <?= $record['status']==='present'?'success':'danger' ?>"><?= e(ucfirst($record['status'])) ?></span></td>
    </tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('faculty');
$cq=$pdo->prepare('SELECT id,course_code,title FROM courses WHERE faculty_user_id=? ORDER BY course_code'); $cq->execute([current_user()['id']]); $courses=$cq->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $course=(int)($_POST['course_id']??0); $student=(int)($_POST['student_id']??0);
    $marks=(float)($_POST['marks']??-1); $semester=trim($_POST['semester_label']??'');
    $grade=trim($_POST['grade']??'');
    $owned=$pdo->prepare('SELECT id FROM courses WHERE id=? AND faculty_user_id=?'); $owned->execute([$course,current_user()['id']]);
    $en=$pdo->prepare('SELECT id FROM enrollments WHERE student_id=? AND course_id=? AND status="enrolled"'); $en->execute([$student,$course]);
    if($owned->fetch() && $en->fetch() && $marks>=0 && $marks<=100 && $semester && $grade){
        $q=$pdo->prepare('INSERT INTO results(student_id,course_id,semester_label,marks,grade,published_by) VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE semester_label=VALUES(semester_label),marks=VALUES(marks),grade=VALUES(grade),published_by=VALUES(published_by),published_at=CURRENT_TIMESTAMP');
        $q->execute([$student,$course,$semester,$marks,$grade,current_user()['id']]); flash('Result saved.');
    } else flash('Check course ownership, enrollment, marks (0–100), semester and grade.','error');
    header('Location: /UniConnect/faculty/results.php'); exit;
}
$selected=(int)($_GET['course_id']??($courses[0]['id']??0));
$owned=$pdo->prepare('SELECT id FROM courses WHERE id=? AND faculty_user_id=?'); $owned->execute([$selected,current_user()['id']]);
$students=[];
if($owned->fetch()){
    $q=$pdo->prepare('SELECT s.id,s.student_no,u.name FROM enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id WHERE e.course_id=? AND e.status="enrolled" ORDER BY u.name'); $q->execute([$selected]); $students=$q->fetchAll();
}
$pageTitle='Manage Results';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">FACULTY</div><h1>Manage Results</h1><p class="muted">Publish marks and grades for your enrolled students.</p></div></div>
<div class="panel">
<form method="get" class="inline-form"><label for="results-course">Course</label><select id="results-course" name="course_id" onchange="this.form.submit()"><?php foreach($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $selected===(int)$c['id']?'selected':'' ?>><?= e($c['course_code'].' - '.$c['title']) ?></option><?php endforeach; ?></select></form>
<?php foreach($students as $s): ?><form method="post" class="result-row">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="course_id" value="<?= $selected ?>"><input type="hidden" name="student_id" value="<?= (int)$s['id'] ?>">
<strong><?= e($s['name']) ?> <span class="muted small">(<?= e($s['student_no']) ?>)</span></strong>
<label class="sr-only" for="result-semester-<?= (int)$s['id'] ?>">Semester for <?= e($s['name']) ?></label>
<input id="result-semester-<?= (int)$s['id'] ?>" name="semester_label" placeholder="Fall 2026" required>
<label class="sr-only" for="result-marks-<?= (int)$s['id'] ?>">Marks for <?= e($s['name']) ?></label>
<input id="result-marks-<?= (int)$s['id'] ?>" type="number" name="marks" min="0" max="100" step="0.01" placeholder="Marks" required>
<label class="sr-only" for="result-grade-<?= (int)$s['id'] ?>">Grade for <?= e($s['name']) ?></label>
<select id="result-grade-<?= (int)$s['id'] ?>" name="grade"><option>A</option><option>B</option><option>C</option><option>D</option><option>F</option></select>
<button class="btn btn-primary btn-small" aria-label="Publish result for <?= e($s['name']) ?>">Publish</button>
</form><?php endforeach; ?>
<?php if(!$students): ?><p class="muted">No enrolled students found for this course.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$role = current_user()['role'];
$pageTitle = $role === 'student' ? 'Self Service' : 'Dashboard';
$stats = [];
$courseAttendance = [];
$studentAttendance = [];
if ($role === 'student') {
    $sid = student_id($pdo);
    $q = $pdo->prepare('SELECT c.course_code,c.title,COUNT(*) AS total,
        SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) AS present,
        SUM(CASE WHEN a.status = "absent" THEN 1 ELSE 0 END) AS absent
        FROM attendance a
        JOIN courses c ON c.id = a.course_id
        WHERE a.student_id = ?
        GROUP BY c.id,c.course_code,c.title
        ORDER BY c.course_code');
    $q->execute([$sid]);
    $studentAttendance = $q->fetchAll();
}
if ($role === 'faculty') {
    $q = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE faculty_user_id = ?');
    $q->execute([current_user()['id']]); $stats['Assigned courses'] = $q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE c.faculty_user_id=? AND e.status="enrolled"');
    $q->execute([current_user()['id']]); $stats['Enrolled students'] = $q->fetchColumn();
    $q = $pdo->prepare('SELECT c.id,c.course_code,c.title,
        COUNT(DISTINCT e.student_id) AS enrolled_students,
        COUNT(DISTINCT a.student_id) AS students_marked,
        COUNT(a.id) AS records_marked,
        COALESCE(SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END),0) AS present_count,
        COALESCE(SUM(CASE WHEN a.status = "absent" THEN 1 ELSE 0 END),0) AS absent_count,
        MAX(a.attendance_date) AS last_marked
        FROM courses c
        LEFT JOIN enrollments e ON e.course_id = c.id AND e.status = "enrolled"
        LEFT JOIN attendance a ON a.course_id = c.id AND a.student_id = e.student_id
        WHERE c.faculty_user_id = ?
        GROUP BY c.id,c.course_code,c.title
        ORDER BY c.course_code');
    $q->execute([current_user()['id']]);
    $courseAttendance = $q->fetchAll();
} elseif ($role === 'admin') {
    $stats['Students'] = $pdo->query('SELECT COUNT(*) FROM users WHERE role="student"')->fetchColumn();
    $stats['Faculty'] = $pdo->query('SELECT COUNT(*) FROM users WHERE role="faculty"')->fetchColumn();
    $stats['Courses'] = $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    $stats['Announcements'] = $pdo->query('SELECT COUNT(*) FROM announcements')->fetchColumn();
}
$latest = [];
$q = $pdo->query('SELECT title, body, created_at FROM announcements ORDER BY created_at DESC LIMIT 4');
$latest = $q->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<?php if ($role === 'student'): ?>
<section class="student-dashboard">
    <header class="dashboard-welcome">
        <div class="welcome-copy">
            <span class="welcome-label">STUDENT PORTAL</span>
            <h1>Welcome back, <?= e(current_user()['name']) ?></h1>
            <p>Your academic essentials, all in one place.</p>
        </div>
        <div class="welcome-art" aria-hidden="true">
            <span class="welcome-orbit orbit-one"></span>
            <span class="welcome-orbit orbit-two"></span>
            <span class="welcome-monogram">U</span>
        </div>
    </header>
    <div class="services-intro">
        <div><span class="eyebrow">SELF SERVICE</span><h2>Your academic services</h2><p class="muted">Choose a service to get started.</p></div>
        <span class="service-count">6 services</span>
    </div>
    <div class="service-grid">
        <a class="service-card" href="/UniConnect/attendance.php">
            <span class="service-icon attendance-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 3v3m8-3v3M4.5 9h15M6 5h12a2 2 0 0 1 2 2v12H4V7a2 2 0 0 1 2-2Z"/><path d="m8 14 2.2 2.2L16 11"/></svg></span>
            <span class="service-copy"><span class="service-label">ATTENDANCE</span><strong>My Attendance</strong><span>Review your attendance by course and date.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="service-card" href="/UniConnect/courses.php">
            <span class="service-icon catalog-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 6v15m4-14h8m-8 4h8m-8 4h5"/></svg></span>
            <span class="service-copy"><span class="service-label">COURSE CATALOG</span><strong>Class Search</strong><span>Browse available courses and register.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="service-card" href="/UniConnect/course_history.php">
            <span class="service-icon planning-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 8v4l2.5 2.5M20 12a8 8 0 1 1-2.34-5.66"/><path d="M20 4v5h-5"/></svg></span>
            <span class="service-copy"><span class="service-label">ACADEMIC PLANNING</span><strong>My Course History</strong><span>Review your current and previous registrations.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="service-card" href="/UniConnect/timetable.php">
            <span class="service-icon schedule-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z"/><path d="M8 13h3v3H8zm6 0h2"/></svg></span>
            <span class="service-copy"><span class="service-label">ENROLLMENT</span><strong>My Class Schedule</strong><span>See when and where your classes meet.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="service-card" href="/UniConnect/results.php">
            <span class="service-icon records-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v6h5m-9 4h5m-5 4h5"/></svg></span>
            <span class="service-copy"><span class="service-label">ACADEMIC RECORDS</span><strong>My Results</strong><span>View published marks and course grades.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="service-card" href="/UniConnect/announcements.php">
            <span class="service-icon announcements-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 11h3l11-5v12L6 13H3z"/><path d="M7 14l1 5h3l-2-4m8-8 1-2"/></svg></span>
            <span class="service-copy"><span class="service-label">UNIVERSITY NEWS</span><strong>Announcements</strong><span>Read updates and notices from the university.</span></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
        </a>
    </div>
    <?php if ($latest): ?>
    <section class="panel student-announcements">
        <div class="panel-heading"><h2>Latest announcements</h2><a href="/UniConnect/announcements.php">View all</a></div>
        <?php foreach ($latest as $item): ?>
            <article class="notice"><h3><?= e($item['title']) ?></h3><p><?= nl2br(e($item['body'])) ?></p><span class="muted small"><?= e($item['created_at']) ?></span></article>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
    <section class="panel student-attendance-preview">
        <div class="panel-heading"><h2>Attendance by course</h2><a href="/UniConnect/attendance.php">View details</a></div>
        <?php if (!$studentAttendance): ?>
            <p class="muted">No attendance records have been published for your courses yet.</p>
        <?php else: ?>
        <div class="attendance-course-grid">
            <?php foreach ($studentAttendance as $course): ?>
            <?php $attendanceRate = (int)$course['total'] ? round(100 * (int)$course['present'] / (int)$course['total']) : 0; ?>
            <article class="attendance-course-card">
                <strong><?= e($course['course_code']) ?></strong>
                <span><?= e($course['title']) ?></span>
                <div class="attendance-course-stats"><span><?= (int)$course['present'] ?> present</span><span><?= (int)$course['absent'] ?> absent</span></div>
                <span class="attendance-rate"><?= $attendanceRate ?>% attendance</span>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</section>
<?php else: ?>
<div class="page-heading">
    <div><div class="eyebrow">OVERVIEW</div><h1>Hello, <?= e(current_user()['name']) ?></h1><p class="muted">Here is your university portal overview.</p></div>
</div>
<div class="stat-grid">
    <?php foreach ($stats as $label => $value): ?>
        <div class="stat-card"><span><?= e($label) ?></span><strong><?= e($value) ?></strong></div>
    <?php endforeach; ?>
</div>
<?php if ($role === 'faculty'): ?>
<section class="panel table-panel">
    <div class="panel-heading attendance-history-heading">
        <div><h2>Course-wise attendance overview</h2><p class="muted small">Quickly review attendance progress by subject.</p></div>
        <a href="/UniConnect/faculty/attendance.php">Manage attendance</a>
    </div>
    <?php if (!$courseAttendance): ?>
        <p class="muted attendance-history-empty">No courses are assigned to your account yet.</p>
    <?php else: ?>
        <div class="table-scroll"><table>
            <thead><tr><th>Course / Subject</th><th>Enrolled</th><th>Marked</th><th>Present</th><th>Absent</th><th>Attendance rate</th><th>Last marked</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($courseAttendance as $course): ?>
                    <?php $attendanceRate = (int)$course['records_marked'] ? round(100 * (int)$course['present_count'] / (int)$course['records_marked']) : null; ?>
                    <tr>
                        <td><strong><?= e($course['course_code']) ?></strong><br><span class="muted small"><?= e($course['title']) ?></span></td>
                        <td><?= (int)$course['enrolled_students'] ?></td>
                        <td><?= (int)$course['students_marked'] ?> / <?= (int)$course['enrolled_students'] ?></td>
                        <td><span class="tag success"><?= (int)$course['present_count'] ?></span></td>
                        <td><span class="tag danger"><?= (int)$course['absent_count'] ?></span></td>
                        <td><?= $attendanceRate === null ? '—' : $attendanceRate . '%' ?></td>
                        <td><?= e($course['last_marked'] ?: 'Not yet') ?></td>
                        <td><a class="btn btn-primary btn-small" href="/UniConnect/faculty/attendance.php?course_id=<?= (int)$course['id'] ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php endif; ?>
<section class="panel">
    <div class="panel-heading"><h2>Latest announcements</h2><a href="/UniConnect/announcements.php">View all</a></div>
    <?php if (!$latest): ?><p class="muted">No announcements have been published.</p><?php endif; ?>
    <?php foreach ($latest as $item): ?>
        <article class="notice"><h3><?= e($item['title']) ?></h3><p><?= nl2br(e($item['body'])) ?></p><span class="muted small"><?= e($item['created_at']) ?></span></article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

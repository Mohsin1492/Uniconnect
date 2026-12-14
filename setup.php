<?php
require_once __DIR__ . '/config/database.php';
$accounts = [
    ['Portal Administrator','admin@uniconnect.test','admin12345','admin'],
    ['Demo Faculty','faculty@uniconnect.test','faculty12345','faculty'],
    ['Dr. Lena Brooks','faculty1@uniconnect.test','faculty12345','faculty'],
    ['Prof. Marcus Cole','faculty2@uniconnect.test','faculty12345','faculty'],
    ['Demo Student','student@uniconnect.test','student12345','student'],
    ['Abdul Rehman','student1@uniconnect.test','student12345','student'],
    ['Mohsin Ali','student2@uniconnect.test','student12345','student'],
    ['Abdul Ahad','student3@uniconnect.test','student12345','student'],
    ['Hassan Abbas','student4@uniconnect.test','student12345','student']
];
try {
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name), role=VALUES(role)');
    foreach ($accounts as $a) {
        $find = $pdo->prepare('SELECT id FROM users WHERE email=?');
        $find->execute([$a[1]]);
        if (!$find->fetch()) {
            $insert->execute([$a[0],$a[1],password_hash($a[2],PASSWORD_DEFAULT),$a[3]]);
        }
    }
    $accountIds = [];
    $find = $pdo->prepare('SELECT id FROM users WHERE email=?');
    foreach ($accounts as $account) {
        $find->execute([$account[1]]);
        $accountIds[$account[1]] = (int)$find->fetchColumn();
    }

    $departmentIds = [];
    $departments = $pdo->query('SELECT id,name FROM departments')->fetchAll();
    foreach ($departments as $department) {
        $departmentIds[$department['name']] = (int)$department['id'];
    }

    $facultyAccounts = [
        ['faculty@uniconnect.test','FAC-001','Software Engineering'],
        ['faculty1@uniconnect.test','FAC-002','Computer Science'],
        ['faculty2@uniconnect.test','FAC-003','Data Science']
    ];
    $insertFaculty = $pdo->prepare('INSERT IGNORE INTO faculty(user_id,employee_no,department_id) VALUES(?,?,?)');
    foreach ($facultyAccounts as [$email,$employeeNo,$department]) {
        $insertFaculty->execute([$accountIds[$email],$employeeNo,$departmentIds[$department]]);
    }

    $studentAccounts = [
        ['student@uniconnect.test','STU-001','Software Engineering'],
        ['student1@uniconnect.test','STU-002','Software Engineering'],
        ['student2@uniconnect.test','STU-003','Computer Science'],
        ['student3@uniconnect.test','STU-004','Data Science'],
        ['student4@uniconnect.test','STU-005','Business Administration']
    ];
    $insertStudent = $pdo->prepare('INSERT IGNORE INTO students(user_id,student_no,department_id) VALUES(?,?,?)');
    $findStudent = $pdo->prepare('SELECT id FROM students WHERE user_id=?');
    $studentIds = [];
    foreach ($studentAccounts as [$email,$studentNo,$department]) {
        $userId = $accountIds[$email];
        $insertStudent->execute([$userId,$studentNo,$departmentIds[$department]]);
        $findStudent->execute([$userId]);
        $studentIds[$email] = (int)$findStudent->fetchColumn();
    }

    $courses = [
        ['SEN301','Software Re-Engineering',3,'Software Engineering','faculty@uniconnect.test'],
        ['CSC201','Database Systems',3,'Software Engineering','faculty@uniconnect.test'],
        ['SWE310','Software Testing and Quality Assurance',3,'Software Engineering','faculty@uniconnect.test'],
        ['CSC301','Algorithms and Data Structures',4,'Computer Science','faculty1@uniconnect.test'],
        ['BUS210','Project Management',3,'Business Administration','faculty1@uniconnect.test'],
        ['DAT201','Data Analysis Fundamentals',3,'Data Science','faculty2@uniconnect.test']
    ];
    $insertCourse = $pdo->prepare('INSERT IGNORE INTO courses(course_code,title,credit_hours,department_id,faculty_user_id) VALUES(?,?,?,?,?)');
    $findCourse = $pdo->prepare('SELECT id FROM courses WHERE course_code=?');
    $courseIds = [];
    foreach ($courses as [$code,$title,$credits,$department,$facultyEmail]) {
        $insertCourse->execute([$code,$title,$credits,$departmentIds[$department],$accountIds[$facultyEmail]]);
        $findCourse->execute([$code]);
        $courseIds[$code] = (int)$findCourse->fetchColumn();
    }

    $enrollments = [
        ['student@uniconnect.test','SEN301'],
        ['student@uniconnect.test','CSC201'],
        ['student@uniconnect.test','SWE310'],
        ['student1@uniconnect.test','SEN301'],
        ['student1@uniconnect.test','CSC301'],
        ['student2@uniconnect.test','CSC201'],
        ['student2@uniconnect.test','CSC301'],
        ['student3@uniconnect.test','SWE310'],
        ['student3@uniconnect.test','DAT201'],
        ['student4@uniconnect.test','BUS210'],
        ['student4@uniconnect.test','DAT201']
    ];
    $insertEnrollment = $pdo->prepare('INSERT IGNORE INTO enrollments(student_id,course_id) VALUES(?,?)');
    foreach ($enrollments as [$email,$courseCode]) {
        $insertEnrollment->execute([$studentIds[$email],$courseIds[$courseCode]]);
    }

    $attendanceRows = [
        ['SEN301','2026-10-05','present'],
        ['SEN301','2026-10-12','present'],
        ['SEN301','2026-10-19','absent'],
        ['CSC201','2026-10-06','present'],
        ['CSC201','2026-10-13','present'],
        ['SWE310','2026-10-08','present'],
        ['SWE310','2026-10-15','present']
    ];
    $insertAttendance = $pdo->prepare('INSERT IGNORE INTO attendance(student_id,course_id,attendance_date,status,marked_by) VALUES(?,?,?,?,?)');
    foreach ($attendanceRows as [$courseCode,$date,$status]) {
        $insertAttendance->execute([
            $studentIds['student@uniconnect.test'],
            $courseIds[$courseCode],
            $date,
            $status,
            $accountIds['faculty@uniconnect.test']
        ]);
    }

    $results = [
        ['SEN301',88.50,'A'],
        ['CSC201',78.00,'B']
    ];
    $insertResult = $pdo->prepare('INSERT IGNORE INTO results(student_id,course_id,semester_label,marks,grade,published_by) VALUES(?,?,?, ?,?,?)');
    foreach ($results as [$courseCode,$marks,$grade]) {
        $insertResult->execute([
            $studentIds['student@uniconnect.test'],
            $courseIds[$courseCode],
            'Fall 2026',
            $marks,
            $grade,
            $accountIds['faculty@uniconnect.test']
        ]);
    }

    $timetableRows = [
        ['SEN301','Monday','09:00:00','10:30:00','ENG-201'],
        ['CSC201','Tuesday','11:00:00','12:30:00','SCI-105'],
        ['SWE310','Thursday','13:00:00','14:30:00','ENG-204'],
        ['CSC301','Wednesday','10:00:00','11:30:00','COMP-301'],
        ['BUS210','Friday','09:00:00','10:30:00','BUS-110'],
        ['DAT201','Tuesday','14:00:00','15:30:00','DATA-210']
    ];
    $insertTimetable = $pdo->prepare(
        'INSERT INTO timetables(course_id,day_name,start_time,end_time,room)
         SELECT ?,?,?,?,? WHERE NOT EXISTS (
             SELECT 1 FROM timetables
             WHERE course_id=? AND day_name=? AND start_time=? AND end_time=? AND room=?
         )'
    );
    foreach ($timetableRows as [$courseCode,$day,$start,$end,$room]) {
        $courseId = $courseIds[$courseCode];
        $insertTimetable->execute([$courseId,$day,$start,$end,$room,$courseId,$day,$start,$end,$room]);
    }

    $announcements = [
        ['Welcome to UniConnect','The UniConnect demonstration portal is ready. Explore your dashboard, courses and academic information.'],
        ['Mid-semester assessment week','Mid-semester assessments begin next week. Check your course pages and timetable for details.'],
        ['Project showcase','Student project presentations will take place in the final week of the Fall 2026 semester.']
    ];
    $insertAnnouncement = $pdo->prepare(
        'INSERT INTO announcements(title,body,created_by)
         SELECT ?,?,? WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE title=?)'
    );
    foreach ($announcements as [$title,$body]) {
        $insertAnnouncement->execute([$title,$body,$accountIds['admin@uniconnect.test'],$title]);
    }

    $pdo->commit();
    echo '<h2>UniConnect setup completed.</h2><p>Demo accounts and sample academic data have been prepared.</p><p><a href="login.php">Go to login</a></p><p><strong>Security:</strong> Delete setup.php after successful setup.</p>';
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo 'Setup failed. Make sure database.sql was imported first and config/database.php is correct.';
}

<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /UniConnect/announcements.php'); exit; }
verify_csrf();
$title=trim($_POST['title']??''); $body=trim($_POST['body']??'');
if ($title && $body) {
    $q=$pdo->prepare('INSERT INTO announcements(title,body,created_by) VALUES(?,?,?)');
    $q->execute([$title,$body,current_user()['id']]);
    flash('Announcement published.');
} else flash('Title and announcement are required.','error');
header('Location: /UniConnect/announcements.php'); exit;

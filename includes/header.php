<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'UniConnect';
$flashMessage = get_flash();
$styleCssVersion = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$appJsVersion = (string) filemtime(__DIR__ . '/../assets/js/app.js');
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$navLink = static function (string $href, string $label) use ($currentPath): void {
    $isActive = $currentPath === $href;
    printf(
        '<a href="%s"%s>%s</a>',
        e($href),
        $isActive ? ' class="active" aria-current="page"' : '',
        e($label)
    );
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | UniConnect</title>
    <link rel="stylesheet" href="/UniConnect/assets/css/style.css?v=<?= e($styleCssVersion) ?>">
    <script defer src="/UniConnect/assets/js/app.js?v=<?= e($appJsVersion) ?>"></script>
</head>
<body>
<header class="topbar">
    <div class="topbar-left">
        <?php if (logged_in()): ?>
            <button class="menu-toggle" type="button" data-menu-toggle aria-controls="main-sidebar" aria-expanded="false" aria-label="Open navigation menu">
                <span></span><span></span><span></span>
            </button>
        <?php endif; ?>
        <a class="brand" href="/UniConnect/dashboard.php">UniConnect</a>
    </div>
    <div class="top-actions">
        <?php if (logged_in()): ?>
            <span><?= e(current_user()['name']) ?> · <?= e(ucfirst(current_user()['role'])) ?></span>
            <a class="btn btn-light btn-small" href="/UniConnect/logout.php">Logout</a>
        <?php else: ?>
            <a class="btn btn-light btn-small" href="/UniConnect/login.php">Login</a>
        <?php endif; ?>
        <button class="btn btn-theme btn-small" type="button" data-theme-toggle aria-label="Switch to dark theme" aria-pressed="false">Dark theme</button>
    </div>
</header>
<div class="layout">
<?php if (logged_in()): ?>
<aside class="sidebar" id="main-sidebar" aria-hidden="true">
    <div class="side-label">MAIN MENU</div>
    <?php if (current_user()['role'] === 'student'): ?>
        <?php $navLink('/UniConnect/dashboard.php', 'Self Service'); ?>
        <?php $navLink('/UniConnect/courses.php', 'Class Search / Browse Catalog'); ?>
        <?php $navLink('/UniConnect/course_history.php', 'My Course History'); ?>
        <?php $navLink('/UniConnect/attendance.php', 'My Attendance'); ?>
        <?php $navLink('/UniConnect/timetable.php', 'My Class Schedule'); ?>
        <?php $navLink('/UniConnect/results.php', 'Academic Records'); ?>
        <?php $navLink('/UniConnect/announcements.php', 'Announcements'); ?>
    <?php elseif (current_user()['role'] === 'faculty'): ?>
        <?php $navLink('/UniConnect/dashboard.php', 'Dashboard'); ?>
        <?php $navLink('/UniConnect/profile.php', 'My Profile'); ?>
        <?php $navLink('/UniConnect/faculty/courses.php', 'My Courses'); ?>
        <?php $navLink('/UniConnect/faculty/attendance.php', 'Manage Attendance'); ?>
        <?php $navLink('/UniConnect/faculty/results.php', 'Manage Results'); ?>
        <?php $navLink('/UniConnect/announcements.php', 'Announcements'); ?>
    <?php else: ?>
        <?php $navLink('/UniConnect/dashboard.php', 'Dashboard'); ?>
        <?php $navLink('/UniConnect/profile.php', 'My Profile'); ?>
        <?php $navLink('/UniConnect/admin/users.php', 'Manage Users'); ?>
        <?php $navLink('/UniConnect/admin/courses.php', 'Manage Courses'); ?>
        <?php $navLink('/UniConnect/announcements.php', 'Announcements'); ?>
    <?php endif; ?>
</aside>
<?php endif; ?>
<main class="content">
<?php if ($flashMessage): ?>
    <div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
<?php endif; ?>

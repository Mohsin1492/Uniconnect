<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$stmt = $pdo->query('SELECT a.title, a.body, a.created_at, u.name AS author FROM announcements a LEFT JOIN users u ON u.id=a.created_by ORDER BY a.created_at DESC');
$rows = $stmt->fetchAll();
$pageTitle = 'Announcements';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><div class="eyebrow">UNIVERSITY NEWS</div><h1>Announcements</h1><p class="muted">Updates and notices from the university.</p></div></div>
<?php if (current_user()['role']==='admin'): ?>
<div class="panel">
<h2>Publish announcement</h2>
<form method="post" action="/UniConnect/admin/announcement_create.php" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field full"><label for="announcement-title">Title</label><input id="announcement-title" name="title" required maxlength="180"></div>
<div class="field full"><label for="announcement-body">Announcement</label><textarea id="announcement-body" name="body" rows="4" required></textarea></div>
<div><button class="btn btn-primary">Publish</button></div>
</form>
</div>
<?php endif; ?>
<div class="notice-list">
<?php foreach ($rows as $r): ?><article class="panel notice"><div class="panel-heading"><h2><?= e($r['title']) ?></h2><span class="muted small"><?= e($r['created_at']) ?></span></div><p><?= nl2br(e($r['body'])) ?></p><span class="muted small">Posted by <?= e($r['author'] ?? 'University Admin') ?></span></article><?php endforeach; ?>
<?php if (!$rows): ?><div class="panel muted">No announcements available.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

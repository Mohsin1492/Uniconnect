<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function logged_in(): bool {
    return isset($_SESSION['user']);
}
function current_user(): array {
    return $_SESSION['user'] ?? [];
}
function require_login(): void {
    if (!logged_in()) {
        header('Location: /UniConnect/login.php');
        exit;
    }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied: you do not have permission to view this page.');
    }
}
function redirect_dashboard(): void {
    header('Location: /UniConnect/dashboard.php');
    exit;
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function get_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid form token. Go back and try again.');
    }
}
function student_id(PDO $pdo): ?int {
    if (current_user()['role'] !== 'student') return null;
    $stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
    $stmt->execute([current_user()['id']]);
    $row = $stmt->fetch();
    return $row ? (int)$row['id'] : null;
}
function faculty_id(PDO $pdo): ?int {
    if (current_user()['role'] !== 'faculty') return null;
    $stmt = $pdo->prepare('SELECT id FROM faculty WHERE user_id = ?');
    $stmt->execute([current_user()['id']]);
    $row = $stmt->fetch();
    return $row ? (int)$row['id'] : null;
}

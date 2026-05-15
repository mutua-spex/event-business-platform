<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: /event-business-platform/login.php');
        exit;
    }
}

function require_role($roles) {
    require_login();
    $u = current_user();
    if (is_string($roles)) $roles = [$roles];
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        die('Access denied. Required role: ' . implode(', ', $roles));
    }
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('employee');
$u = current_user();
$id = (int)($_GET['id'] ?? 0);
if ($id) $pdo->prepare("DELETE FROM registrations WHERE id=? AND user_id=?")->execute([$id,$u['id']]);
header('Location: dashboard.php'); exit;

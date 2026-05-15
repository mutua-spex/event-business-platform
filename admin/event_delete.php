<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$id = (int)($_GET['id'] ?? 0);
if ($id) { $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$id]); }
header('Location: dashboard.php'); exit;

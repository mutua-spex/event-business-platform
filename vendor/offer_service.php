<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('vendor');
$u = current_user();
$eventId = (int)($_POST['event_id'] ?? 0);
$v = $pdo->prepare("SELECT id FROM vendors WHERE user_id=?"); $v->execute([$u['id']]); $vid = (int)$v->fetchColumn();
if ($eventId && $vid) {
    try {
        $pdo->prepare("INSERT INTO event_vendors (event_id, vendor_id, status) VALUES (?,?, 'pending')")->execute([$eventId,$vid]);
    } catch (PDOException $e) { /* duplicate */ }
}
header('Location: dashboard.php'); exit;

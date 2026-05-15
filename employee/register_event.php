<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('employee');
$u = current_user();
$eventId = (int)($_POST['event_id'] ?? 0);
if ($eventId) {
    $e = $pdo->prepare("SELECT capacity FROM events WHERE id=?"); $e->execute([$eventId]); $cap = (int)$e->fetchColumn();
    $c = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=?"); $c->execute([$eventId]);
    if ((int)$c->fetchColumn() < $cap) {
        try { $pdo->prepare("INSERT INTO registrations (event_id,user_id) VALUES (?,?)")->execute([$eventId,$u['id']]); }
        catch (PDOException $ex) {}
    }
}
header('Location: dashboard.php'); exit;

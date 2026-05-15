<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('employee');
$u = current_user();
$regs = $pdo->prepare("SELECT r.*, e.title, e.event_date, e.location, e.status FROM registrations r JOIN events e ON e.id=r.event_id WHERE r.user_id=? ORDER BY e.event_date ASC");
$regs->execute([$u['id']]); $regs = $regs->fetchAll();
$pageTitle='My Registrations';
include __DIR__ . '/../includes/header.php';
?>
<h1>My Event Registrations</h1>
<div class="card">
  <a href="/event-business-platform/index.php" class="btn btn-primary">Browse Events</a>
</div>
<div class="card">
<table><thead><tr><th>Event</th><th>Date</th><th>Location</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($regs as $r): ?>
<tr><td><?= e($r['title']) ?></td><td><?= date('M j, Y g:i A', strtotime($r['event_date'])) ?></td>
<td><?= e($r['location']) ?></td><td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td><a href="cancel.php?id=<?= (int)$r['id'] ?>" class="btn btn-danger" onclick="return confirm('Cancel registration?')">Cancel</a></td></tr>
<?php endforeach; ?>
<?php if (!$regs): ?><tr><td colspan="5" class="muted">You haven't registered for any events yet.</td></tr><?php endif; ?>
</tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

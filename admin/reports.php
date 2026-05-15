<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="event_report.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['Event','Date','Location','Status','Capacity','Registrations','Approved Vendors']);
    $rows = $pdo->query("SELECT e.title, e.event_date, e.location, e.status, e.capacity,
      (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) regs,
      (SELECT COUNT(*) FROM event_vendors ev WHERE ev.event_id=e.id AND ev.status='approved') vends
      FROM events e ORDER BY e.event_date DESC")->fetchAll();
    foreach ($rows as $r) fputcsv($out, $r);
    exit;
}
$rows = $pdo->query("SELECT e.title, e.event_date, e.location, e.status, e.capacity,
  (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) regs,
  (SELECT COUNT(*) FROM event_vendors ev WHERE ev.event_id=e.id AND ev.status='approved') vends
  FROM events e ORDER BY e.event_date DESC")->fetchAll();
$pageTitle='Reports';
include __DIR__ . '/../includes/header.php';
?>
<div class="row" style="justify-content:space-between"><h1>Event Reports</h1>
<a href="?export=1" class="btn btn-success">Export CSV</a></div>
<div class="card">
<table><thead><tr><th>Event</th><th>Date</th><th>Status</th><th>Registrations</th><th>Vendors</th></tr></thead>
<tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['title']) ?></td><td><?= date('M j, Y', strtotime($r['event_date'])) ?></td>
<td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td><?= (int)$r['regs'] ?>/<?= (int)$r['capacity'] ?></td><td><?= (int)$r['vends'] ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

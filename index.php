<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Browse Events';

$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT e.*, u.name as creator,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) AS reg_count
        FROM events e JOIN users u ON u.id=e.created_by WHERE 1=1";
$params = [];
if ($search !== '') { $sql .= " AND (e.title LIKE ? OR e.location LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($status !== '') { $sql .= " AND e.status = ?"; $params[] = $status; }
$sql .= " ORDER BY e.event_date ASC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$events = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1>Upcoming Business Events</h1>
<form method="get" class="card row">
  <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search by title or location" style="flex:2">
  <select name="status" style="flex:1">
    <option value="">All statuses</option>
    <?php foreach (['upcoming','ongoing','completed','cancelled'] as $s): ?>
      <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary" type="submit">Filter</button>
</form>

<div class="grid">
<?php foreach ($events as $ev): ?>
  <div class="event-card">
    <h3><?= e($ev['title']) ?></h3>
    <span class="badge badge-<?= e($ev['status']) ?>"><?= e($ev['status']) ?></span>
    <p class="event-meta">📅 <?= date('M j, Y g:i A', strtotime($ev['event_date'])) ?></p>
    <p class="event-meta">📍 <?= e($ev['location']) ?></p>
    <p class="event-meta">👥 <?= (int)$ev['reg_count'] ?> / <?= (int)$ev['capacity'] ?> registered</p>
    <p style="margin:10px 0;color:#475569;font-size:.92rem"><?= e(mb_strimwidth($ev['description'] ?? '', 0, 110, '...')) ?></p>
    <a href="event.php?id=<?= (int)$ev['id'] ?>" class="btn btn-primary">View Details</a>
  </div>
<?php endforeach; ?>
<?php if (!$events): ?><p class="muted">No events found.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

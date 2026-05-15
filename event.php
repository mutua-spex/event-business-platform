<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT e.*, u.name as creator FROM events e JOIN users u ON u.id=e.created_by WHERE e.id=?");
$stmt->execute([$id]);
$ev = $stmt->fetch();
if (!$ev) { http_response_code(404); die('Event not found'); }

$cnt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=?");
$cnt->execute([$id]); $regCount = (int)$cnt->fetchColumn();

$vstmt = $pdo->prepare("SELECT v.*, ev.status as offer_status, u.name as vendor_name
    FROM event_vendors ev JOIN vendors v ON v.id=ev.vendor_id JOIN users u ON u.id=v.user_id
    WHERE ev.event_id=? AND ev.status='approved'");
$vstmt->execute([$id]); $vendors = $vstmt->fetchAll();

$u = current_user();
$alreadyReg = false;
if ($u && $u['role']==='employee') {
    $r = $pdo->prepare("SELECT 1 FROM registrations WHERE event_id=? AND user_id=?");
    $r->execute([$id, $u['id']]); $alreadyReg = (bool)$r->fetchColumn();
}
$pageTitle = $ev['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1><?= e($ev['title']) ?></h1>
  <span class="badge badge-<?= e($ev['status']) ?>"><?= e($ev['status']) ?></span>
  <p class="event-meta">📅 <?= date('l, F j, Y g:i A', strtotime($ev['event_date'])) ?></p>
  <p class="event-meta">📍 <?= e($ev['location']) ?></p>
  <p class="event-meta">👥 <?= $regCount ?> / <?= (int)$ev['capacity'] ?> registered</p>
  <p class="event-meta">Organized by: <?= e($ev['creator']) ?></p>
  <p style="margin-top:14px"><?= nl2br(e($ev['description'] ?? '')) ?></p>

  <?php if ($u && $u['role']==='employee'): ?>
    <?php if ($alreadyReg): ?>
      <p class="alert alert-success" style="margin-top:16px">✓ You are registered for this event.</p>
    <?php elseif ($regCount >= $ev['capacity']): ?>
      <p class="alert alert-error" style="margin-top:16px">This event is full.</p>
    <?php elseif ($ev['status']==='upcoming'): ?>
      <form method="post" action="employee/register_event.php" style="margin-top:16px">
        <input type="hidden" name="event_id" value="<?= (int)$ev['id'] ?>">
        <button class="btn btn-success" type="submit">Register for this Event</button>
      </form>
    <?php endif; ?>
  <?php elseif ($u && $u['role']==='vendor'): ?>
    <form method="post" action="vendor/offer_service.php" style="margin-top:16px">
      <input type="hidden" name="event_id" value="<?= (int)$ev['id'] ?>">
      <button class="btn btn-primary" type="submit">Offer My Services</button>
    </form>
  <?php elseif (!$u): ?>
    <p class="muted" style="margin-top:16px"><a href="login.php">Login</a> as an employee to register, or as a vendor to offer services.</p>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Approved Vendors</h2>
  <?php if (!$vendors): ?>
    <p class="muted">No vendors approved yet.</p>
  <?php else: foreach ($vendors as $v): ?>
    <div style="padding:10px;border-bottom:1px solid #e2e8f0">
      <strong><?= e($v['company_name']) ?></strong> — <?= e($v['service_category']) ?>
      <p class="muted"><?= e($v['description']) ?> · ₹<?= number_format($v['price'],2) ?></p>
    </div>
  <?php endforeach; endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('vendor');
$u = current_user();
$v = $pdo->prepare("SELECT * FROM vendors WHERE user_id=?"); $v->execute([$u['id']]); $vendor = $v->fetch();
if (!$vendor) die('Vendor profile missing.');
$offers = $pdo->prepare("SELECT ev.*, e.title, e.event_date, e.location FROM event_vendors ev JOIN events e ON e.id=ev.event_id WHERE ev.vendor_id=? ORDER BY ev.offered_at DESC");
$offers->execute([$vendor['id']]); $offers = $offers->fetchAll();
$pageTitle='Vendor Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<h1>Vendor Dashboard</h1>
<div class="card">
  <h2><?= e($vendor['company_name']) ?></h2>
  <p class="muted"><?= e($vendor['service_category']) ?> · ₹<?= number_format($vendor['price'],2) ?></p>
  <p style="margin-top:8px"><?= e($vendor['description']) ?></p>
  <a href="profile.php" class="btn btn-ghost" style="margin-top:10px">Edit Profile</a>
  <a href="/event-business-platform/index.php" class="btn btn-primary">Browse Events to Offer Services</a>
</div>
<div class="card">
  <h2>My Service Offers</h2>
  <table><thead><tr><th>Event</th><th>Date</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($offers as $o): ?>
    <tr><td><?= e($o['title']) ?></td><td><?= date('M j, Y', strtotime($o['event_date'])) ?></td>
    <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td></tr>
  <?php endforeach; ?>
  <?php if (!$offers): ?><tr><td colspan="3" class="muted">No offers yet. Browse events and offer your services.</td></tr><?php endif; ?>
  </tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $offerId = (int)($_POST['offer_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($offerId && in_array($action,['approved','rejected'],true)) {
        $pdo->prepare("UPDATE event_vendors SET status=? WHERE id=?")->execute([$action,$offerId]);
    }
    header('Location: vendors.php'); exit;
}
$offers = $pdo->query("SELECT ev.id, ev.status, e.title as event_title, v.company_name, v.service_category, v.price, u.name as vendor_user
    FROM event_vendors ev JOIN events e ON e.id=ev.event_id JOIN vendors v ON v.id=ev.vendor_id JOIN users u ON u.id=v.user_id
    ORDER BY ev.offered_at DESC")->fetchAll();
$pageTitle = 'Vendor Offers';
include __DIR__ . '/../includes/header.php';
?>
<h1>Vendor Service Offers</h1>
<div class="card">
<table>
<thead><tr><th>Event</th><th>Vendor</th><th>Service</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($offers as $o): ?>
<tr>
  <td><?= e($o['event_title']) ?></td>
  <td><?= e($o['company_name']) ?> <span class="muted">(<?= e($o['vendor_user']) ?>)</span></td>
  <td><?= e($o['service_category']) ?></td>
  <td>₹<?= number_format($o['price'],2) ?></td>
  <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
  <td>
    <?php if ($o['status']==='pending'): ?>
    <form method="post" style="display:inline"><input type="hidden" name="offer_id" value="<?= (int)$o['id'] ?>"><input type="hidden" name="action" value="approved"><button class="btn btn-success">Approve</button></form>
    <form method="post" style="display:inline"><input type="hidden" name="offer_id" value="<?= (int)$o['id'] ?>"><input type="hidden" name="action" value="rejected"><button class="btn btn-danger">Reject</button></form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
<?php if (!$offers): ?><tr><td colspan="6" class="muted">No vendor offers yet.</td></tr><?php endif; ?>
</tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

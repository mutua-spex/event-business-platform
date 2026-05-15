<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$pageTitle = 'Admin Dashboard';

$stats = [
  'events' => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
  'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'vendors' => $pdo->query("SELECT COUNT(*) FROM vendors")->fetchColumn(),
  'registrations' => $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn(),
];
$events = $pdo->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) reg_count FROM events e ORDER BY e.event_date DESC")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Admin Dashboard</h1>
<div class="stats">
  <div class="stat"><div class="num"><?= (int)$stats['events'] ?></div><div class="lbl">Total Events</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['users'] ?></div><div class="lbl">Users</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['vendors'] ?></div><div class="lbl">Vendors</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['registrations'] ?></div><div class="lbl">Registrations</div></div>
</div>

<div class="card">
  <div class="row" style="justify-content:space-between">
    <h2>Events Management</h2>
    <div>
      <a href="event_form.php" class="btn btn-primary">+ Create Event</a>
      <a href="vendors.php" class="btn btn-ghost">Vendor Offers</a>
      <a href="users.php" class="btn btn-ghost">Users</a>
      <a href="reports.php" class="btn btn-ghost">Reports</a>
    </div>
  </div>
  <table>
    <thead><tr><th>Title</th><th>Date</th><th>Location</th><th>Status</th><th>Reg</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($events as $ev): ?>
      <tr>
        <td><?= e($ev['title']) ?></td>
        <td><?= date('M j, Y', strtotime($ev['event_date'])) ?></td>
        <td><?= e($ev['location']) ?></td>
        <td><span class="badge badge-<?= e($ev['status']) ?>"><?= e($ev['status']) ?></span></td>
        <td><?= (int)$ev['reg_count'] ?>/<?= (int)$ev['capacity'] ?></td>
        <td>
          <a href="event_form.php?id=<?= (int)$ev['id'] ?>" class="btn btn-ghost">Edit</a>
          <a href="event_delete.php?id=<?= (int)$ev['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete event?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

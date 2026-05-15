<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$pageTitle='Users';
include __DIR__ . '/../includes/header.php';
?>
<h1>All Users</h1>
<div class="card">
<table>
<thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Joined</th></tr></thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
<td><span class="badge badge-approved"><?= e($u['role']) ?></span></td>
<td><?= e($u['phone'] ?? '—') ?></td>
<td><?= date('M j, Y', strtotime($u['created_at'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

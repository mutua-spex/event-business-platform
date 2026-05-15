<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('vendor');
$u = current_user();
$v = $pdo->prepare("SELECT * FROM vendors WHERE user_id=?"); $v->execute([$u['id']]); $vendor = $v->fetch();
if (!$vendor) die('Vendor profile missing.');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("UPDATE vendors SET company_name=?, service_category=?, description=?, price=? WHERE id=?")
      ->execute([trim($_POST['company_name']),trim($_POST['service_category']),trim($_POST['description']),(float)$_POST['price'],$vendor['id']]);
    header('Location: dashboard.php'); exit;
}
$pageTitle='Edit Profile';
include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:560px;margin:0 auto">
<h1>Edit Vendor Profile</h1>
<form method="post">
<div class="field"><label>Company</label><input name="company_name" value="<?= e($vendor['company_name']) ?>" required></div>
<div class="field"><label>Service Category</label><input name="service_category" value="<?= e($vendor['service_category']) ?>" required></div>
<div class="field"><label>Description</label><textarea name="description" rows="4"><?= e($vendor['description']) ?></textarea></div>
<div class="field"><label>Price</label><input type="number" step="0.01" name="price" value="<?= e($vendor['price']) ?>"></div>
<button class="btn btn-primary">Save</button>
</form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Sign Up';
$errors = []; $success = false;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'employee';
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company_name'] ?? '');
    $category = trim($_POST['service_category'] ?? '');

    if (!$name || !$email || !$pass) $errors[] = 'Name, email and password are required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if (!in_array($role, ['vendor','employee'], true)) $errors[] = 'Invalid role.';
    if ($role==='vendor' && (!$company || !$category)) $errors[] = 'Vendor must provide company and service category.';

    if (!$errors) {
        $chk = $pdo->prepare("SELECT 1 FROM users WHERE email=?");
        $chk->execute([$email]);
        if ($chk->fetchColumn()) $errors[] = 'Email already registered.';
    }

    if (!$errors) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare("INSERT INTO users (name,email,password,role,phone) VALUES (?,?,?,?,?)");
            $ins->execute([$name,$email,$hash,$role,$phone ?: null]);
            $uid = (int)$pdo->lastInsertId();
            if ($role==='vendor') {
                $pdo->prepare("INSERT INTO vendors (user_id,company_name,service_category,description,price) VALUES (?,?,?,?,?)")
                    ->execute([$uid,$company,$category,$_POST['description'] ?? '', (float)($_POST['price'] ?? 0)]);
            }
            $pdo->commit();
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Registration failed: ' . $e->getMessage();
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:560px;margin:0 auto">
  <h1>Create Account</h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
  <?php if ($success): ?>
    <div class="alert alert-success">Account created! <a href="login.php">Login here</a>.</div>
  <?php else: ?>
  <form method="post">
    <div class="field"><label>Register as</label>
      <select name="role" id="roleSel" onchange="document.getElementById('vendorFields').style.display=this.value==='vendor'?'block':'none'">
        <option value="employee">Employee (register for events)</option>
        <option value="vendor">Vendor (offer services)</option>
      </select>
    </div>
    <div class="field"><label>Full Name</label><input name="name" required value="<?= e($_POST['name']??'') ?>"></div>
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div>
    <div class="field"><label>Phone</label><input name="phone" value="<?= e($_POST['phone']??'') ?>"></div>
    <div class="field"><label>Password (min 6)</label><input type="password" name="password" required></div>
    <div id="vendorFields" style="display:none">
      <div class="field"><label>Company Name</label><input name="company_name" value="<?= e($_POST['company_name']??'') ?>"></div>
      <div class="field"><label>Service Category</label>
        <select name="service_category">
          <option>Catering</option><option>Audio/Visual</option><option>Decoration</option>
          <option>Photography</option><option>Security</option><option>Transportation</option><option>Other</option>
        </select>
      </div>
      <div class="field"><label>Service Description</label><textarea name="description" rows="3"></textarea></div>
      <div class="field"><label>Starting Price</label><input type="number" step="0.01" name="price" value="0"></div>
    </div>
    <button class="btn btn-primary" type="submit">Sign Up</button>
    <a href="login.php" class="btn btn-ghost">Already have an account?</a>
  </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

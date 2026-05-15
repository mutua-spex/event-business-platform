<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Login'; $error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        $dest = match($user['role']) {
            'admin' => 'admin/dashboard.php',
            'vendor' => 'vendor/dashboard.php',
            default => 'employee/dashboard.php'
        };
        header("Location: $dest"); exit;
    } else $error = 'Invalid credentials.';
}
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:420px;margin:40px auto">
  <h1>Login</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn btn-primary" type="submit">Login</button>
    <a href="register.php" class="btn btn-ghost">Sign Up</a>
  </form>
  <p class="muted" style="margin-top:14px">Default admin: admin@platform.com / admin123</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

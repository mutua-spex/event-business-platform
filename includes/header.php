<?php
require_once __DIR__ . '/auth.php';
$u = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Event Business Platform</title>
<link rel="stylesheet" href="/event-business-platform/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <a href="/event-business-platform/index.php" class="brand">📅  EventHub Business </a>
    <nav>
      <a href="/event-business-platform/index.php">Events</a>
      <?php if ($u): ?>
        <?php if ($u['role'] === 'admin'): ?>
          <a href="/event-business-platform/admin/dashboard.php">Admin</a>
        <?php elseif ($u['role'] === 'vendor'): ?>
          <a href="/event-business-platform/vendor/dashboard.php">Vendor</a>
        <?php else: ?>
          <a href="/event-business-platform/employee/dashboard.php">My Registrations</a>
        <?php endif; ?>
        <span class="user-pill"><?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
        <a href="/event-business-platform/logout.php" class="btn btn-ghost">Logout</a>
      <?php else: ?>
        <a href="/event-business-platform/login.php" class="btn btn-ghost">Login</a>
        <a href="/event-business-platform/register.php" class="btn btn-primary">Sign Up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">

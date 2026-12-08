<?php
// includes/header.php
// Layout atas + navigasi (menu tampil sesuai izin RBAC pengguna).
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
requireLogin();
$user = currentUser();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($pageTitle ?? APP_NAME); ?> — <?php echo APP_NAME; ?></title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
  <strong><?php echo APP_NAME; ?></strong>
  <span><?php echo e($user['name']); ?> (<?php echo e($user['role_name']); ?>)</span>
  <a href="/logout.php">Logout</a>
</header>
<nav class="menu">
  <?php if (hasPermission('dashboard.view')): ?><a href="/dashboard.php">Dashboard</a><?php endif; ?>
  <?php if (hasPermission('employees.view')): ?><a href="/modules/employees/index.php">Data Karyawan</a><?php endif; ?>
  <?php if (hasPermission('attendances.view')): ?><a href="/modules/attendances/index.php">Data Absensi</a><?php endif; ?>
  <?php if (hasPermission('leave_requests.view')): ?><a href="/modules/leave_requests/index.php">Izin / Cuti</a><?php endif; ?>
  <?php if (hasPermission('rbac.view')): ?><a href="/modules/rbac/index.php">RBAC</a><?php endif; ?>
</nav>
<main class="container">
<?php if ($flash): ?>
  <div class="flash <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<?php
// dashboard.php — ringkasan kehadiran hari ini
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';
requirePermission('dashboard.view');

$pdo = getPDO();
$today = date('Y-m-d');
$totalKaryawan = (int) $pdo->query("SELECT COUNT(*) FROM employees WHERE status = 'Aktif'")->fetchColumn();
$hadirHariIni = (int) $pdo->prepare("SELECT COUNT(*) FROM attendances WHERE date = ? AND status IN ('Hadir','Terlambat')");
$hadirHariIni->execute([$today]);
$hadirHariIni = (int) $hadirHariIni->fetchColumn();
$terlambat = (int) $pdo->prepare("SELECT COUNT(*) FROM attendances WHERE date = ? AND status = 'Terlambat'");
$terlambat->execute([$today]);
$terlambat = (int) $terlambat->fetchColumn();
$menunggu = (int) $pdo->query("SELECT COUNT(*) FROM leave_requests WHERE status = 'Menunggu'")->fetchColumn();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Dashboard</h1>
<p>Selamat datang, <?php echo e($user['name']); ?>. Hari ini: <?php echo e(date('d F Y')); ?> — pukul <?php echo e(date('H:i')); ?> WIB.</p>
<div class="cards">
  <div class="card"><strong><?php echo $totalKaryawan; ?></strong><span>Karyawan Aktif</span></div>
  <div class="card"><strong><?php echo $hadirHariIni; ?></strong><span>Hadir Hari Ini</span></div>
  <div class="card"><strong><?php echo $terlambat; ?></strong><span>Terlambat Hari Ini</span></div>
  <div class="card"><strong><?php echo $menunggu; ?></strong><span>Pengajuan Menunggu</span></div>
</div>
<?php if (hasPermission('attendances.checkin')): ?>
  <p><a class="btn" href="/modules/attendances/checkin.php">Absen Masuk / Pulang</a></p>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

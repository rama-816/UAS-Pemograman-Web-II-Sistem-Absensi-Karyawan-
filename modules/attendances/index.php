<?php
// modules/attendances/index.php — READ Data Absensi
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth.php';
requirePermission('attendances.view');
$pdo = getPDO();
$user = currentUser();
// Karyawan hanya melihat absensinya sendiri.
if (isRole('Karyawan') && $user['employee_id']) {
    $stmt = $pdo->prepare(
        'SELECT a.*, e.name FROM attendances a JOIN employees e ON e.id = a.employee_id ' .
        'WHERE a.employee_id = ? ORDER BY a.date DESC LIMIT 100'
    );
    $stmt->execute([$user['employee_id']]);
} else {
    $stmt = $pdo->query(
        'SELECT a.*, e.name FROM attendances a JOIN employees e ON e.id = a.employee_id ' .
        'ORDER BY a.date DESC, e.name LIMIT 100'
    );
}
$rows = $stmt->fetchAll();
$pageTitle = 'Data Absensi';
require __DIR__ . '/../../includes/header.php';
?>
<h1>Data Absensi</h1>
<?php if (hasPermission('attendances.checkin')): ?><p><a class="btn" href="checkin.php">Absen Masuk / Pulang</a></p><?php endif; ?>
<?php if (hasPermission('attendances.create')): ?><p><a class="btn" href="create.php">+ Input Absensi Manual</a></p><?php endif; ?>
<table>
<tr><th>Tanggal</th><th>Karyawan</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
  <td><?php echo e($r['date']); ?></td>
  <td><?php echo e($r['name']); ?></td>
  <td><?php echo e($r['check_in'] ?? '-'); ?></td>
  <td><?php echo e($r['check_out'] ?? '-'); ?></td>
  <td><?php echo e($r['status']); ?></td>
  <td>
    <?php if (hasPermission('attendances.edit')): ?><a href="edit.php?id=<?php echo (int) $r['id']; ?>">Ubah</a><?php endif; ?>
    <?php if (hasPermission('attendances.delete')): ?>
    <form method="post" action="delete.php" style="display:inline" onsubmit="return confirm('Hapus absensi ini?')">
      <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
      <button type="submit">Hapus</button>
    </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

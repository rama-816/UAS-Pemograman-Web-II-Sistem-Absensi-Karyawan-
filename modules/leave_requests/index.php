<?php
// modules/leave_requests/index.php — READ Pengajuan Izin/Cuti
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth.php';
requirePermission('leave_requests.view');
$pdo = getPDO();
$user = currentUser();
if (isRole('Karyawan') && $user['employee_id']) {
    $stmt = $pdo->prepare(
        'SELECT lr.*, e.name FROM leave_requests lr JOIN employees e ON e.id = lr.employee_id ' .
        'WHERE lr.employee_id = ? ORDER BY lr.created_at DESC'
    );
    $stmt->execute([$user['employee_id']]);
} else {
    $stmt = $pdo->query(
        'SELECT lr.*, e.name FROM leave_requests lr JOIN employees e ON e.id = lr.employee_id ' .
        'ORDER BY lr.created_at DESC'
    );
}
$rows = $stmt->fetchAll();
$pageTitle = 'Izin / Cuti';
require __DIR__ . '/../../includes/header.php';
?>
<h1>Pengajuan Izin / Cuti</h1>
<?php if (hasPermission('leave_requests.create')): ?><p><a class="btn" href="create.php">+ Ajukan Izin / Cuti</a></p><?php endif; ?>
<table>
<tr><th>Karyawan</th><th>Jenis</th><th>Periode</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
  <td><?php echo e($r['name']); ?></td>
  <td><?php echo e($r['type']); ?></td>
  <td><?php echo e($r['start_date']); ?> s.d. <?php echo e($r['end_date']); ?></td>
  <td><?php echo e($r['reason']); ?></td>
  <td><?php echo e($r['status']); ?></td>
  <td>
    <?php if (hasPermission('leave_requests.approve') && $r['status'] === 'Menunggu'): ?>
    <form method="post" action="approve.php" style="display:inline">
      <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
      <input type="hidden" name="decision" value="Disetujui">
      <button type="submit">Setujui</button>
    </form>
    <form method="post" action="approve.php" style="display:inline">
      <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
      <input type="hidden" name="decision" value="Ditolak">
      <button type="submit">Tolak</button>
    </form>
    <?php endif; ?>
    <?php if (hasPermission('leave_requests.edit') && $r['status'] === 'Menunggu'): ?><a href="edit.php?id=<?php echo (int) $r['id']; ?>">Ubah</a><?php endif; ?>
    <?php if (hasPermission('leave_requests.delete')): ?>
    <form method="post" action="delete.php" style="display:inline" onsubmit="return confirm('Hapus pengajuan ini?')">
      <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
      <button type="submit">Hapus</button>
    </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

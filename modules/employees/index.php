<?php
// modules/employees/index.php — READ Data Karyawan
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth.php';
requirePermission('employees.view');
$pdo = getPDO();
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE name LIKE ? OR nip LIKE ? ORDER BY name');
    $stmt->execute(['%' . $q . '%', '%' . $q . '%']);
} else {
    $stmt = $pdo->query('SELECT * FROM employees ORDER BY name');
}
$rows = $stmt->fetchAll();
$pageTitle = 'Data Karyawan';
require __DIR__ . '/../../includes/header.php';
?>
<h1>Data Karyawan</h1>
<form method="get"><input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama / NIP">
<button type="submit">Cari</button></form>
<?php if (hasPermission('employees.create')): ?><p><a class="btn" href="create.php">+ Tambah Karyawan</a></p><?php endif; ?>
<table>
<tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Departemen</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
  <td><?php echo e($r['nip']); ?></td>
  <td><?php echo e($r['name']); ?></td>
  <td><?php echo e($r['position']); ?></td>
  <td><?php echo e($r['department']); ?></td>
  <td><?php echo e($r['status']); ?></td>
  <td>
    <?php if (hasPermission('employees.edit')): ?><a href="edit.php?id=<?php echo (int) $r['id']; ?>">Ubah</a><?php endif; ?>
    <?php if (hasPermission('employees.delete')): ?>
    <form method="post" action="delete.php" style="display:inline" onsubmit="return confirm('Hapus karyawan ini?')">
      <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
      <button type="submit">Hapus</button>
    </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

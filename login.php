<?php
// login.php — login dengan email + password, role diambil dari tabel users/roles
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = getPDO()->prepare(
        'SELECT u.*, r.name AS role_name FROM users u ' .
        'JOIN roles r ON r.id = u.role_id WHERE u.email = ? AND u.is_active = 1 LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['role_name'] = $user['role_name'];
        redirect('dashboard.php');
    }
    $error = 'Email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?php echo APP_NAME; ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="container login-box">
  <h1><?php echo APP_NAME; ?></h1>
  <p>Silakan login dengan akun demo di bawah ini.</p>
  <?php if ($error): ?><div class="flash error"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button type="submit">Login</button>
  </form>
  <h2>Akun Demo</h2>
  <ul>
    <li>Admin — admin@absensi.test / admin123</li>
    <li>HRD — hrd@absensi.test / hrd12345</li>
    <li>Karyawan — karyawan@absensi.test / karyawan123</li>
  </ul>
</main>
</body>
</html>

<?php
session_start();
include 'koneksi.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("location:login.php?pesan=logout");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($konek, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['username'] = $username;
        $_SESSION['status']   = "login";
        header("location:admin.php");
    } else {
        header("location:login.php?pesan=gagal");
    }
    exit();
}

if (!empty($_SESSION['username'])) header("location:admin.php");
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin — GAMEREV</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-wrapper">
  <div class="login-box">
    <h2>ADMIN LOGIN</h2>
    <p class="subtitle">Masuk ke panel pengelolaan review game</p>

    <?php if($pesan == 'gagal'): ?>
      <div class="alert-error">❌ Username atau password salah.</div>
    <?php elseif($pesan == 'logout'): ?>
      <div class="alert-success">✅ Berhasil logout.</div>
    <?php elseif($pesan == 'belum_login'): ?>
      <div class="alert-warning">⚠️ Silakan login terlebih dahulu.</div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="form-group mb-3">
        <label class="form-label">USERNAME</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="form-group mb-4">
        <label class="form-label">PASSWORD</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn-primary-custom">MASUK</button>
    </form>

    <div class="text-center mt-3">
      <a href="index.php" style="color:var(--muted);font-size:.85rem;">← Kembali ke Home</a>
    </div>
  </div>
</div>
</body>
</html>
<?php
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek apakah username sudah ada
    $cek = $conn->query("SELECT * FROM petugas WHERE username = '$username'");
    if ($cek->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $conn->query("INSERT INTO petugas (username, password) VALUES ('$username', '$password')");
        $success = "Registrasi berhasil! Silakan login.";
        header("refresh:2; url=login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Aplikasi Pengadaan</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg,rgb(241, 18, 18),rgb(236, 195, 8));
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .register-box {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .register-box h3 {
      font-weight: bold;
      margin-bottom: 20px;
      color:rgb(2, 26, 26);
    }

    .btn-primary {
      background-color:rgb(199, 15, 190);
      border: none;
    }

    .btn-primary:hover {
      background-color:rgb(233, 193, 14);
    }
  </style>
</head>
<body>

<div class="register-box">
  <div class="text-center">
    <img src="" alt="Register Icon" style="width: 64px;">
    <h3>Register</h3>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
    </div>
    <button type="submit" class="btn btn-primary w-100"> Daftar</button>
    <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login</a></p>
  </form>
</div>

</body>
</html>

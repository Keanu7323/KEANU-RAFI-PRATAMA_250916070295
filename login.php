<?php
session_start();
include 'koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->connect();

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM petugas WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION['login'] = true;
        $_SESSION['user'] = $data['username'];
        $_SESSION['level'] = $data['level'];      // asli dari database
        $_SESSION['role'] = $data['level'];       // tambahan: alias untuk tampil di dashboard

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}

// Jika sudah login, langsung alihkan
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Aplikasi Pengadaan</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #29bec6ff, #0dcaf0);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-box {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .login-box h3 {
      font-weight: bold;
      margin-bottom: 20px;
      color: #0dfdfdff;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-primary {
      background-color: #46bbabff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #1ca4e7ff;
    }
  </style>
</head>
<body>

<div class="login-box">
  <div class="text-center">
    <img src="https://img.icons8.com/fluency/96/lock.png" alt="Login Icon" style="width: 64px;">
    <h3>Login</h3>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">🔐 Login</button>
  </form>

  <div class="text-center mt-3">
    <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
  </div>
</div>

</body>
</html>

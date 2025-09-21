<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
    }

    .wrapper {
      display: flex;
      height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(135deg,rgb(155, 233, 12), #6610f2);
      color: #fff;
      padding: 20px;
    }

    .sidebar h4 {
      font-weight: bold;
    }

    .sidebar a {
      color: #fff;
      display: block;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 12px;
      transition: background 0.3s ease;
      font-weight: 500;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      text-decoration: none;
    }

    .content {
      flex: 1;
      padding: 50px;
      background: linear-gradient(to bottom,rgb(10, 99, 189), #ffffff);
      overflow-y: auto;
    }

    .dashboard-box {
      background:rgb(117, 216, 25);
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 0 25px rgba(0,0,0,0.08);
    }

    .dashboard-box h2 {
      font-size: 30px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .card-menu .card {
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 16px;
      height: 100%;
    }

    .card-menu .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .card-menu .card-body {
      padding: 30px 20px;
    }

    .card-menu .card-body div {
      font-size: 45px;
      margin-bottom: 15px;
    }

    @media (max-width: 576px) {
      .content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="wrapper">
  <!-- Sidebar -->
<div class="sidebar">
  <h4>APLIKASI PENGADAAN</h4>
  <p>
    Halo,keanu <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
    <?php if (isset($_SESSION['role'])): ?>
      (<?= ucfirst($_SESSION['role']) ?>)
    <?php endif; ?>!
  </p>
  <hr>
  <a href="dashboard.php">Dashboard</a>
  <a href="customer.php">Customer</a>

  <?php if ($_SESSION['role'] === 'petugas' || $_SESSION['role'] === 'admin'): ?>
    <a href="sales.php">Sales</a>
    <a href="item.php">Item</a>
  <?php endif; ?>

  <a href="transaction.php">Transaksi</a>
  <a href="logout.php" class="text-danger">Logout</a>
</div>


  <!-- Konten -->
  <div class="content">
    <div class="dashboard-box">
      <h2>
        Selamat Datang, Keanu Rafi Pratama <?= htmlspecialchars($_SESSION['user']) ?>
        <?php if (isset($_SESSION['role'])): ?>
          (<?= ucfirst($_SESSION['role']) ?>)
        <?php endif; ?>!
      </h2>
      <p class="text-muted">Silakan pilih salah satu menu ini ya temen temen</p>

<div class="container mt-4 card-menu">
  <div class="row g-4">
    <div class="col-md-6">
      <a href="customer.php" class="text-decoration-none text-dark">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <div></div>
            <h5 class="card-title">Customer</h5>
          </div>
        </div>
      </a>
    </div>

    <?php if ($_SESSION['role'] === 'petugas' || $_SESSION['role'] === 'admin'): ?>
    <div class="col-md-6">
      <a href="sales.php" class="text-decoration-none text-dark">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <div></div>
            <h5 class="card-title">Sales</h5>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6">
      <a href="item.php" class="text-decoration-none text-dark">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <div></div>
            <h5 class="card-title">Item</h5>
          </div>
        </div>
      </a>
    </div>
    <?php endif; ?>

    <div class="col-md-6">
      <a href="transaction.php" class="text-decoration-none text-dark">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <div></div>
            <h5 class="card-title">Transaksi</h5>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>


    </div>
  </div>
</div>

<script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>
</html>

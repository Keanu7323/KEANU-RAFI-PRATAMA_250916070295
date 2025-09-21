<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// BATAS AKSES PETUGAS
if ($_SESSION['level'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki hak akses ke halaman ini!'); window.location='dashboard.php';</script>";
    exit;
}

include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $editMode = true;
    $id_edit = $_GET['edit'];
    $result = $conn->query("SELECT * FROM item WHERE id_item = $id_edit");
    $editData = $result->fetch_assoc();
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_item'];
    $uom = $_POST['uom'];
    $beli = $_POST['harga_beli'];
    $jual = $_POST['harga_jual'];
    $conn->query("INSERT INTO item (nama_item, uom, harga_beli, harga_jual) VALUES ('$nama', '$uom', '$beli', '$jual')");
    header("Location: item.php");
    exit;
}

if (isset($_POST['edit'])) {
    $id = $_POST['id_item'];
    $nama = $_POST['nama_item'];
    $uom = $_POST['uom'];
    $beli = $_POST['harga_beli'];
    $jual = $_POST['harga_jual'];
    $conn->query("UPDATE item SET nama_item='$nama', uom='$uom', harga_beli='$beli', harga_jual='$jual' WHERE id_item=$id");
    header("Location: item.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM item WHERE id_item=$id");
    header("Location: item.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Barang</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    body, html { height: 100%; }
    .wrapper { display: flex; height: 100vh; }
    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      color: white;
      padding: 20px;
    }
    .sidebar h4 { font-weight: bold; }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: background 0.3s ease;
    }
    .sidebar a:hover {
      background-color: rgba(221, 12, 12, 0.93);
    }
    .content {
      flex: 1;
      padding: 20px;
      background-color:rgb(64, 228, 105);
      overflow-y: auto;
    }
    .card-form {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .table thead {
      background-color: #0d6efd;
      color: white;
    }
  </style>
</head>
<body>

<div class="wrapper">
  <!-- Sidebar -->
  <div class="sidebar">
    <h4>Aplikasi Pengadaan</h4>
    <p> Halo,Keanu <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></p>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="customer.php">Kelola Customer</a>
    <a href="sales.php">Kelola Sales</a>
    <?php if ($_SESSION['level'] === 'admin'): ?>
      <a href="item.php">Kelola Item</a>
    <?php endif; ?>
    <a href="transaction.php">Kelola Transaksi</a>
    <a href="logout.php" class="text-danger">Logout</a>
  </div>

  <!-- Konten -->
  <div class="content">
    <h3 class="mb-4">Data Barang</h3>

    <!-- Form -->
    <div class="card-form mb-4">
      <form method="post">
        <?php if ($editMode): ?>
          <input type="hidden" name="id_item" value="<?= $editData['id_item'] ?>">
        <?php endif; ?>
        <div class="mb-3">
          <input type="text" name="nama_item" placeholder="Nama Barang" class="form-control" required value="<?= $editMode ? htmlspecialchars($editData['nama_item']) : '' ?>">
        </div>
        <div class="mb-3">
          <input type="text" name="uom" placeholder="Satuan (UOM)" class="form-control" required value="<?= $editMode ? htmlspecialchars($editData['uom']) : '' ?>">
        </div>
        <div class="mb-3">
          <input type="number" step="0.01" name="harga_beli" placeholder="Harga Beli" class="form-control" required value="<?= $editMode ? $editData['harga_beli'] : '' ?>">
        </div>
        <div class="mb-3">
          <input type="number" step="0.01" name="harga_jual" placeholder="Harga Jual" class="form-control" required value="<?= $editMode ? $editData['harga_jual'] : '' ?>">
        </div>
        <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'warning' : 'primary' ?>">
          <?= $editMode ? ' Update' : ' Simpan' ?>
        </button>
      </form>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>UOM</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $result = $conn->query("SELECT * FROM item");
          while ($row = $result->fetch_assoc()):
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_item']) ?></td>
            <td><?= htmlspecialchars($row['uom']) ?></td>
            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
            <td>
              <a href="?edit=<?= $row['id_item'] ?>" class="btn btn-warning btn-sm"> Edit</a>
              <a href="?hapus=<?= $row['id_item'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')">🗑 Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>
</html>

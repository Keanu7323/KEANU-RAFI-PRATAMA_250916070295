<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM sales WHERE id_sales = $id");
    $editData = $result->fetch_assoc();
}

if (isset($_POST['tambah'])) {
    $tgl = $_POST['tgl'];
    $id_customer = $_POST['id_customer'];
    $do_number = $_POST['do_number'];
    $status = $_POST['status'];
    $conn->query("INSERT INTO sales (tgl_sales, id_customer, do_number, status) VALUES ('$tgl', '$id_customer', '$do_number', '$status')");
    header("Location: sales.php");
    exit;
}

if (isset($_POST['edit'])) {
    $id_sales = $_POST['id_sales'];
    $tgl = $_POST['tgl'];
    $id_customer = $_POST['id_customer'];
    $do_number = $_POST['do_number'];
    $status = $_POST['status'];
    $conn->query("UPDATE sales SET tgl_sales='$tgl', id_customer='$id_customer', do_number='$do_number', status='$status' WHERE id_sales=$id_sales");
    header("Location: sales.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM sales WHERE id_sales=$id");
    header("Location: sales.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Sales</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    body, html { height: 100%; }
    .wrapper { display: flex; height: 100vh; }
    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      color: white;
      padding: 50px;
    }
    .sidebar h4 { font-weight: bold; }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px;
      border-radius: 10px;
      margin-bottom: 10px;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background-color: rgba(255,255,255,0.1);
    }
    .content {
      flex: 1;
      padding: 20px;
      background-color:rgb(18, 234, 241);
      overflow-y: auto;
    }
    .card-form {
      background: white;
      border-radius: 12px;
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
    <p>Halo, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></p>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="customer.php">Kelola Customer</a>
    <a href="sales.php">Kelola Sales</a>
    <a href="item.php">Kelola Item</a>
    <a href="transaction.php">Kelola Transaksi</a>
    <a href="logout.php" class="text-danger">Logout</a>
  </div>

  <!-- Konten -->
  <div class="content">
    <h3 class="mb-4">Data Sales disini ya </h3>

    <!-- Form Input/Edit -->
    <div class="card-form mb-4">
      <form method="post">
        <?php if ($editMode): ?>
          <input type="hidden" name="id_sales" value="<?= $editData['id_sales'] ?>">
        <?php endif; ?>

        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" name="tgl" class="form-control" value="<?= $editMode ? $editData['tgl_sales'] : '' ?>" required>
        </div>

        <div class="mb-3">
          <label>Customer</label>
          <select name="id_customer" class="form-control" required>
            <option value="">Pilih Customer</option>
            <?php
            $cust = $conn->query("SELECT * FROM customer");
            while ($c = $cust->fetch_assoc()):
              $id = $c['id_customer'];
              $selected = ($editMode && $editData['id_customer'] == $id) ? 'selected' : '';
              echo "<option value='$id' $selected>{$c['nama_customer']}</option>";
            endwhile;
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label>DO Number</label>
          <input type="text" name="do_number" class="form-control" value="<?= $editMode ? $editData['do_number'] : '' ?>" required>
        </div>

        <div class="mb-3">
          <label>Status</label>
          <input type="text" name="status" class="form-control" value="<?= $editMode ? $editData['status'] : '' ?>" required>
        </div>

        <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'warning' : 'primary' ?>">
          <?= $editMode ? ' Update' : 'Simpan' ?>
        </button>
      </form>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>DO</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $sql = "SELECT sales.*, customer.nama_customer FROM sales 
                  JOIN customer ON sales.id_customer = customer.id_customer";
          $result = $conn->query($sql);
          while ($row = $result->fetch_assoc()):
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['tgl_sales']) ?></td>
            <td><?= htmlspecialchars($row['nama_customer']) ?></td>
            <td><?= htmlspecialchars($row['do_number']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
              <a href="?edit=<?= $row['id_sales'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="?hapus=<?= $row['id_sales'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"> Hapus</a>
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

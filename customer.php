<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

// Tambah data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $fax = $_POST['fax'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO customer (nama_customer, alamat, telp, fax, email) VALUES ('$nama', '$alamat', '$telp', '$fax', '$email')");
    header("Location: customer.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM customer WHERE id_customer=$id");
    header("Location: customer.php");
    exit;
}

// Edit data
$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM customer WHERE id_customer=$id");
    $editData = $result->fetch_assoc();
}

if (isset($_POST['edit'])) {
    $id = $_POST['id_customer'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $fax = $_POST['fax'];
    $email = $_POST['email'];

    $conn->query("UPDATE customer SET 
        nama_customer='$nama', 
        alamat='$alamat', 
        telp='$telp', 
        fax='$fax', 
        email='$email' 
        WHERE id_customer=$id");
    header("Location: customer.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Customer</title>
  <link href="bootstrap-5.3.7/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
    }
    .wrapper {
      display: flex;
      height: 100vh;
    }
    .sidebar {
      width: 250px;
      background: linear-gradient(45deg,rgb(108, 12, 163),rgb(131, 71, 226));
      color: #fff;
      padding: 20px;
    }
    .sidebar a {
      color: #fff;
      display: block;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 10px;
      transition: all 0.3s ease;
    }
    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      text-decoration: none;
    }
    .content {
      flex: 1;
      padding: 40px;
      background-color:rgb(219, 201, 38);
      overflow-y: auto;
    }
    .form-control, textarea {
      border-radius: 10px;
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
    <h4 class="mb-4">Pengadaan Barang</h4>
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
    <h3 class="mb-4">Data Customer</h3>

    <!-- Form Tambah/Edit -->
    <form method="post" class="mb-4 bg-white p-4 rounded shadow-sm">
        <?php if ($editMode): ?>
            <input type="hidden" name="id_customer" value="<?= $editData['id_customer'] ?>">
        <?php endif; ?>
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama" value="<?= $editMode ? $editData['nama_customer'] : '' ?>" required>
        </div>
        <div class="mb-3">
            <textarea name="alamat" class="form-control" placeholder="Alamat" required><?= $editMode ? $editData['alamat'] : '' ?></textarea>
        </div>
        <div class="mb-3">
            <input type="text" name="telp" class="form-control" placeholder="Telepon" value="<?= $editMode ? $editData['telp'] : '' ?>" required>
        </div>
        <div class="mb-3">
            <input type="text" name="fax" class="form-control" placeholder="Fax" value="<?= $editMode ? $editData['fax'] : '' ?>">
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" value="<?= $editMode ? $editData['email'] : '' ?>">
        </div>
        <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'primary' : 'success' ?>">
            <?= $editMode ? 'Update Customer' : 'Tambah Customer' ?>
        </button>
    </form>

    <!-- Tabel -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
          <thead>
              <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Alamat</th>
                  <th>Telp</th>
                  <th>Fax</th>
                  <th>Email</th>
                  <th>Aksi</th>
              </tr>
          </thead>
          <tbody>
          <?php
          $no = 1;
          $result = $conn->query("SELECT * FROM customer");
          while ($row = $result->fetch_assoc()):
          ?>
              <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                  <td><?= htmlspecialchars($row['alamat']) ?></td>
                  <td><?= htmlspecialchars($row['telp']) ?></td>
                  <td><?= htmlspecialchars($row['fax']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td>
                      <a href="?edit=<?= $row['id_customer'] ?>" class="btn btn-sm btn-warning"> Edit</a>
                      <a href="?hapus=<?= $row['id_customer'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus customer ini?')"> Hapus</a>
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

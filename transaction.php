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
    $id_edit = $_GET['edit'];
    $result = $conn->query("SELECT * FROM transaction WHERE id_transaction = $id_edit");
    $editData = $result->fetch_assoc();
}

if (isset($_POST['tambah'])) {
    $id_item = $_POST['id_item'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];
    $amount = $qty * $price;
    $conn->query("INSERT INTO transaction (id_item, quantity, price, amount) VALUES ('$id_item', '$qty', '$price', '$amount')");
    header("Location: transaction.php");
    exit;
}

if (isset($_POST['edit'])) {
    $id = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];
    $amount = $qty * $price;
    $conn->query("UPDATE transaction SET id_item='$id_item', quantity='$qty', price='$price', amount='$amount' WHERE id_transaction=$id");
    header("Location: transaction.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM transaction WHERE id_transaction=$id");
    header("Location: transaction.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Transaksi</title>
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
      background-color: rgba(255,255,255,0.1);
    }
    .content {
      flex: 1;
      padding: 40px;
      background-color:rgb(17, 116, 214);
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
    <h3 class="mb-4">Data Transaksi</h3>

    <!-- Form -->
    <div class="card-form mb-4">
      <form method="post">
        <?php if ($editMode): ?>
          <input type="hidden" name="id_transaction" value="<?= $editData['id_transaction'] ?>">
        <?php endif; ?>
        <div class="mb-3">
          <label>Pilih Barang</label>
          <select name="id_item" class="form-control" required>
              <option value="">-- Pilih Barang --</option>
              <?php
              $item = $conn->query("SELECT * FROM item");
              while ($i = $item->fetch_assoc()):
                  $id = $i['id_item'];
                  $nama = $i['nama_item'];
                  $selected = ($editMode && $editData['id_item'] == $id) ? 'selected' : '';
                  echo "<option value='$id' $selected>$nama</option>";
              endwhile;
              ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Jumlah</label>
          <input type="number" name="quantity" class="form-control" required value="<?= $editMode ? $editData['quantity'] : '' ?>">
        </div>
        <div class="mb-3">
          <label>Harga Satuan</label>
          <input type="number" step="0.01" name="price" class="form-control" required value="<?= $editMode ? $editData['price'] : '' ?>">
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
            <th>Barang</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $sql = "SELECT transaction.*, item.nama_item FROM transaction JOIN item ON transaction.id_item = item.id_item";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()):
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_item']) ?></td>
            <td><?= htmlspecialchars($row['quantity']) ?></td>
            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
            <td>
              <a href="?edit=<?= $row['id_transaction'] ?>" class="btn btn-warning btn-sm"> Edit</a>
              <a href="?hapus=<?= $row['id_transaction'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')"> Hapus</a>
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

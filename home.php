<?php
session_start();
require("koneksi.php");

// Cek apakah sudah login
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user dari session
$userName = $_SESSION['user_fullname'];
$userLevel = $_SESSION['level'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #343a40 !important;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        .btn-custom {
            border-radius: 25px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Dashboard</span>
    <span class="text-white">
      Halo, <?= $userName; ?> (<?= $userLevel == 1 ? 'Admin' : 'User'; ?>)
      | <a href="logout.php" class="text-decoration-none text-danger">Logout</a>
    </span>
  </div>
</nav>

<div class="container mt-4">
  <div class="card p-4">
    <h4 class="mb-4 text-center">Data Barang</h4>

    <?php
    // Ambil data dari database
    $query = mysqli_query($koneksi, "SELECT * FROM barang");
    ?>

    <table class="table table-bordered table-hover text-center">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nama Barang</th>
          <th>Harga</th>
          <th>Stok</th>
          <?php if ($userLevel == 1): ?>
            <th>Aksi</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['harga']; ?></td>
            <td><?= $row['stok']; ?></td>
            <?php if ($userLevel == 1): ?>
              <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning btn-custom">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger btn-custom" onclick="return confirm('Hapus data ini?')">Hapus</a>
              </td>
            <?php endif; ?>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php if ($userLevel == 1): ?>
      <div class="text-end mt-3">
        <a href="tambah.php" class="btn btn-success btn-custom">+ Tambah Data</a>
      </div>
    <?php endif; ?>

  </div>
</div>

</body>
</html>

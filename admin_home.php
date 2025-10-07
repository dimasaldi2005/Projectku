<?php
session_start();
require("koneksi.php");

// Cek apakah sudah login
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah user adalah admin (level 1)
if ($_SESSION['level'] != 1) {
    header("Location: home.php"); // kalau bukan admin, lempar ke halaman user
    exit;
}

// Ambil data user_detail dari database
$result = mysqli_query($koneksi, "SELECT * FROM user_detail");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .navbar {
      background-color: #343a40;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: #fff !important;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Admin Panel</a>
    <div class="d-flex">
      <span class="navbar-text me-3">
        Halo, <?= $_SESSION['user_fullname']; ?>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <h3 class="mb-4 text-center">Daftar Pengguna</h3>

  <!-- Tabel Data User -->
  <div class="card p-4">
    <table class="table table-bordered table-striped text-center">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Password</th>
          <th>Level</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['user_fullname']; ?></td>
            <td><?= $row['user_email']; ?></td>
            <td><?= $row['user_password']; ?></td>
            <td><?= $row['level'] == 1 ? 'Admin' : 'User'; ?></td>
            <td>
              <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="hapus_user.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <div class="text-end">
      <a href="tambah_user.php" class="btn btn-primary">+ Tambah User</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

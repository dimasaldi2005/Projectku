<?php
require("koneksi.php");
session_start();

// Jika belum login, kembali ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user dari session
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
$user_level = $_SESSION['level'] ?? 2; // default 2 (user)

// Jika admin → tampilkan semua user
// Jika user biasa → tampilkan hanya datanya sendiri
if ($user_level == 1) {
    $query = "SELECT * FROM user_detail";
} else {
    $query = "SELECT * FROM user_detail WHERE id = '$user_id'";
}
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      animation: fadeInBody 1s ease-in-out;
    }
    @keyframes fadeInBody { from { opacity: 0; } to { opacity: 1; } }
    .navbar { background-color: #343a40 !important; animation: slideDown 0.8s ease; }
    @keyframes slideDown { from { transform: translateY(-80px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .card { border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: transform 0.3s, box-shadow 0.3s; }
    .card:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .table thead { background: linear-gradient(135deg, #495057, #212529); color: #fff; }
    .badge-level { padding: 6px 10px; border-radius: 8px; font-size: 0.8rem; }
    .badge-admin { background: #dc3545; color: #fff; }
    .badge-user { background: #198754; color: #fff; }
    .btn-action { margin-right: 4px; transition: all 0.3s ease; }
    .btn-action:hover { transform: scale(1.15) rotate(-3deg); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">UserApp</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
        <?php if ($user_level == 1): // Admin ?>
          <li class="nav-item"><a class="nav-link" href="register.php">Tambah User</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-dark text-white text-center">
      <h4 class="mb-0">✨ Daftar User ✨</h4>
    </div>
    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead class="text-center">
          <tr>
            <th>No</th>
            <th>Email</th>
            <th>Password</th>
            <th>Nama</th>
            <th>Level</th>
            <?php if ($user_level == 1): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['user_email']); ?></td>
            <td><?= htmlspecialchars($row['user_password']); ?></td>
            <td><?= htmlspecialchars($row['user_fullname']); ?></td>
            <td class="text-center">
              <?php if ($row['level'] == 1) { ?>
                <span class="badge-level badge-admin">Admin</span>
              <?php } else { ?>
                <span class="badge-level badge-user">User</span>
              <?php } ?>
            </td>
            <?php if ($user_level == 1): ?>
              <td class="text-center">
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning btn-action">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-action" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
              </td>
            <?php endif; ?>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

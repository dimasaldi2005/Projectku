<?php
require('koneksi.php');

if (isset($_POST['register'])) {
    $userMail  = $_POST['txt_email'];
    $userPass  = $_POST['txt_pass'];
    $userName  = $_POST['txt_nama'];
    $userLevel = $_POST['txt_level']; // ambil level dari form

    // Validasi sederhana biar gak ada field kosong
    if (!empty($userMail) && !empty($userPass) && !empty($userName)) {
        // Simpan ke database
        $query = "INSERT INTO user_detail (user_email, user_password, user_fullname, level)
                  VALUES ('$userMail', '$userPass', '$userName', '$userLevel')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
            exit;
        } else {
            echo "<script>alert('Registrasi gagal! Periksa koneksi atau struktur tabel.');</script>";
        }
    } else {
        echo "<script>alert('Semua kolom harus diisi!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #000, #333, #555, #fff);
      background-size: 400% 400%;
      animation: gradientBG 10s ease infinite;
    }
    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      animation: fadeInUp 0.8s ease both;
      background: #fff;
      position: relative;
      z-index: 2;
    }
    @keyframes fadeInUp {
      from { transform: translateY(30px); opacity: 0; }
      to   { transform: translateY(0); opacity: 1; }
    }
    .card-header {
      background-color: #343a40;
    }
    .btn-custom {
      border-radius: 25px;
      transition: 0.3s ease;
    }
    .btn-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    }
    .form-animate {
      opacity: 0;
      transform: translateX(-20px);
      animation: slideIn 0.6s forwards;
    }
    .form-animate:nth-child(1) { animation-delay: 0.3s; }
    .form-animate:nth-child(2) { animation-delay: 0.5s; }
    .form-animate:nth-child(3) { animation-delay: 0.7s; }
    .form-animate:nth-child(4) { animation-delay: 0.9s; }
    @keyframes slideIn {
      to { opacity: 1; transform: translateX(0); }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="card-header text-white text-center">
          <h4 class="mb-0">Buat Akun Baru</h4>
        </div>
        <div class="card-body p-4">
          <form action="register.php" method="POST">
            <div class="mb-3 form-animate">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="txt_email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="mb-3 form-animate">
              <label for="pass" class="form-label">Password</label>
              <input type="password" id="pass" name="txt_pass" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="mb-3 form-animate">
              <label for="nama" class="form-label">Nama Pengguna</label>
              <input type="text" id="nama" name="txt_nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>

            <!-- Tambahan pilihan level -->
            <div class="mb-3 form-animate">
              <label for="level" class="form-label">Daftar Sebagai</label>
              <select id="level" name="txt_level" class="form-select" required>
                <option value="" disabled selected>Pilih peran</option>
                <option value="1">Admin</option>
                <option value="2">User</option>
              </select>
            </div>

            <div class="d-grid form-animate">
              <button type="submit" name="register" class="btn btn-dark btn-custom">Daftar</button>
            </div>
          </form>
        </div>
        <div class="card-footer text-center bg-light">
          <p class="mb-0">Sudah punya akun? 
            <a href="login.php" class="text-decoration-none fw-bold text-dark">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

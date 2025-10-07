<?php
session_start();
require("koneksi.php");

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek user di database
    $query = "SELECT * FROM user_detail WHERE user_email='$email' AND user_password='$password'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Simpan data ke session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_fullname'] = $row['user_fullname'];
        $_SESSION['user_email'] = $row['user_email'];
        $_SESSION['level'] = $row['level']; // kolom level dari database

        // Arahkan berdasarkan level
        if ($row['level'] == 1) {
            header("Location: admin_home.php"); // admin
            exit;
        } elseif ($row['level'] == 2) {
            header("Location: home.php"); // user biasa
            exit;
        } else {
            $error = "Level pengguna tidak dikenali!";
        }

    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: #343a40;
            border-radius: 12px 12px 0 0;
        }
        .btn-custom {
            border-radius: 25px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0">Login</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($error)) : ?>
                        <div class="alert alert-danger text-center"><?= $error; ?></div>
                    <?php endif; ?>
                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="email" name="email" class="form-control" 
                                   placeholder="Masukkan email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" 
                                   placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-dark btn-custom">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center bg-light">
                    <p class="mb-0">Belum punya akun? 
                        <a href="register.php" class="text-decoration-none fw-bold text-dark">Daftar</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

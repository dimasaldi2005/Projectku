<?php
require ("koneksi.php");

if (isset($_POST['update'])) {
    $userId   = $_POST['txt_id'];
    $userMail = $_POST['txt_email'];
    $userPass = $_POST['txt_pass'];
    $userName = $_POST['txt_nama'];

    $query = "UPDATE user_detail 
              SET user_password='$userPass', user_fullname='$userName' 
              WHERE id='$userId'";
    $result = mysqli_query($koneksi, $query);
    header("Location: home.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM user_detail WHERE id='$id'";
$result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

while ($row = mysqli_fetch_array($result)) {
    $userId   = $row['id'];
    $userMail = $row['user_email'];
    $userPass = $row['user_password'];
    $userName = $row['user_fullname'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data User</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: #343a40;
            color: #fff;
            border-radius: 12px 12px 0 0;
            text-align: center;
        }
        .form-control {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0 fw-bold">✏️ Edit Data User</h4>
                </div>
                <div class="card-body p-4">
                    <form action="edit.php" method="POST">
                        <input type="hidden" name="txt_id" value="<?php echo $userId; ?>">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="email" name="txt_email" 
                                   class="form-control" 
                                   value="<?php echo $userMail; ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="pass" class="form-label">Password</label>
                            <input type="text" id="pass" name="txt_pass" 
                                   class="form-control" 
                                   value="<?php echo $userPass; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="txt_nama" 
                                   class="form-control" 
                                   value="<?php echo $userName; ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="home.php" class="btn btn-outline-secondary">⬅ Kembali</a>
                            <button type="submit" name="update" class="btn btn-outline-secondary">✔ Update</button>
                        </div>
                    </form>
                </div>

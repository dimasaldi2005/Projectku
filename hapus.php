<?php
require('koneksi.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM user_detail WHERE id='$id'");
    $data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: #343a40;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-0">Konfirmasi Hapus</h5>
                </div>
                <div class="card-body text-center">
                    <p>Apakah Anda yakin ingin menghapus user ini?</p>
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> <?= $data['user_email']; ?></li>
                        <li><strong>Nama:</strong> <?= $data['user_fullname']; ?></li>
                    </ul>
                    <form method="POST" class="d-flex justify-content-center gap-2">
                        <input type="hidden" name="id" value="<?= $data['id']; ?>">
                        <button type="submit" name="hapus" class="btn btn-outline-danger">Ya, Hapus</button>
                        <a href="home.php" class="btn btn-outline-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    mysqli_query($koneksi, "DELETE FROM user_detail WHERE id='$id'") or die(mysqli_error($koneksi));
    header("Location: home.php");
    exit;
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include 'koneksi.php';
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Absen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4">
        <h4>Absen Hari Ini</h4>

        <form method="POST" action="proses_absen.php">

            <label>Masukkan Token</label>
            <input type="text" name="token" class="form-control" required>

            <br>

            <button class="btn btn-primary">Absen Sekarang</button>

        </form>
    </div>

</div>

</body>
</html>
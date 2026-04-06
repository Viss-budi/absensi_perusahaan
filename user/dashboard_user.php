<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'karyawan') {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

// ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT users.*, divisi.nama_divisi 
    FROM users 
    LEFT JOIN divisi ON users.divisi_id = divisi.id
    WHERE users.id='$id'
"));

// cek absen
$today = date('Y-m-d');
$cek = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE user_id='$id' AND tanggal='$today'
");

$sudah_absen = mysqli_num_rows($cek) > 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
}

/* navbar */
.navbar {
    border-radius: 0 0 15px 15px;
}

/* welcome */
.welcome-box {
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color: white;
    border-radius: 20px;
    padding: 25px;
}

/* menu card */
.menu-card {
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transition: 0.3s;
    cursor: pointer;
}

.menu-card:hover {
    transform: translateY(-5px);
}

.menu-card i {
    font-size: 40px;
}

/* status */
.status-badge {
    font-size: 14px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <span class="navbar-brand fw-bold">Absensi Online</span>

        <a href="logout.php" class="btn btn-warning btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>


    <!-- CONTENT DINAMIS -->
    <div class="mt-4">
        <?php include 'menu.php'; ?>
    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
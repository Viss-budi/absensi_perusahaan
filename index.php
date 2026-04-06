<?php
session_start();

// 🔒 Kalau sudah login
if (isset($_SESSION['id'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
        exit;
    } elseif ($_SESSION['role'] == 'user') {
        header("Location: user/index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Absensi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
        }

        .main-card {
            border-radius: 20px;
            transition: 0.3s;
        }

        .main-card:hover {
            transform: translateY(-5px);
        }

        .btn {
            border-radius: 12px;
            padding: 10px;
            font-weight: 500;
        }

        .btn:hover {
            transform: scale(1.03);
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card main-card shadow-lg p-4 text-center" style="width: 380px;">

        <!-- ICON -->
        <div class="mb-3">
            <i class="bi bi-clipboard-check-fill text-primary" style="font-size: 50px;"></i>
        </div>

        <!-- TITLE -->
        <h3 class="mb-2">Sistem Absensi</h3>
        <p class="text-muted mb-4">Silakan login sesuai role</p>

        <!-- BUTTON ADMIN -->
        <a href="admin/login.php" class="btn btn-primary w-100 mb-3">
            <i class="bi bi-shield-lock"></i> Login Admin
        </a>

        <!-- BUTTON USER -->
        <a href="user/login.php" class="btn btn-success w-100">
            <i class="bi bi-person"></i> Login Karyawan
        </a>

    </div>

</div>

</body>
</html>
<?php
include 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// ambil data absensi user
$data = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE user_id='$user_id' 
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Absensi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }

        .card {
            border-radius: 20px;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i> Riwayat Absensi
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Status</th>
                            <th>IP</th>
                            <th>Device</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($data) > 0) :
                            while ($row = mysqli_fetch_assoc($data)) :
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <!-- FORMAT TANGGAL -->
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>

                            <td><?= $row['jam_masuk'] ?></td>

                            <!-- STATUS -->
                            <td>
                                <?php if ($row['status'] == 'hadir') : ?>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Hadir
                                </span>

                            <?php elseif ($row['status'] == 'telat') : ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-clock"></i> Telat
                                </span>

                            <?php elseif ($row['status'] == 'alpha') : ?>
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Alpha
                                </span>

                            <?php else : ?>
                                <span class="badge bg-secondary">
                                    Tidak diketahui
                                </span>
                            <?php endif; ?>
                            </td>

                            <td><?= $row['ip'] ?? '-' ?></td>
                            <td style="font-size: 12px;"><?= $row['device'] ?></td>
                        </tr>
                        <?php 
                            endwhile;
                        else :
                        ?>
                        <tr>
                            <td colspan="6">Belum ada data absensi</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <!-- BUTTON KEMBALI -->
    <div class="mt-3">
        <a href="index.php?menu=home" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
<?php
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

// 🔒 Proteksi login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// ================== STATISTIK ==================
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_departemen = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM departemen"));
$total_divisi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM divisi"));
$total_absensi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE tanggal=CURDATE()"));

// ================== CHART ==================
$chart_data = [];
$chart_label = [];

$nama_hari = [
    'Sun'=>'Minggu','Mon'=>'Senin','Tue'=>'Selasa',
    'Wed'=>'Rabu','Thu'=>'Kamis','Fri'=>'Jumat','Sat'=>'Sabtu'
];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $hari = $nama_hari[date('D', strtotime($tgl))];

    $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi WHERE tanggal='$tgl'");
    $d = mysqli_fetch_assoc($q);

    $chart_label[] = $hari;
    $chart_data[] = $d['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<style>
body {
    background: #f1f5f9;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    background: #4e73df;
    color: white;
    padding: 20px;
}

.sidebar a {
    color: white;
    display: block;
    padding: 10px;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 5px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Content */
.content {
    padding: 20px;
}

/* Card */
.card-dashboard {
    border-radius: 20px;
    padding: 20px;
    color: white;
    position: relative;
    overflow: hidden;
    transition: 0.3s;
}

.card-dashboard:hover {
    transform: translateY(-5px);
}

.card-dashboard i {
    position: absolute;
    right: 15px;
    bottom: 10px;
    opacity: 0.3;
    font-size: 60px;
}

/* Warna */
.bg-blue { background: linear-gradient(135deg,#4e73df,#224abe); }
.bg-green { background: linear-gradient(135deg,#1cc88a,#13855c); }
.bg-orange { background: linear-gradient(135deg,#f6c23e,#dda20a); }
.bg-red { background: linear-gradient(135deg,#e74a3b,#be2617); }

/* Chart */
.chart-card {
    border-radius: 20px;
    background: white;
    padding: 20px;
    margin-top: 20px;
}
</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">
        <h4 class="mb-4">Admin</h4>

        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="index.php?menu=generate_token"><i class="bi bi-key"></i> Generate Token</a>
        <a href="index.php?menu=user"><i class="bi bi-people"></i> User</a>
        <a href="index.php?menu=rekap_absen"><i class="bi bi-clipboard-data"></i> Rekap</a>

        <hr>

        <a href="logout.php" class="text-warning">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 content">

        <h4 class="mb-4 fw-bold">Dashboard</h4>

        <!-- CARD -->
        <div class="row g-4">

            <div class="col-md-3">
                <div class="card-dashboard bg-blue">
                    <h6>Total User</h6>
                    <h2><?= $total_user ?></h2>
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-dashboard bg-green">
                    <h6>Departemen</h6>
                    <h2><?= $total_departemen ?></h2>
                    <i class="bi bi-building"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-dashboard bg-orange">
                    <h6>Divisi</h6>
                    <h2><?= $total_divisi ?></h2>
                    <i class="bi bi-diagram-3"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-dashboard bg-red">
                    <h6>Absensi Hari Ini</h6>
                    <h2><?= $total_absensi ?></h2>
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>

        </div>

        <!-- MENU DINAMIS -->
        <div class="mt-4">
            <?php include "menu.php"; ?>
        </div>

        <!-- CHART -->
        <div class="chart-card">
            <h5>Statistik Absensi 7 Hari</h5>
            <canvas id="chartAbsensi"></canvas>
        </div>

    </div>

</div>
</div>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('chartAbsensi');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_label) ?>,
        datasets: [{
            label: 'Jumlah Absensi',
            data: <?= json_encode($chart_data) ?>,
            backgroundColor: '#4e73df'
        }]
    }
});
</script>

<!-- DATATABLE -->
<script>
$(document).ready(function () {

    if ($('#tabelUser').length) {

        if ($.fn.DataTable.isDataTable('#tabelUser')) {
            $('#tabelUser').DataTable().destroy();
        }

        $('#tabelUser').DataTable({
            pageLength: 5,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    }

});
</script>

<?php include 'footer.php'; ?>

</body>
</html>
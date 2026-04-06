<?php
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

// ambil tanggal dari filter
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

// query rekap
$data = mysqli_query($conn, "
    SELECT 
        u.nama,
        d.nama_departemen,
        v.nama_divisi,
        a.jam_masuk,
        a.status,
        a.tanggal
    FROM users u
    LEFT JOIN absensi a 
        ON u.id = a.user_id 
        AND a.tanggal = '$tanggal'
    LEFT JOIN departemen d ON u.departemen_id = d.id
    LEFT JOIN divisi v ON u.divisi_id = v.id
    WHERE u.role = 'karyawan'
    ORDER BY u.nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap Absensi</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

</head>

<body>

<div class="container mt-4">

<div class="card p-4 shadow">
    <h4>Rekap Absensi</h4>

    <!-- FILTER -->
    <form method="GET" class="mb-3">
        <input type="hidden" name="menu" value="rekap_absen">

        <input type="date" name="tanggal" value="<?= $tanggal ?>" 
        class="form-control" style="width:200px; display:inline-block;">

        <button class="btn btn-primary">Filter</button>
    </form>

    <a href="export_absen.php?tanggal=<?= $tanggal ?>" 
    class="btn btn-success mb-3">
    Export Excel
    </a>

    <div class="table-responsive">
        <table id="tabelAbsensi" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Departemen</th>
                    <th>Divisi</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            <?php 
            $no = 1;
            while($d = mysqli_fetch_assoc($data)) : 
            
            if (!$d['status']) {
                $status = 'alpha';
                $jam = '-';
            } else {
                $status = $d['status'];
                $jam = $d['jam_masuk'];
            }

            // warna status
            if ($status == 'hadir') $badge = 'success';
            elseif ($status == 'telat') $badge = 'warning';
            elseif ($status == 'alpha') $badge = 'danger';
            else $badge = 'secondary';
            ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['nama_departemen'] ?></td>
                <td><?= $d['nama_divisi'] ?></td>
                <td><?= $jam ?></td>
                <td>
                    <span class="badge bg-<?= $badge ?>">
                        <?= strtoupper($status) ?>
                    </span>
                </td>
            </tr>

            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</div>

<!-- INIT DATATABLE -->
<script>
$(document).ready(function() {
    $('#tabelAbsensi').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
});
</script>

</body>
</html>
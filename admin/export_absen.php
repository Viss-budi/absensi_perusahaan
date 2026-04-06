<?php
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

// header excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=rekap_absensi_$tanggal.xls");

// query data
$data = mysqli_query($conn, "
    SELECT 
        u.nama,
        d.nama_departemen,
        v.nama_divisi,
        a.jam_masuk,
        a.status
    FROM users u
    LEFT JOIN absensi a 
        ON u.id = a.user_id 
        AND a.tanggal = '$tanggal'
    LEFT JOIN departemen d ON u.departemen_id = d.id
    LEFT JOIN divisi v ON u.divisi_id = v.id
    WHERE u.role = 'karyawan'
    ORDER BY u.nama ASC
");

$total_data = mysqli_num_rows($data);
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-family: Arial;
    }

    th {
        background-color: #4e73df;
        color: white;
        padding: 8px;
        text-align: center;
    }

    td {
        padding: 6px;
    }

    .center { text-align: center; }
    .bold { font-weight: bold; }

    .title {
        font-size: 18px;
        font-weight: bold;
    }

    .subtitle {
        font-size: 14px;
    }
</style>

<!-- HEADER -->
<table>
    <tr>
        <td colspan="6" class="title">REKAP ABSENSI KARYAWAN</td>
    </tr>
    <tr>
        <td colspan="6" class="subtitle">
            Tanggal: <?= date('d-m-Y', strtotime($tanggal)) ?>
        </td>
    </tr>
    <tr><td colspan="6"></td></tr>
</table>

<!-- TABEL DATA -->
<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Departemen</th>
        <th>Divisi</th>
        <th>Jam Masuk</th>
        <th>Status</th>
    </tr>

<?php
$no = 1;

while($d = mysqli_fetch_assoc($data)) :

    if (!$d['status']) {
        $status = 'ALPHA';
        $jam = '-';
        $warna = 'red';
    } else {
        $status = strtoupper($d['status']);
        $jam = $d['jam_masuk'];

        // warna status
        if ($status == 'HADIR') $warna = 'green';
        elseif ($status == 'TELAT') $warna = 'orange';
        else $warna = 'red';
    }
?>

<tr>
    <td class="center"><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['nama_departemen'] ?></td>
    <td><?= $d['nama_divisi'] ?></td>
    <td class="center"><?= $jam ?></td>
    <td class="center bold" style="color: <?= $warna ?>;">
        <?= $status ?>
    </td>
</tr>

<?php endwhile; ?>

<!-- TOTAL -->
<tr>
    <td colspan="6" class="bold">
        Total Karyawan: <?= $total_data ?>
    </td>
</tr>

</table>
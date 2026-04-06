<?php
include 'koneksi.php';

$departemen_id = $_GET['departemen_id'];

$query = mysqli_query($conn, "SELECT * FROM divisi WHERE departemen_id='$departemen_id'");

echo "<option value=''>-- Pilih Divisi --</option>";

while ($d = mysqli_fetch_assoc($query)) {
    echo "<option value='$d[id]'>$d[nama_divisi]</option>";
}
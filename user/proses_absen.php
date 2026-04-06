<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['id'];
$token_input = $_POST['token'];

date_default_timezone_set('Asia/Jakarta');
$today = date('Y-m-d');
$jam = date('H:i:s');

// 🔹 ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM users WHERE id='$user_id'
"));

// 🔹 CEK SUDAH ABSEN?
$cek = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE user_id='$user_id' AND tanggal='$today'
");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Kamu sudah absen hari ini!'); window.location='index.php?menu=dashboard_user';</script>";
    exit;
}

// 🔹 AMBIL TOKEN AKTIF
$token = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM token 
    WHERE kode='$token_input' AND status='aktif'
"));

// ❌ TOKEN SALAH
if (!$token) {
    echo "<script>alert('Token tidak valid!'); window.location='index.php?menu=dashboard_user';</script>";
    exit;
}

$expired = $token['expired']; // contoh 08:15:00

// 15 menit sebelum expired
$jam_masuk = date('H:i:s', strtotime($expired . ' -15 minutes'));


// 🔥 ANTI TITIP ABSEN
$ip = $_SERVER['REMOTE_ADDR'];
$device = $_SERVER['HTTP_USER_AGENT'];

$cek_ip = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE tanggal='$today' AND ip='$ip'
");

//if (mysqli_num_rows($cek_ip) > 5) {
 //   echo "<script>alert('Terlalu banyak absen dari device ini!'); window.location='index.php?menu=absen';</script>";
 //   exit;
//}

// 🔥 CEK STATUS (BERDASARKAN EXPIRED)
if ($jam <= $jam_masuk) {
    $status = 'hadir';
} elseif ($jam <= $expired) {
    $status = 'telat';
} else {
    $status = 'alpa';
    echo "<script>alert('Token sudah expired!'); window.location='index.php?menu=dashboard_user';</script>";
}

// 🔥 SIMPAN ABSEN
mysqli_query($conn, "
    INSERT INTO absensi (user_id, tanggal, jam_masuk, status, ip, device)
    VALUES ('$user_id','$today','$jam','$status','$ip','$device')
");

// 🔥 REDIRECT
header("Location: index.php?menu=absen");
exit;
<?php
session_start(); // WAJIB

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE email='$email' AND role='karyawan'
");
$user = mysqli_fetch_assoc($query);

if ($user) {

    if ($password == $user['password']) {

        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = 'karyawan';

        header("Location: index.php?menu=dashboard_user"); // arahkan ke index admin
        exit;

    } else {
        echo "Password salah!";
    }

} else {
    echo "Admin tidak ditemukan!";
}
?>
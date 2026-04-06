<?php
session_start(); // WAJIB

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin'");
$user = mysqli_fetch_assoc($query);

if ($user) {

    if ($password == $user['password']) {

        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = 'admin';

        header("Location: index.php"); // arahkan ke index admin
        exit;

    } else {
        echo "Password salah!";
    }

} else {
    echo "Admin tidak ditemukan!";
}
?>
<?php
include 'koneksi.php';

// TAMBAH
if (isset($_POST['tambah'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $departemen_id = $_POST['departemen_id'];
    $divisi_id = $_POST['divisi_id'];

    mysqli_query($conn, "
        INSERT INTO users (nama,email,password,role,status,departemen_id,divisi_id)
        VALUES ('$nama','$email','$password','$role','aktif','$departemen_id','$divisi_id')
    ");

    header("Location: index.php?menu=user");
}

// EDIT
if (isset($_POST['update'])) {
    $id = $_POST['id']; 
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $departemen_id = $_POST['departemen_id'];
    $divisi_id = $_POST['divisi_id'];

    mysqli_query($conn, "
        UPDATE users SET
            nama='$nama',
            email='$email',
            departemen_id='$departemen_id',
            divisi_id='$divisi_id'
        WHERE id='$id'
    ");

    header("Location: index.php?menu=user");
}

// NONAKTIF
if (isset($_GET['nonaktif'])) {

    $id = $_GET['nonaktif'];

    mysqli_query($conn, "
        UPDATE users SET status='nonaktif' WHERE id='$id'
    ");

    header("Location: index.php?menu=user");
}

// AKTIFKAN
if (isset($_GET['aktif'])) {

    $id = $_GET['aktif'];

    mysqli_query($conn, "
        UPDATE users SET status='aktif' WHERE id='$id'
    ");

    header("Location: index.php?menu=user");
}
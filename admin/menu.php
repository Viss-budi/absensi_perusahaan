<?php
$menu = $_GET['menu'] ?? '';

if ($menu == "generate_token") {
    include "generate_token.php";
} elseif ($menu == "user") {
    include "user.php";
} elseif ($menu == "tambah_user") {
    include "tambah_user.php";
} elseif ($menu == "edit_user") {
    include "edit_user.php";
} elseif ($menu == "rekap_absen") {
    include "rekap_absen.php";
}

else {
    include "home.php";
}
?>
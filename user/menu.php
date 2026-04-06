<?php
$menu = $_GET['menu'] ?? 'home';

switch ($menu) {
    case 'home':
        include 'home.php';
        break;

    case 'absen':
        include 'absen.php';
        break;

    case 'riwayat':
        include 'riwayat.php';
        break;

    default:
        include 'home.php';
        break;
}
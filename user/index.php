<?php
session_start();

if (isset($_SESSION['id'])) {
    header("Location: dashboard_user.php");
} else {
    header("Location: login.php");
}
exit;

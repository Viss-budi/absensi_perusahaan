<?php
session_start();

if (isset($_SESSION['id']) && $_SESSION['role'] == 'admin') {
    
    include "dashboard_admin.php";

} else {
    
    include "login.php";

}
?>
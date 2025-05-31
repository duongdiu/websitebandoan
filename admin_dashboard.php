<?php include 'admin_check.php'; ?>
<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
?>
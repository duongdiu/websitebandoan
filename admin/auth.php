<?php
session_start();

// Nếu chưa đăng nhập admin thì đá về trang login
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'], ['admin', 'staff'])) {
    header("Location: login.php");
    exit();
}
?>

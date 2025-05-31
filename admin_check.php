<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php"); // Chuyển về trang khách nếu không phải admin
    exit();
}
?>
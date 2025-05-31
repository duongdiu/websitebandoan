<?php
session_start();

// Hủy tất cả session
session_unset();
session_destroy();

// Chuyển hướng về trang đăng nhập admin
header("Location: login.php");
exit();
?>

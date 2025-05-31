<?php
session_start();
session_destroy(); // Xóa session
header("Location: index.php"); // Quay lại trang chủ
exit();
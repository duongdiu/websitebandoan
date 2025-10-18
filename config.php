<?php

$servername = "localhost"; // Hoặc IP của máy chủ database
$username = "root"; // Tên tài khoản MySQL (mặc định của XAMPP là "root")
$password = ""; // Mật khẩu (mặc định của XAMPP là rỗng)
$database = "food_ordering"; // Tên database của bạn

// Kết nối database
$conn = mysqli_connect($servername, $username, $password, $database);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8"); // Đảm bảo sử dụng UTF-8
error_log("Kết nối CSDL thành công"); // Ghi log  

mysqli_set_charset($conn, "utf8mb4");

?>

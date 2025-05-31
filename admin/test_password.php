<?php
include '../config.php';

$email = "admin@gmail.com"; // Email admin
$new_password = password_hash("123456", PASSWORD_BCRYPT); // Thay "123456" bằng mật khẩu mới

$query = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$query->bind_param("ss", $new_password, $email);
$query->execute();

if ($query->affected_rows > 0) {
    echo "✅ Mật khẩu admin đã được cập nhật!";
} else {
    echo "❌ Không cập nhật được mật khẩu!";
}
?>
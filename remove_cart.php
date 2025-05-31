<?php
session_start();
require 'config.php'; // Kết nối CSDL

if (!isset($_SESSION['user_id'])) {
    echo "Bạn cần đăng nhập để thực hiện thao tác này!";
    exit();
}

if (isset($_GET['id'])) {
    $food_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Xóa món ăn khỏi giỏ hàng
    $query = "DELETE FROM cart WHERE user_id = ? AND food_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $food_id);

    if ($stmt->execute()) {
        echo "<script>alert('Đã xóa món ăn khỏi giỏ hàng!'); window.location='view_cart.php';</script>";
    } else {
        echo "Lỗi khi xóa món ăn: " . $stmt->error;
    }
} else {
    echo "Dữ liệu không hợp lệ!";
}
?>

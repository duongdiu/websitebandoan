<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra nếu khách hàng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    die("Lỗi: Bạn cần đăng nhập.");
}

$user_id = intval($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_review'])) {
    if (!isset($_POST['order_id'])) {
        die("Lỗi: Thiếu thông tin đơn hàng.");
    }

    $order_id = intval($_POST['order_id']);

    // Kiểm tra xem đánh giá có tồn tại không
    $sql_check = "SELECT * FROM reviews WHERE order_id = '$order_id' AND user_id = '$user_id'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        // Xóa đánh giá
        $sql_delete = "DELETE FROM reviews WHERE order_id = '$order_id' AND user_id = '$user_id'";
        if (mysqli_query($conn, $sql_delete)) {
            $_SESSION['message'] = "Đánh giá đã được xóa!";
        } else {
            $_SESSION['message'] = "Lỗi khi xóa đánh giá.";
        }
    } else {
        $_SESSION['message'] = "Không tìm thấy đánh giá để xóa.";
    }

    // Chuyển hướng lại trang chi tiết đơn hàng
    header("Location: order_detail.php?order_id=$order_id");
    exit();
}
?>

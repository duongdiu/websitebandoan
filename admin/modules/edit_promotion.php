<?php
session_start();
include '../../config.php';

// Kiểm tra nếu dữ liệu gửi lên đúng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $code = $_POST['code'];
    $description = $_POST['description'] ?? '';
    $discount = $_POST['discount'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE promotions SET title=?, code=?, description=?,discount_percent=?, start_date=?, end_date=?, status=? WHERE id=?");
    $stmt->bind_param("ssisssi", $title, $code, $description, $discount, $start_date, $end_date, $status, $id);
    
    if ($stmt->execute()) {
        echo "Cập nhật thành công!";
    } else {
        echo "Lỗi cập nhật!";
    }
} else {
    echo "Dữ liệu không hợp lệ!";
}
?>

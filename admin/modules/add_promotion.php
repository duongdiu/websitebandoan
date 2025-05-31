<?php
session_start();
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $code = $_POST['code'] ?? '';
    $description = $_POST['description'] ?? '';
    $discount = $_POST['discount'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    
    if ($title && $code && $discount && $start_date && $end_date) {
        $stmt = $conn->prepare("INSERT INTO promotions (title, code, description, discount_percent, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("ssiss", $title, $code, $description, $discount, $start_date, $end_date);
        
        if ($stmt->execute()) {
            echo "Thêm khuyến mãi thành công!";
        } else {
            echo "Lỗi khi thêm khuyến mãi!";
        }
    } else {
        echo "Vui lòng điền đầy đủ thông tin!";
    }
} else {
    echo "Phương thức không hợp lệ!";
}
?>

<?php
session_start();
include '../../config.php';

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    echo "error"; // Trả về lỗi nếu ID không hợp lệ
    exit();
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM promotions WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "success"; // Trả về "success" cho AJAX
} else {
    echo "error"; // Trả về lỗi nếu xóa thất bại
}
?>

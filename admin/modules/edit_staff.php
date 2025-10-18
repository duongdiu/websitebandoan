<?php
session_start();
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = intval($_POST['staff_id']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $hire_date = trim($_POST['hire_date']);
    $status = trim($_POST['status']);

    if (empty($staff_id) || empty($full_name)) {
        echo "Vui lòng nhập đầy đủ thông tin!";
        exit;
    }

    // Lấy user_id từ staff
    $result = $conn->prepare("SELECT user_id FROM staff WHERE staff_id = ?");
    $result->bind_param("i", $staff_id);
    $result->execute();
    $result->bind_result($user_id);
    $result->fetch();
    $result->close();

    if (!$user_id) {
        echo "Không tìm thấy nhân viên này!";
        exit;
    }

    // 1. Update bảng staff
    $stmt = $conn->prepare("
        UPDATE staff
        SET full_name = ?, phone = ?, address = ?, hire_date = ?, status = ?
        WHERE staff_id = ?
    ");
    $stmt->bind_param("sssssi", $full_name, $phone, $address, $hire_date, $status, $staff_id);

    // 2. Update trạng thái bên bảng users
    $stmtUser = $conn->prepare("UPDATE users SET status = ? WHERE user_id = ?");
    $stmtUser->bind_param("si", $status, $user_id);

    if ($stmt->execute() && $stmtUser->execute()) {
        echo "Cập nhật thông tin nhân viên thành công!";
    } else {
        echo "Lỗi khi cập nhật: " . $conn->error;
    }
}
?>

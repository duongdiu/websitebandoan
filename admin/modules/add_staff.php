<?php
session_start();
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $hire_date = trim($_POST['hire_date']);
    $status = trim($_POST['status']);

    // Validate
    if (empty($full_name) || empty($email) || empty($password)) {
        echo "Vui lòng nhập đầy đủ thông tin bắt buộc!";
        exit;
    }

    // 1. Kiểm tra email có tồn tại chưa
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo "Email này đã tồn tại trong hệ thống!";
        exit;
    }

    // 2. Thêm tài khoản vào bảng users
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = "staff"; // Nhân viên
    $insertUser = $conn->prepare("
        INSERT INTO users (email, password, role, status)
        VALUES (?, ?, ?, 'active')
    ");
    $insertUser->bind_param("sss", $email, $hashedPassword, $role);
    
    if (!$insertUser->execute()) {
        echo "Lỗi khi thêm tài khoản: " . $conn->error;
        exit;
    }

    // Lấy user_id vừa thêm
    $user_id = $insertUser->insert_id;

    // 3. Thêm vào bảng staff
    $insertStaff = $conn->prepare("
        INSERT INTO staff (user_id, full_name, phone, address, hire_date, status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insertStaff->bind_param("isssss", $user_id, $full_name, $phone, $address, $hire_date, $status);

    if ($insertStaff->execute()) {
        echo "Thêm nhân viên thành công!";
    } else {
        echo "Lỗi khi thêm nhân viên: " . $conn->error;
    }
}
?>

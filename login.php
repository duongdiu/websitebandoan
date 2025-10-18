<?php
session_start();
include 'config.php'; // Kết nối database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        if (empty($email) || empty($password)) {
            throw new Exception("Vui lòng nhập đầy đủ thông tin.");
        }

        // 🔒 Chỉ cho phép role = customer đăng nhập
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'customer'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            // Lưu session cho user (khách hàng)
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['role']      = 'customer';
            $_SESSION['name']      = $user['name'];
            $_SESSION['membership']= $user['membership'];
            $_SESSION['success_message'] = "Đăng nhập thành công!";

            header("Location: index.php");
            exit();
        } else {
            throw new Exception("Email hoặc mật khẩu không đúng!");
        }
    } catch (Exception $e) {
        $_SESSION['login_error'] = $e->getMessage();
        $_SESSION['show_login_popup'] = true;
        header("Location: index.php");
        exit();
    }
}

<?php
session_start();
include 'config.php'; // Kết nối DB

// Kiểm tra nếu yêu cầu là POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id']; // Lấy ID người dùng từ session
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Kiểm tra các trường bắt buộc
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin!']);
        exit;
    }

    // Kiểm tra mật khẩu mới có khớp không
    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu mới không khớp!']);
        exit;
    }

    // Kiểm tra mật khẩu cũ
    $query = "SELECT password FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($db_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($old_password, $db_password)) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu cũ không đúng!']);
        exit;
    }

    // Cập nhật mật khẩu mới
    $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT); // Sử dụng PASSWORD_DEFAULT để tương thích trong tương lai
    $update_query = "UPDATE users SET password = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_password_hashed, $user_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Đổi mật khẩu thành công!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại!']);
    }

    $stmt->close();
    $conn->close();
}
?>

<?php
session_start();
include 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;

// Nhận danh sách ID từ client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
    $ids = $_POST['ids'];

    // Đảm bảo $ids là mảng số nguyên
    $ids = array_map('intval', $ids);

    if (!empty($ids)) {
        $ids_str = implode(',', $ids);
        $sql = "UPDATE notifications 
                SET is_read = 1 
                WHERE id IN ($ids_str) AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }

    echo json_encode(["status" => "ok"]);
    exit;
}
echo json_encode(["status" => "error"]);

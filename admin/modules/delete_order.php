<?php
include '../../config.php'; // Kết nối CSDL

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']); // Chuyển về số nguyên để tránh lỗi SQL Injection

    // Kiểm tra xem đơn hàng có tồn tại không
    $check_query = "SELECT * FROM orders WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Xóa đơn hàng
        $delete_query = "DELETE FROM orders WHERE order_id = ?";
        $stmt_delete = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt_delete, "i", $order_id);
        $success = mysqli_stmt_execute($stmt_delete);

        if ($success) {
            echo json_encode(["status" => "success", "message" => "Đơn hàng đã được xóa"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Lỗi SQL: " . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Đơn hàng không tồn tại"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ"]);
}

?>

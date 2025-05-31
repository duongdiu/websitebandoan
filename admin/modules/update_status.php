<?php
include '../../config.php'; // Kết nối database

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Cập nhật trạng thái đơn hàng sang "Đang giao"
    $updateQuery = "UPDATE orders SET order_status = 'shipped' WHERE order_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    // Kiểm tra xem đơn hàng đã có trong delivery_order chưa
    $checkQuery = "SELECT * FROM delivery_order WHERE order_id = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $order_id);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows == 0) {
        // Lấy thông tin đơn hàng để thêm vào bảng delivery_order
        $selectQuery = "SELECT * FROM orders WHERE order_id = ?";
        $stmtSelect = $conn->prepare($selectQuery);
        $stmtSelect->bind_param("i", $order_id);
        $stmtSelect->execute();
        $order = $stmtSelect->get_result()->fetch_assoc();

        // Chèn vào bảng delivery_order
        $insertQuery = "INSERT INTO delivery_order (order_id, user_id, fullname, phone, address, total_price, status) VALUES (?, ?, ?, ?, ?, ?, 'delivering')";
        $stmtInsert = $conn->prepare($insertQuery);
        $stmtInsert->bind_param("iisssd", $order['order_id'], $order['user_id'], $order['fullname'], $order['phone'], $order['address'], $order['total_price']);
        $stmtInsert->execute();
    }

    echo json_encode(["success" => true]);
}
?>

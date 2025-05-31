<?php
session_start();
include '../../config.php'; // Kết nối CSDL

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Cập nhật trạng thái đơn hàng trong bảng delivery_order
    $update_delivery = "UPDATE delivery_order SET status = 'delivered' WHERE order_id = ?";
    $stmt1 = $conn->prepare($update_delivery);
    $stmt1->bind_param("i", $order_id);
    $stmt1->execute();

    // Cập nhật trạng thái đơn hàng trong bảng orders
    $update_order = "UPDATE orders SET order_status = 'completed' WHERE order_id = ?";
    $stmt2 = $conn->prepare($update_order);
    $stmt2->bind_param("i", $order_id);
    $stmt2->execute();

    // Đóng kết nối
    $stmt1->close();
    $stmt2->close();
    $conn->close();

    // Chuyển hướng về trang danh sách giao hàng
    header("Location: delivery_order.php");
    exit();
}
?>

<?php
session_start();
include '../../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $shipper_id = $_POST['shipper_id'];

    if (!empty($order_id) && !empty($shipper_id)) {
        $update_query = "UPDATE delivery_order SET shipper_id = '$shipper_id' WHERE order_id = '$order_id'";
        if ($conn->query($update_query)) {
            echo "<script>alert('Gán shipper thành công!'); window.location.href='delivery_order.php';</script>";
        } else {
            echo "<script>alert('Lỗi khi gán shipper!'); window.location.href='delivery_order.php';</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn shipper!'); window.location.href='delivery_order.php';</script>";
    }
}
?>

<?php
session_start();
include 'config.php';

$order_id = $_GET['order_id'] ?? 0;
$status   = $_GET['status'] ?? -1; // ZaloPay trả status=1 khi thành công

if (!$order_id) {
    die("Không tìm thấy order_id!");
}

if ($status == 1) {
    // ✅ Thanh toán thành công -> cập nhật luôn DB
    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "UPDATE orders SET order_status='paid' WHERE order_id='$order_id'");

        // Trừ kho
        $res = mysqli_query($conn, "SELECT food_id, quantity FROM order_items WHERE order_id='$order_id'");
        while ($item = mysqli_fetch_assoc($res)) {
            $food_id = (int)$item['food_id'];
            $qty     = (int)$item['quantity'];
            mysqli_query($conn, "UPDATE foods SET so_luong = GREATEST(so_luong - $qty, 0) WHERE food_id=$food_id");
        }

        mysqli_commit($conn);

        // Chuyển tới trang thành công
        header("Location: order_success.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Lỗi: " . $e->getMessage();
    }
} else {
    // ❌ Thanh toán thất bại
    mysqli_query($conn, "UPDATE orders SET order_status='failed' WHERE order_id='$order_id'");
    echo "<h2>Thanh toán thất bại!</h2>";
}
?>

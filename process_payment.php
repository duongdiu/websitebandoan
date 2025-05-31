<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = $_POST['total_price'];
$payment_method = $_POST['payment_method'];

if ($payment_method == 'COD') {
    // Lưu đơn hàng vào database với trạng thái "pending"
    $query = "INSERT INTO orders (user_id, total_price, payment_method, status) 
              VALUES ('$user_id', '$total_price', 'COD', 'pending')";
    mysqli_query($conn, $query);

    header("Location: order_success.php"); // Điều hướng đến trang xác nhận
    exit();
} elseif ($payment_method == 'VNPAY') {
    // Chuyển hướng sang trang VNPAY
    header("Location: vnpay_payment.php?total_price=$total_price");
    exit();
} else {
    echo "Phương thức thanh toán không hợp lệ!";
}
?>

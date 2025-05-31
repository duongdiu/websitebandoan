<?php
session_start();

// Kiểm tra nếu chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Lấy thông tin đơn hàng gần nhất
include 'config.php';
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Lỗi: Không tìm thấy đơn hàng.");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f8f9fa;
            padding: 50px;
        }
        .success-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: auto;
        }
        .success-container h2 {
            color: #28a745;
        }
        .success-container p {
            font-size: 18px;
        }
        .success-container a {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .home-btn { background: #007bff; }
        .order-btn { background: #28a745; }
    </style>
</head>
<body>
    <div class="success-container">
        <h2>🎉 Đặt hàng thành công!</h2>
        <p>Cảm ơn bạn đã đặt hàng. Đơn hàng của bạn đang được xử lý.</p>
        <p><strong>Mã đơn hàng:</strong> #<?php echo $order['order_id']; ?></p>
        <a href="index.php" class="home-btn">🏠 Về trang chủ</a>
        <a href="order_detail.php?order_id=<?php echo $order['order_id']; ?>" class="order-btn">📦 Xem đơn hàng</a>
    </div>
</body>
</html>
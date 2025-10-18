<?php
session_start();
include 'config.php';           // Kết nối DB $conn
require_once 'vnpay_config.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Gom các tham số bắt đầu bằng "vnp_"
$vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
$inputData = [];
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) === 'vnp_') {
        $inputData[$key] = $value;
    }
}
unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

// 1) Sắp xếp tham số theo key
ksort($inputData);

// 2) Ghép chuỗi để tạo hashData (theo chuẩn VNPay mới)
$hashDataArr = [];
foreach ($inputData as $key => $value) {
    $hashDataArr[] = urlencode($key) . "=" . urlencode($value);
}
$hashData = implode('&', $hashDataArr);

// 3) Tính checksum nội bộ để đối chiếu
$secureHashLocal = hash_hmac('sha512', $hashData, $vnp_HashSecret);

// Lấy mã đơn hàng
$order_id = $_GET['vnp_TxnRef'] ?? ($_SESSION['order_data']['order_id'] ?? null);
if (!$order_id) {
    die("Không tìm thấy order_id!");
}

// Lưu log theo dõi
file_put_contents(__DIR__.'/vnpay_log.txt',
    date('Y-m-d H:i:s') . " RETURN" . PHP_EOL .
    "HASHDATA: " . $hashData . PHP_EOL .
    "SECURE_LOCAL: " . $secureHashLocal . PHP_EOL .
    "SECURE_VNP:   " . $vnp_SecureHash . PHP_EOL . PHP_EOL,
    FILE_APPEND
);

// ✅ Kiểm tra checksum
if (!hash_equals($secureHashLocal, $vnp_SecureHash)) {
    mysqli_query($conn, "UPDATE orders SET order_status='failed' WHERE order_id='".intval($order_id)."'");
    echo "<h2>Giao dịch không hợp lệ!</h2><p>Chữ ký xác thực sai.</p>";
    exit;
}

// Lấy thông tin phản hồi từ VNPay
$vnp_ResponseCode      = $_GET['vnp_ResponseCode'] ?? '';
$vnp_TransactionStatus = $_GET['vnp_TransactionStatus'] ?? '';
$vnp_Amount            = (int)($_GET['vnp_Amount'] ?? 0);
$total_price           = $vnp_Amount / 100;

// ✅ Trường hợp thanh toán thành công
if ($vnp_ResponseCode === '00' && $vnp_TransactionStatus === '00') {
    mysqli_begin_transaction($conn);
    try {
        // Cập nhật trạng thái đơn hàng thành "paid"
        $updateOrder = mysqli_query($conn, "UPDATE orders SET order_status='paid' WHERE order_id='".intval($order_id)."'");
        if (!$updateOrder) {
            throw new Exception("Không thể cập nhật trạng thái đơn hàng.");
        }

        // Giảm số lượng tồn kho
        $resItems = mysqli_query($conn, "SELECT food_id, quantity FROM order_items WHERE order_id='".intval($order_id)."'");
        while ($item = mysqli_fetch_assoc($resItems)) {
            $food_id = (int)$item['food_id'];
            $qty     = (int)$item['quantity'];
            $updateStock = mysqli_query($conn, 
                "UPDATE foods SET so_luong = GREATEST(so_luong - $qty, 0) WHERE food_id=$food_id"
            );
            if (!$updateStock) {
                throw new Exception("Không thể cập nhật tồn kho cho món #$food_id");
            }
        }

        mysqli_commit($conn);
        unset($_SESSION['order_data']);

        // ✅ Điều hướng về trang thành công
        header("Location: order_success.php?order_id=".$order_id);
        exit;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        // Cập nhật lại đơn hàng là thất bại nếu có lỗi
        mysqli_query($conn, "UPDATE orders SET order_status='failed' WHERE order_id='".intval($order_id)."'");
        die("<h2>Lỗi hệ thống!</h2><p>".$e->getMessage()."</p>");
    }
} else {
    // ❌ Giao dịch thất bại hoặc bị hủy
    $error_code = $vnp_ResponseCode ?: $vnp_TransactionStatus;
    mysqli_query($conn, "UPDATE orders SET order_status='failed' WHERE order_id='".intval($order_id)."'");

    echo "<h2>Thanh toán không thành công!</h2>";
    echo "<p>Mã lỗi: " . htmlspecialchars($error_code) . "</p>";
    echo "<p>Số tiền: " . number_format($total_price, 0, ',', '.') . " đ</p>";
}
?>

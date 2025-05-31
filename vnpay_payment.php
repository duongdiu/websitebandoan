<?php 
session_start(); 

// Kiểm tra nếu chưa đăng nhập
if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit(); 
} 

// Cấu hình VNPAY 
$vnp_TmnCode = "3PZ074QC"; // Mã website tại VNPAY 
$vnp_HashSecret = "G6JJDPGM2ARPXIKUEOBMW0RXJIPIXK84"; // Chuỗi bí mật 
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html"; // URL thanh toán của VNPAY 
$vnp_Returnurl = "https://dgdiu.food/food_order/vnpay_return.php"; // URL trả về sau khi thanh toán 

// Lấy dữ liệu từ URL 
if (!isset($_GET['final_total']) || !isset($_GET['order_id'])) { 
    die("Lỗi: Thiếu tham số final_total hoặc order_id."); 
} 

$final_total = filter_var($_GET['final_total'], FILTER_VALIDATE_FLOAT); 
$order_id = intval($_GET['order_id']); 

if ($final_total === false || $final_total <= 0 || $order_id <= 0) { 
    die("Lỗi: Dữ liệu không hợp lệ."); 
} 

date_default_timezone_set('Asia/Ho_Chi_Minh'); 

// Cấu hình các tham số giao dịch 
$vnp_TxnRef = time() . rand(1000, 9999); // Mã đơn hàng, có thể tạo ngẫu nhiên 
$vnp_Amount = intval($final_total * 100); // Số tiền (chuyển thành đơn vị VND, 100 = 1 VND) 
$vnp_OrderInfo = "Thanh toán đơn hàng #" . $order_id; // Mô tả đơn hàng 
$vnp_OrderType = "foodorder"; // Loại đơn hàng 
$vnp_Locale = "vn"; // Ngôn ngữ 
$vnp_IpAddr = $_SERVER['REMOTE_ADDR']; // Địa chỉ IP khách hàng 
$vnp_CreateDate = date('YmdHis'); // Thời gian tạo đơn hàng 
$vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes')); // Thời gian hết hạn trong 15 phút 

// Tạo mảng dữ liệu cần gửi sang VNPAY 
$inputData = array( 
    "vnp_Version" => "2.1.0", // Phiên bản VNPAY 
    "vnp_TmnCode" => $vnp_TmnCode, // Mã website 
    "vnp_Amount" => $vnp_Amount, // Số tiền thanh toán 
    "vnp_Command" => "pay", // Lệnh thanh toán 
    "vnp_CreateDate" => $vnp_CreateDate, // Thời gian tạo đơn hàng 
    "vnp_CurrCode" => "VND", // Mã tiền tệ 
    "vnp_IpAddr" => $vnp_IpAddr, // Địa chỉ IP khách hàng 
    "vnp_Locale" => $vnp_Locale, // Ngôn ngữ 
    "vnp_OrderInfo" => $vnp_OrderInfo, // Thông tin đơn hàng 
    "vnp_OrderType" => $vnp_OrderType, // Loại đơn hàng 
    "vnp_ReturnUrl" => $vnp_Returnurl, // URL trả về sau khi thanh toán 
    "vnp_TxnRef" => $vnp_TxnRef, // Mã giao dịch
    "vnp_ExpireDate" => $vnp_ExpireDate // Thời gian hết hạn
); 

// Sắp xếp các tham số theo thứ tự bảng chữ cái 
ksort($inputData); 

// Tạo chuỗi dữ liệu để mã hóa 
$hashData = ""; 
$i = 0;
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

// Tạo chữ ký SHA512 với chuỗi bí mật `vnp_HashSecret`
$vnp_SecureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret); 

// Tạo URL đầy đủ và thêm chữ ký vào 
$vnpayUrl = $vnp_Url . "?" . $hashData . "&vnp_SecureHash=" . $vnp_SecureHash;

// Chuyển hướng đến VNPAY 
header("Location: $vnpayUrl"); 
exit(); 
?>
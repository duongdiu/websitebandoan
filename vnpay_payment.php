<?php
session_start();
require_once 'vnpay_config.php';

$final_total = (float)($_GET['final_total'] ?? 0);
$order_id    = (int)($_GET['order_id'] ?? 0);
if ($final_total <= 0 || $order_id <= 0) {
    die("Thiếu dữ liệu thanh toán");
}

$_SESSION['order_data'] = [
    'order_id'    => $order_id,
    'final_total' => $final_total,
    'user_id'     => $_SESSION['user_id'] ?? null
];

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Tham số giao dịch
$vnp_TxnRef     = (string)$order_id;  // map order_id
$vnp_Amount     = (int)round($final_total * 100); // VNPay yêu cầu *100
$vnp_OrderInfo  = "Thanh toan don hang #$order_id";
$vnp_OrderType  = "billpayment";
$vnp_Locale     = "vn";
$vnp_IpAddr     = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$vnp_CreateDate = date('YmdHis');
$vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes'));
$vnp_BankCode = "";// test trên sandbox

$inputData = [
    "vnp_Version"    => "2.1.0",
    "vnp_TmnCode"    => $vnp_TmnCode,
    "vnp_Amount"     => $vnp_Amount,
    "vnp_Command"    => "pay",
    "vnp_CreateDate" => $vnp_CreateDate,
    "vnp_CurrCode"   => "VND",
    "vnp_IpAddr"     => $vnp_IpAddr,
    "vnp_Locale"     => $vnp_Locale,
    "vnp_OrderInfo"  => $vnp_OrderInfo,
    "vnp_OrderType"  => $vnp_OrderType,
    "vnp_ReturnUrl"  => $vnp_Returnurl,
    "vnp_TxnRef"     => $vnp_TxnRef,
    "vnp_ExpireDate" => $vnp_ExpireDate
];

// ✅ Chỉ thêm nếu có chọn phương thức cụ thể
if (!empty($vnp_BankCode)) {
    $inputData["vnp_BankCode"] = $vnp_BankCode;
}


// 1) Sắp xếp
ksort($inputData);

// 2) Ghép chuỗi có urlencode (chuẩn mới VNPay)
$hashDataArr = [];
foreach ($inputData as $key => $value) {
    $hashDataArr[] = urlencode($key) . "=" . urlencode($value);
}
$hashData = implode('&', $hashDataArr);

// 3) Tạo chữ ký
$vnp_SecureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

// 4) Tạo URL redirect
$query = http_build_query($inputData);
$vnpayUrl = $vnp_Url . "?" . $query . "&vnp_SecureHash=" . $vnp_SecureHash;

// Log debug
file_put_contents(__DIR__.'/vnpay_log.txt',
    date('Y-m-d H:i:s')." PAYMENT REQ".PHP_EOL.
    "HASHDATA: ".$hashData.PHP_EOL.
    "SECURE:   ".$vnp_SecureHash.PHP_EOL.PHP_EOL,
    FILE_APPEND
);

header("Location: ".$vnpayUrl);
exit;
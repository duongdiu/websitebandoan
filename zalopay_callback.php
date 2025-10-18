<?php
include 'config.php';

// Config ZaloPay (giống trong zalopay_payment.php)
$appid = 553;
$key1  = "9phuAOYhan4urywHTh0ndEXiV3pKHr5Q";
$key2  = "Iyz2habzyr7AG8SgvoBCbKwKi3UzlLi3";

// Nhận dữ liệu callback từ ZaloPay
$json = file_get_contents('php://input');
file_put_contents("zalopay_log.txt", date("Y-m-d H:i:s") . " RAW: " . $json . "\n", FILE_APPEND);

$data = json_decode($json, true);
if (!$data) {
    echo json_encode(["return_code" => -1, "return_message" => "Invalid data"]);
    exit();
}

// Verify MAC với key2
$mac = hash_hmac("sha256", $data['data'], $key2);
if ($mac != $data['mac']) {
    file_put_contents("zalopay_log.txt", date("Y-m-d H:i:s") . " INVALID MAC\n", FILE_APPEND);
    echo json_encode(["return_code" => -1, "return_message" => "Invalid MAC"]);
    exit();
}

// Parse dữ liệu đơn hàng
$order_data = json_decode($data['data'], true);
$order_id   = $order_data['app_trans_id'] ?? 0; 
$result     = $order_data['result'] ?? -1;

if (!$order_id) {
    echo json_encode(["return_code" => -1, "return_message" => "No order_id"]);
    exit();
}

try {
    mysqli_begin_transaction($conn);

    if ($result == 1) {
        // ✅ Thanh toán thành công
        mysqli_query($conn, "UPDATE orders SET order_status='paid' WHERE order_id='$order_id'");

        // Trừ kho
        $res = mysqli_query($conn, "SELECT food_id, quantity FROM order_items WHERE order_id='$order_id'");
        while ($item = mysqli_fetch_assoc($res)) {
            $food_id = (int)$item['food_id'];
            $qty     = (int)$item['quantity'];
            mysqli_query($conn, "UPDATE foods SET so_luong = GREATEST(so_luong - $qty, 0) WHERE food_id=$food_id");
        }

        file_put_contents("zalopay_log.txt", date("Y-m-d H:i:s") . " PAID order_id=$order_id\n", FILE_APPEND);
    } else {
        // ❌ Thanh toán thất bại
        mysqli_query($conn, "UPDATE orders SET order_status='failed' WHERE order_id='$order_id'");
        file_put_contents("zalopay_log.txt", date("Y-m-d H:i:s") . " FAILED order_id=$order_id\n", FILE_APPEND);
    }

    mysqli_commit($conn);
    echo json_encode(["return_code" => 1, "return_message" => "OK"]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    file_put_contents("zalopay_log.txt", date("Y-m-d H:i:s") . " ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(["return_code" => 0, "return_message" => "DB error"]);
}
?>

<?php 
date_default_timezone_set('Asia/Ho_Chi_Minh');

$appid = 553;
$key1 = "9phuAOYhan4urywHTh0ndEXiV3pKHr5Q";
$key2 = "Iyz2habzyr7AG8SgvoBCbKwKi3UzlLi3";
$endpoint = "https://sandbox.zalopay.com.vn/v001/tpe/createorder";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$final_total = isset($_GET['final_total']) ? intval($_GET['final_total']) : 0;

if ($order_id <= 0 || $final_total <= 0) {
    die("Dữ liệu đơn hàng không hợp lệ. order_id hoặc final_total ≤ 0");
}

// Tạo các tham số
$apptransid = date("ymd") . "_" . $order_id; // Gắn order_id để dễ map lại
$appuser = "user" . $order_id;
$apptime = round(microtime(true) * 1000);
$amount = $final_total;  // integer

// Truyền redirect & callback
$embeddata = json_encode([
    'redirecturl' => "https://dgdiu.food/food_order/zalopay_return.php?order_id=$order_id",
    
]);

$items = json_encode([]);

$description = "Đơn hàng #" . $order_id;

// Build datasign
$datasign = $appid . "|" . $apptransid . "|" . $appuser . "|" . $amount . "|" . $apptime . "|" . $embeddata . "|" . $items;
$mac = hash_hmac("sha256", $datasign, $key1);

$params = [
    "appid"       => $appid,
    "apptransid"  => $apptransid,
    "appuser"     => $appuser,
    "amount"      => $amount,
    "apptime"     => $apptime,
    "embeddata"   => $embeddata,
    "item"        => $items,
    "description" => $description,
    "mac"         => $mac
];

// Debug
echo "<pre>";
print_r($params);
echo "</pre>";

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($params),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/x-www-form-urlencoded"
    ],
]);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpcode <br>";
echo "Response from ZaloPay:<br>";
echo "<pre>";
var_dump($response);
echo "</pre>";

$result = json_decode($response, true);

if (isset($result['orderurl'])) {
    header("Location: " . $result['orderurl']);
    exit();
} else {
    echo "Lỗi tạo đơn hàng ZaloPay:<br>";
    echo "<pre>";
    var_dump($result);
    echo "</pre>";
}
?>

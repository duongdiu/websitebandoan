<?php
header('Content-Type: application/json; charset=utf-8');

// ====== Nhận dữ liệu từ AJAX ======
$district = trim($_POST['district'] ?? '');
$ward     = trim($_POST['ward'] ?? '');
$street   = trim($_POST['street'] ?? '');

if (!$district || !$ward || !$street) {
    echo json_encode([
        'success' => false,
        'message' => '❌ Thiếu thông tin địa chỉ, vui lòng chọn đầy đủ Quận/Huyện, Phường/Xã và Địa chỉ cụ thể.'
    ]);
    exit;
}

// ====== Địa chỉ cửa hàng (tọa độ gốc) ======
$store_address = "Cầu Giấy, Hà Nội, Việt Nam";

// ====== Hàm chuẩn hóa tên phường/xã ======
function normalizeWard($ward) {
    if (!preg_match('/(phường|xã|thị trấn)/i', $ward)) {
        return "Phường " . $ward;
    }
    return $ward;
}

// ====== Hàm gọi Nominatim lấy tọa độ (nhanh & ổn định) ======
function getCoordinates($ward, $district) {
    $query = "$ward, $district, Hà Nội, Việt Nam";
    $url = "https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=VN&q=" . urlencode($query);
    
    $opts = [
        "http" => [
            "header" => "User-Agent: FastDeliveryApp/1.0\r\nAccept-Language: vi\r\n",
            "timeout" => 5
        ]
    ];
    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);
    
    if (!$response) return null;
    $data = json_decode($response, true);
    if (empty($data[0]['lat'])) return null;

    return [
        'lat' => (float)$data[0]['lat'],
        'lon' => (float)$data[0]['lon']
    ];
}

// ====== Lấy tọa độ 2 điểm ======
$ward = normalizeWard($ward);
$storeCoords    = getCoordinates("Cầu Giấy", "Cầu Giấy");
$customerCoords = getCoordinates($ward, $district);

if (!$storeCoords || !$customerCoords) {
    echo json_encode([
        'success' => false,
        'message' => '⚠ Không thể xác định tọa độ cho địa chỉ bạn nhập. Hãy nhập rõ phường/xã và quận/huyện.'
    ]);
    exit;
}

// ====== Gọi OSRM API để tính khoảng cách thực tế ======
$osrmUrl = "https://router.project-osrm.org/route/v1/driving/"
    . "{$storeCoords['lon']},{$storeCoords['lat']};"
    . "{$customerCoords['lon']},{$customerCoords['lat']}?overview=false";

$osrmResponse = @file_get_contents($osrmUrl);
if (!$osrmResponse) {
    echo json_encode([
        'success' => false,
        'message' => '🚫 Không thể kết nối đến máy chủ định tuyến (OSRM). Vui lòng thử lại sau.'
    ]);
    exit;
}

$osrmData = json_decode($osrmResponse, true);
if (empty($osrmData['routes'][0]['distance'])) {
    echo json_encode([
        'success' => false,
        'message' => '⚠ Không tìm thấy lộ trình khả dụng giữa hai điểm.'
    ]);
    exit;
}

// ====== Tính toán khoảng cách & phí ship ======
$distanceKm = $osrmData['routes'][0]['distance'] / 1000;
$ratePerKm  = 5000; // 5.000đ/km

if ($distanceKm < 3) {
    $shippingFee = 0;
} else {
    $shippingFee = ceil($distanceKm) * $ratePerKm;
}

// ====== Trả kết quả về Frontend ======
echo json_encode([
    'success' => true,
    'distance_km' => round($distanceKm, 2),
    'fee' => $shippingFee,
    'message' => "🛵 Khoảng cách từ cửa hàng đến khách: " . round($distanceKm, 2) . " km — Phí ship: " . number_format($shippingFee, 0, ',', '.') . "₫"
]);
?>

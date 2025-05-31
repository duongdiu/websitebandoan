<?php
header('Content-Type: application/json');

$district = $_POST['district'] ?? '';
$ward = $_POST['ward'] ?? '';
$street = $_POST['street'] ?? '';

if (!$district || !$ward || !$street) {
    echo json_encode([
        'success' => false,
        'message' => 'Thiếu thông tin địa chỉ, vui lòng chọn đầy đủ Quận/Huyện, Phường/Xã và Địa chỉ.'
    ]);
    exit;
}

$districtDistances = [
    'Ba Đình' => 9.5,
    'Hoàn Kiếm' => 11.0,
    'Hai Bà Trưng' => 11.8,
    'Đống Đa' => 8.4,
    'Cầu Giấy' => 5.2,
    'Thanh Xuân' => 7.4,
    'Hoàng Mai' => 13.5,
    'Long Biên' => 14.2,
    'Tây Hồ' => 8.7,
    'Bắc Từ Liêm' => 1.0,
    'Nam Từ Liêm' => 3.5,
    'Sơn Tây' => 25.0,
    'Ba Vì' => 35.0,
    'Chương Mỹ' => 30.0,
    'Thanh Oai' => 28.0,
    'Thường Tín' => 20.0,
    'Phú Xuyên' => 30.0,
    'Ứng Hòa' => 25.0,
    'Mỹ Đức' => 35.0,
    'Đan Phượng' => 18.0,
    'Hoài Đức' => 16.0
];


if (!isset($districtDistances[$district])) {
    echo json_encode([
        'success' => false,
        'message' => 'Quận/Huyện không hợp lệ hoặc chưa hỗ trợ vận chuyển.'
    ]);
    exit;
}

$distance = $districtDistances[$district];
$freeDistance = 3;
$ratePerKm = 5000;

if ($distance <= $freeDistance) {
    $shippingFee = 0;
} else {
    $extraDistance = $distance - $freeDistance;
    $shippingFee = ceil($extraDistance) * $ratePerKm;
}

echo json_encode([
    'success' => true,
    'fee' => $shippingFee
]);

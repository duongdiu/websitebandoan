<?php 
require 'config.php';

header('Content-Type: application/json');

// Lấy voucher theo đơn hàng
$query = "
    SELECT 
        id, 
        title,
        code, 
        discount_percent, 
        min_order_amount, 
        start_date, 
        end_date
    FROM promotions
    WHERE apply_type = 'order'
      AND status = 'active'
      AND CURDATE() BETWEEN start_date AND end_date
    ORDER BY id DESC
";

$result = $conn->query($query);

if (!$result) {
    echo json_encode([
        'error' => 'Query failed: ' . $conn->error,
        'sql' => $query
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$vouchers = [];
while ($row = $result->fetch_assoc()) {
    $vouchers[] = $row;
}

echo json_encode($vouchers, JSON_UNESCAPED_UNICODE);

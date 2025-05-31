<?php
require 'config.php'; // Kết nối CSDL

$total = isset($_GET['total']) ? (int)$_GET['total'] : 0;
$current_date = date('Y-m-d'); // Lấy ngày hiện tại

$sql = "SELECT * FROM promotions 
        WHERE status = 'active' 
        AND start_date <= '$current_date' 
        AND end_date >= '$current_date'
        AND discount_percent IS NOT NULL"; 

$result = $conn->query($sql);
$vouchers = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $vouchers[] = [
            "id" => $row["id"],
            "title" => $row["title"],
            "code" => $row["code"],
            "description" => $row["description"],
            "discount_percent" => $row["discount_percent"],
            "min_order_value" => 200000 // Cố định từ mô tả (có thể sửa nếu có cột min_order)
        ];
    }
}

echo json_encode($vouchers);
?>

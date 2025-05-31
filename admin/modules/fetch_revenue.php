<?php
include '../../config.php';
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý lọc doanh thu
$filter = $_GET['filter'] ?? 'daily';
$dateFormat = "%Y-%m-%d";
if ($filter == "monthly") $dateFormat = "%Y-%m";
if ($filter == "yearly") $dateFormat = "%Y";

// Truy vấn doanh thu
$sql = "SELECT DATE_FORMAT(created_at, '$dateFormat') AS period, SUM(final_total) AS revenue 
        FROM orders WHERE order_status = 'completed' 
        GROUP BY period ORDER BY period ASC";
$result = $conn->query($sql);
$data = ["labels" => [], "values" => [], "orders" => [], "total_pages" => 1, "current_page" => 1];

while ($row = $result->fetch_assoc()) {
    $data["labels"][] = $row["period"];
    $data["values"][] = (int)$row["revenue"];
}

// Xử lý phân trang
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 5; // Số đơn hàng mỗi trang
$offset = ($page - 1) * $limit;

// Lấy danh sách đơn hàng hoàn thành với phân trang
$orderSql = "SELECT order_id, created_at, order_status, final_total 
             FROM orders 
             WHERE order_status = 'completed' 
             ORDER BY created_at DESC 
             LIMIT $limit OFFSET $offset";
$orderResult = $conn->query($orderSql);
while ($order = $orderResult->fetch_assoc()) {
    $data["orders"][] = $order;
}

// Lấy tổng số đơn hàng hoàn thành
$totalOrderSql = "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'completed'";
$totalOrderResult = $conn->query($totalOrderSql);
$totalOrders = $totalOrderResult->fetch_assoc()['total'];
$data['total_pages'] = ceil($totalOrders / $limit);
$data['current_page'] = $page;

// Xuất JSON
header("Content-Type: application/json");
echo json_encode($data);
$conn->close();
?>

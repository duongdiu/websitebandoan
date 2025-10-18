<?php
// admin/modules/fetch_revenue.php
require_once '../../config.php';
header('Content-Type: application/json; charset=utf-8');

// helper: trả lỗi JSON và dừng
function json_error($conn, $msg, $sql = null, $httpCode = 500) {
    http_response_code($httpCode);
    echo json_encode([
        'error' => $msg,
        'sql'   => $sql,
        'mysqli_error' => $conn->error ?? null
    ]);
    exit;
}

// kiểm tra kết nối
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Không thể kết nối DB']);
    exit;
}

// params
$filter = $_GET['filter'] ?? 'daily';
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit  = 5;
$offset = ($page - 1) * $limit;

// date grouping
$dateFormat = "%Y-%m-%d";
if ($filter === 'monthly') $dateFormat = "%Y-%m";
if ($filter === 'yearly')  $dateFormat = "%Y";

// 1) Chart data
$sqlChart = "
    SELECT DATE_FORMAT(created_at, '$dateFormat') AS period,
           IFNULL(SUM(final_total),0) AS revenue
    FROM orders
    WHERE order_status = 'completed'
    GROUP BY period
    ORDER BY period ASC
    LIMIT 100
";

$resultChart = $conn->query($sqlChart);
if ($resultChart === false) {
    json_error($conn, 'Lỗi truy vấn chart', $sqlChart);
}

$labels = [];
$values = [];
while ($r = $resultChart->fetch_assoc()) {
    $labels[] = $r['period'];
    $values[] = (float)$r['revenue'];
}

// 2) Dashboard stats
$today = date('Y-m-d');
$currentMonth = date('Y-m');

$sqlTodayRevenue = "
    SELECT IFNULL(SUM(final_total),0) AS revenue_today
    FROM orders
    WHERE order_status = 'completed' AND DATE(created_at) = '$today'
";
$res = $conn->query($sqlTodayRevenue);
if ($res === false) json_error($conn, 'Lỗi truy vấn doanh thu hôm nay', $sqlTodayRevenue);
$todayRevenue = (float)($res->fetch_assoc()['revenue_today'] ?? 0);

$sqlTodayOrders = "
    SELECT COUNT(*) AS orders_today
    FROM orders
    WHERE order_status = 'completed' AND DATE(created_at) = '$today'
";
$res = $conn->query($sqlTodayOrders);
if ($res === false) json_error($conn, 'Lỗi truy vấn số đơn hôm nay', $sqlTodayOrders);
$todayOrders = (int)($res->fetch_assoc()['orders_today'] ?? 0);

$sqlMonthRevenue = "
    SELECT IFNULL(SUM(final_total),0) AS revenue_month
    FROM orders
    WHERE order_status = 'completed' AND DATE_FORMAT(created_at, '%Y-%m') = '$currentMonth'
";
$res = $conn->query($sqlMonthRevenue);
if ($res === false) json_error($conn, 'Lỗi truy vấn doanh thu tháng', $sqlMonthRevenue);
$monthRevenue = (float)($res->fetch_assoc()['revenue_month'] ?? 0);

// 3) Best product & top products
function table_exists($conn, $name) {
    $r = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($name) . "'");
    return $r && $r->num_rows > 0;
}

// chọn bảng order items nếu có
$itemTable = null;
if (table_exists($conn, 'order_items')) {
    $itemTable = 'order_items';
} elseif (table_exists($conn, 'order_details')) {
    $itemTable = 'order_details';
}

$bestProduct = ['name' => 'Chưa có dữ liệu', 'total_orders' => 0];
$topProducts = [];

if ($itemTable) {
    // best product (count by quantity)
   // best product (count by quantity)
$sqlBest = "
    SELECT f.name AS product_name, SUM(oi.quantity) AS total_sold
    FROM {$itemTable} oi
    JOIN foods f ON oi.food_id = f.food_id
    JOIN orders o ON oi.order_id = o.order_id
    WHERE o.order_status = 'completed'
    GROUP BY f.food_id
    ORDER BY total_sold DESC
    LIMIT 1
";
$res = $conn->query($sqlBest);
if ($res === false) {
    $bestProduct = ['error' => 'Lỗi truy vấn sản phẩm bán chạy', 'sql' => $sqlBest];
} else if ($res->num_rows > 0) {
    $r = $res->fetch_assoc();
    $bestProduct = ['name' => $r['product_name'], 'total_orders' => (int)$r['total_sold']];
}
// 5) Thống kê phương thức thanh toán
$sqlPayment = "
    SELECT payment_method, COUNT(*) AS count
    FROM orders
    WHERE order_status = 'completed'
    GROUP BY payment_method
";
$resPay = $conn->query($sqlPayment);
$paymentMethods = [];
if ($resPay !== false) {
    while ($r = $resPay->fetch_assoc()) {
        $paymentMethods[] = [
            'method' => $r['payment_method'],
            'count'  => (int)$r['count']
        ];
    }
}
// top 5 products by revenue
$sqlTop = "
    SELECT f.name AS product_name, SUM(oi.quantity * COALESCE(oi.price,0)) AS revenue
    FROM {$itemTable} oi
    JOIN foods f ON oi.food_id = f.food_id
    JOIN orders o ON oi.order_id = o.order_id
    WHERE o.order_status = 'completed'
    GROUP BY f.food_id
    ORDER BY revenue DESC
    LIMIT 5
";
$resTop = $conn->query($sqlTop);
if ($resTop !== false) {
    while ($r = $resTop->fetch_assoc()) {
        $topProducts[] = ['name' => $r['product_name'], 'revenue' => (float)$r['revenue']];
    }
}

}

// 4) Orders list (paginated)
$orderSql = "
    SELECT order_id, created_at, order_status, final_total, payment_method
    FROM orders
    WHERE order_status = 'completed'
    ORDER BY created_at DESC
    LIMIT $limit OFFSET $offset
";
$orderResult = $conn->query($orderSql);
if ($orderResult === false) {
    json_error($conn, 'Lỗi truy vấn danh sách đơn', $orderSql);
}

$orders = [];
while ($r = $orderResult->fetch_assoc()) {
    $orders[] = [
        'order_id'       => $r['order_id'],
        'created_at'     => $r['created_at'],
        'order_status'   => $r['order_status'],
        'final_total'    => (float)$r['final_total'],
        'payment_method' => $r['payment_method']
    ];
}

// Thống kê đơn hàng theo trạng thái
$sqlStatus = "
    SELECT order_status, COUNT(*) as count
    FROM orders
    GROUP BY order_status
";
$resStatus = $conn->query($sqlStatus);
$orderStatus = [];
if ($resStatus) {
    while ($r = $resStatus->fetch_assoc()) {
        $orderStatus[] = ['status' => $r['order_status'], 'count' => (int)$r['count']];
    }
}

$output['order_status'] = $orderStatus;
// total pages
$totalOrdersSql = "SELECT COUNT(*) AS total FROM orders WHERE order_status = 'completed'";
$resTotal = $conn->query($totalOrdersSql);
if ($resTotal === false) {
    json_error($conn, 'Lỗi truy vấn đếm tổng đơn', $totalOrdersSql);
}
$totalOrders = (int)($resTotal->fetch_assoc()['total'] ?? 0);
$totalPages = max(1, ceil($totalOrders / $limit));

// 5) Trả về JSON
$output = [
    'labels' => $labels,
    'values' => $values,
    // thống kê nhanh
    'todayRevenue' => $todayRevenue,
    'todayOrders'  => $todayOrders,
    'monthRevenue' => $monthRevenue,
    'bestProduct'  => $bestProduct,
    'top_products' => $topProducts,
    'payment_methods' => $paymentMethods,
    'order_status' => $orderStatus,
    'orders' => $orders,
    'total_pages' => $totalPages,

    'current_page' => $page
    
];

echo json_encode($output, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK);

$conn->close();

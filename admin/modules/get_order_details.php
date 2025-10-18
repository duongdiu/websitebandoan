<?php
session_start();
include '../../config.php';

header('Content-Type: application/json; charset=utf-8');

// Kiểm tra nếu có order_id truyền vào  
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Lỗi: Không có mã đơn hàng hợp lệ!']);
    exit();
}

$order_id = intval($_GET['order_id']); // Ép kiểu số nguyên  

// Kiểm tra kết nối database (nếu dùng mysqli_connect thì $conn->connect_error sẽ sai)
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối database: ' . mysqli_connect_error()]);
    exit();
}

// Lấy thông tin đơn hàng từ bảng orders
$stmt = $conn->prepare("SELECT order_id, created_at, order_status, final_total, note 
                        FROM orders 
                        WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result_order = $stmt->get_result();
$order = $result_order->fetch_assoc();

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Lỗi: Không tìm thấy đơn hàng!']);
    exit();
}

// Lấy danh sách món ăn trong đơn hàng
$stmt = $conn->prepare("SELECT oi.food_id, oi.quantity, oi.price, oi.subtotal, f.name, f.image   
                        FROM order_items oi  
                        JOIN foods f ON oi.food_id = f.food_id  
                        WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result_items = $stmt->get_result();
$order_items = $result_items->fetch_all(MYSQLI_ASSOC);

// Định nghĩa hằng số cho thư mục ảnh
define('IMAGE_DIR', '../images/');

// Trả về JSON
echo json_encode([
    'success' => true,
    'order' => [
        'order_id' => $order['order_id'],
        'created_at' => $order['created_at'],
        'order_status' => $order['order_status'],
        'final_total' => (float)$order['final_total'],
        'note' => $order['note'] ?? '', // Lấy ghi chú từ orders.note
    ],
    'items' => array_map(function ($item) {
        return [
            'name' => $item['name'],
            'image' => IMAGE_DIR . $item['image'],
            'quantity' => (int)$item['quantity'],
            'price' => (float)$item['price'],
            'subtotal' => (float)$item['subtotal'],
        ];
    }, $order_items)
], JSON_UNESCAPED_UNICODE);

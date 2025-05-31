<?php
 session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Lỗi: Bạn cần đăng nhập!");
}

if (!isset($_POST['food_id']) || !isset($_POST['quantity'])) {
    die("Lỗi: Thiếu dữ liệu!");
}

$food_id = intval($_POST['food_id']);
$quantity = intval($_POST['quantity']);
$user_id = $_SESSION['user_id'];

if ($quantity <= 0) {
    die("Lỗi: Số lượng không hợp lệ!");
}

// Kiểm tra món ăn có tồn tại không
$query = "SELECT * FROM foods WHERE food_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $food_id);
$stmt->execute();
$result = $stmt->get_result();
$food = $result->fetch_assoc();

if (!$food) {
    die("Lỗi: Không tìm thấy món ăn!");
}

// Kiểm tra món ăn đã có trong giỏ hàng chưa
$check_cart = "SELECT * FROM cart WHERE user_id = ? AND food_id = ?";
$stmt = $conn->prepare($check_cart);
$stmt->bind_param("ii", $user_id, $food_id);
$stmt->execute();
$cart_result = $stmt->get_result();
$cart_item = $cart_result->fetch_assoc();

if ($cart_item) {
    $new_quantity = $cart_item['quantity'] + $quantity;
    $update_cart = "UPDATE cart SET quantity = ? WHERE user_id = ? AND food_id = ?";
    $stmt = $conn->prepare($update_cart);
    $stmt->bind_param("iii", $new_quantity, $user_id, $food_id);
    $stmt->execute();
} else {
    $insert_cart = "INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_cart);
    $stmt->bind_param("iii", $user_id, $food_id, $quantity);
    $stmt->execute();
}

echo "Đã thêm {$food['name']} vào giỏ hàng!";
// Trả về số lượng cập nhật
$cart_count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($cart_count_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_count_result = $stmt->get_result()->fetch_assoc();
$cart_count = $cart_count_result['total_items'] ?? 0;

echo json_encode(['cart_count' => $cart_count]);
?>
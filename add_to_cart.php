<?php  
session_start();
require 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Bạn cần đăng nhập!"
    ]);
    exit;
}

if (!isset($_POST['food_id']) || !isset($_POST['quantity'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Thiếu dữ liệu!"
    ]);
    exit;
}

$food_id = intval($_POST['food_id']);
$quantity = intval($_POST['quantity']);
$user_id = $_SESSION['user_id'];

if ($quantity <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Số lượng không hợp lệ!"
    ]);
    exit;
}

// 🔹 Kiểm tra món ăn có tồn tại và lấy số lượng tồn
$query = "SELECT name, so_luong FROM foods WHERE food_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $food_id);
$stmt->execute();
$result = $stmt->get_result();
$food = $result->fetch_assoc();

if (!$food) {
    echo json_encode([
        "status" => "error",
        "message" => "Không tìm thấy món ăn!"
    ]);
    exit;
}

$so_luong = (int)$food['so_luong'];

// 🔹 Kiểm tra món ăn đã có trong giỏ hàng chưa
$check_cart = "SELECT quantity FROM cart WHERE user_id = ? AND food_id = ?";
$stmt = $conn->prepare($check_cart);
$stmt->bind_param("ii", $user_id, $food_id);
$stmt->execute();
$cart_result = $stmt->get_result();
$cart_item = $cart_result->fetch_assoc();

if ($cart_item) {
    $new_quantity = $cart_item['quantity'] + $quantity;

    // ❌ Nếu vượt quá số lượng tồn kho thì báo lỗi
    if ($new_quantity > $so_luong) {
        echo json_encode([
            "status" => "error",
            "message" => "⚠ Số lượng vượt quá tồn kho! Chỉ còn {$so_luong} món."
        ]);
        exit;
    }

    // ✅ Cập nhật giỏ hàng
    $update_cart = "UPDATE cart SET quantity = ? WHERE user_id = ? AND food_id = ?";
    $stmt = $conn->prepare($update_cart);
    $stmt->bind_param("iii", $new_quantity, $user_id, $food_id);
    $stmt->execute();
} else {
    // ❌ Nếu số lượng yêu cầu vượt kho
    if ($quantity > $so_luong) {
        echo json_encode([
            "status" => "error",
            "message" => "⚠ Số lượng vượt quá tồn kho! Chỉ còn {$so_luong} món."
        ]);
        exit;
    }

    // ✅ Thêm vào giỏ
    $insert_cart = "INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_cart);
    $stmt->bind_param("iii", $user_id, $food_id, $quantity);
    $stmt->execute();
}

// 🔹 Lấy tổng số lượng trong giỏ hàng
$cart_count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($cart_count_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_count_result = $stmt->get_result()->fetch_assoc();
$cart_count = $cart_count_result['total_items'] ?? 0;

echo json_encode([
    "status" => "success",
    "message" => "Đã thêm {$food['name']} vào giỏ hàng!",
    "cart_count" => $cart_count
]);
exit;

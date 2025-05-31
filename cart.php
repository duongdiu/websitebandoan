<?php  
session_start();  
require 'config.php'; // Kết nối CSDL  

if (!$conn) {  
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());  
}  

// Kiểm tra đăng nhập  
if (!isset($_SESSION['user_id'])) {  
    echo "error: Bạn cần đăng nhập để thêm vào giỏ hàng!";  
    exit();  
}  

// Kiểm tra dữ liệu gửi lên  
if (empty($_POST['food_id']) || empty($_POST['quantity'])) {  
    echo "error: Thiếu dữ liệu!";  
    exit();  
}  

$food_id = intval($_POST['food_id']);  
$quantity = intval($_POST['quantity']);  
$user_id = $_SESSION['user_id'];  

if ($quantity <= 0) {  
    echo "error: Số lượng không hợp lệ!";  
    exit();  
}  

// Debug: Kiểm tra dữ liệu nhận được  
error_log("User ID: $user_id - Food ID: $food_id - Quantity: $quantity");  

// Kiểm tra món ăn có tồn tại không  
$query = "SELECT name FROM foods WHERE food_id = ?";  
$stmt = $conn->prepare($query);  
$stmt->bind_param("i", $food_id);  
$stmt->execute();  
$result = $stmt->get_result();  
$food = $result->fetch_assoc();  

if (!$food) {  
    echo "error: Không tìm thấy món ăn!";  
    exit();  
}  

// Kiểm tra xem món ăn đã có trong giỏ hàng chưa  
$check_cart = "SELECT quantity FROM cart WHERE user_id = ? AND food_id = ?";  
$stmt = $conn->prepare($check_cart);  
$stmt->bind_param("ii", $user_id, $food_id);  
$stmt->execute();  
$cart_result = $stmt->get_result();  
$cart_item = $cart_result->fetch_assoc();  

if ($cart_item) {  
    // Nếu đã có, cập nhật số lượng  
    $new_quantity = $cart_item['quantity'] + $quantity;  
    $update_cart = "UPDATE cart SET quantity = ? WHERE user_id = ? AND food_id = ?";  
    $stmt = $conn->prepare($update_cart);  
    $stmt->bind_param("iii", $new_quantity, $user_id, $food_id);  
    if ($stmt->execute()) {  
        echo "success";  
    } else {  
        echo "error: " . $stmt->error;  
    }  
} else {  
    // Nếu chưa có, thêm mới vào giỏ hàng  
    $insert_cart = "INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)";  
    $stmt = $conn->prepare($insert_cart);  
    $stmt->bind_param("iii", $user_id, $food_id, $quantity);  
    if ($stmt->execute()) {  
        echo "success";  
    } else {  
        echo "error: " . $stmt->error;  
    }  
}  
?>  
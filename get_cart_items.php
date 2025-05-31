<?php  
session_start();  
require 'config.php'; // Đảm bảo file này chứa thông tin kết nối CSDL  

// Kiểm tra xem người dùng đã đăng nhập chưa  
if (!isset($_SESSION['user_id'])) {  
    echo "<p>Bạn cần đăng nhập để xem giỏ hàng!</p>";  
    exit();  
}  

$user_id = $_SESSION['user_id'];  

// Truy vấn lấy danh sách sản phẩm trong giỏ hàng của người dùng  
$query = "SELECT cart.food_id, cart.quantity, foods.name, foods.price, foods.image   
          FROM cart   
          JOIN foods ON cart.food_id = foods.food_id   
          WHERE cart.user_id = ?";  
$stmt = $conn->prepare($query);  
$stmt->bind_param("i", $user_id);  
$stmt->execute();  
$result = $stmt->get_result();  

$cart_items = [];  
$total_price = 0;  

while ($row = $result->fetch_assoc()) {  
    $cart_items[] = $row;  
    $total_price += $row['price'] * $row['quantity'];  
}  

if (empty($cart_items)) {  
    echo '<div style="text-align: center; padding: 20px;">';  
    echo '<img src="images/empty-cart.webp" alt="Giỏ hàng trống" style="width: 100px; margin-bottom: 10px;">'; // Thay đổi đường dẫn và kích thước ảnh cho phù hợp  
    echo '<p>Chưa Có Sản Phẩm</p>';  
    echo '</div>';  
} else {  
    echo '<ul id="cart-list">';  
    foreach ($cart_items as $item) {  
        echo '<li class="cart-item">';  
        echo '<img class="cart-item-image" src="images/' . htmlspecialchars($item['image']) . '" alt="' . htmlspecialchars($item['name']) . '">';  
        echo '<span class="cart-item-name">' . htmlspecialchars($item['name']) . '</span> x <span class="cart-item-quantity">' . $item['quantity'] . '</span> - ';  
        echo '<span class="cart-item-price">' . number_format($item['price'] * $item['quantity'], 0, ',', '.') . ' VNĐ</span>';  
        echo '</li>';  
    }  
    echo '</ul>';  
    echo '<p id="cart-total">Tổng cộng: <span class="cart-total-price">' . number_format($total_price, 0, ',', '.') . ' VNĐ</span></p>';  
}
?>  
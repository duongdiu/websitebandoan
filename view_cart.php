<?php
session_start();

require 'config.php'; // Kết nối đến CSDL
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<h2>Bạn cần đăng nhập để xem giỏ hàng!</h2>";
    echo "<a href='index.php'>Quay lại mua sắm</a>";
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


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>  
    body {  
        font-family: 'Arial', sans-serif;  
        background: #f4f4f4;  
        color: #333;  
        line-height: 1.6;  
        margin: 0;  
        padding: 0;  
    }  

    h2 {  
        text-align: center;  
        color: #e44d26; /* Màu cam nổi bật hơn */  
        margin-top: 30px;  
        margin-bottom: 30px;  
        text-transform: uppercase;  
        letter-spacing: 1px;  
        font-weight: bold;  
    }  

    table {  
        width: 90%; /* Rộng hơn trên màn hình lớn */  
        max-width: 900px; /* Giới hạn chiều rộng trên màn hình lớn */  
        margin: 20px auto;  
        border-collapse: collapse;  
        background: #fff;  
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); /* Đổ bóng sâu hơn */  
        border-radius: 10px; /* Góc bo tròn */  
        overflow: hidden; /* Ẩn các phần tử tràn ra ngoài border-radius */  
    }  

    table th,  
    table td {  
        padding: 15px;  
        border-bottom: 1px solid #eee; /* Nhẹ nhàng hơn */  
        text-align: center;  
    }  

    table th {  
        background: #e44d26;  
        color: white;  
        font-size: 16px;  
        font-weight: normal;  
        text-transform: uppercase;  
    }  

    table tr:last-child td {  
        border-bottom: none; /* Loại bỏ đường kẻ dưới ở hàng cuối cùng */  
    }  

    table img {  
        border-radius: 5px;  
        width: 100px; /* To hơn một chút */  
        height: 100px;  
        object-fit: cover;  
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1); /* Đổ bóng cho ảnh */  
    }  

    a {  
        text-decoration: none;  
        padding: 10px 15px;  
        border-radius: 5px;  
        font-size: 14px;  
        display: inline-block;  
        transition: background-color 0.3s ease; /* Hiệu ứng chuyển màu */  
    }  

    .cart-footer {
    display: flex;
    flex-direction: column; /* Sắp xếp theo chiều dọc */
    align-items: flex-end; /* Căn phải */
    gap: 10px;
    margin-top: 20px;
    margin-right: 350px; /* Dịch sang trái 20px */
}

.cart-footer h3 {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
    color: #d9534f; /* Màu đỏ nổi bật */
}

.cart-footer a {
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    display: block; /* Để các nút xuống dòng */
    text-align: center;
    width: 200px;
    transition: background-color 0.3s ease;
}

.cart-footer a[href*="index"] {
    background: #007bff;
    color: white;
}

.cart-footer a[href*="index"]:hover {
    background-color: #0056b3;
}

.cart-footer a[href*="checkout"] {
    background: #28a745;
    color: white;
}

.cart-footer a[href*="checkout"]:hover {
    background-color: #218838;
}

    a:hover {  
        opacity: 0.8; /* Làm mờ khi di chuột qua */  
    }  

    .quantity-container {  
        display: flex;  
        align-items: center;  
        justify-content: center;  
    }  

    .quantity-btn {  
        padding: 8px 12px;  
        background: #e44d26;  
        color: white;  
        border: none;  
        cursor: pointer;  
        border-radius: 5px;  
        transition: background-color 0.3s ease;  
    }  

    .quantity-btn:hover {  
        background: #c82333; /* Màu đỏ đậm hơn khi hover */  
    }  

    .quantity {  
        width: 60px;  
        text-align: center;  
        margin: 0 10px;  
        padding: 8px;  
        border: 1px solid #ddd;  
        border-radius: 5px;  
    }  

    h3 {  
        text-align: center;  
        margin-top: 30px;  
        font-size: 20px;  
        color: #555;  
    }  

    h3 span {  
        color: #e44d26;  
        font-weight: bold;  
    }  

    /* Responsive design */  
    @media (max-width: 768px) {  
        table {  
            width: 100%; /* Chiếm toàn bộ chiều rộng trên màn hình nhỏ */  
        }  

        table th,  
        table td {  
            padding: 10px;  
            font-size: 14px;  
        }  

        table img {  
            width: 80px;  
            height: 80px;  
        }  

        .quantity {  
            width: 40px;  
        }  
    }  
    #voucher-form {
    margin: 20px 0;
}



</style>  
</head>
<body>
<h2>Giỏ hàng của bạn</h2>
<table>
    <tr>
        <th>Hình ảnh</th>
        <th>Tên món</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
        <th>Hành động</th>
    </tr>

    <?php foreach ($cart_items as $item): ?>
        <tr>
            <td>
                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.onerror=null; this.src='images/default.jpg';">
            </td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= number_format($item['price']) ?> VNĐ</td>
            <td>
                <div class="quantity-container">
                    <button class="quantity-btn minus" data-id="<?= $item['food_id'] ?>">-</button>
                    <input type="number" class="quantity" data-id="<?= $item['food_id'] ?>" value="<?= $item['quantity'] ?>" min="1">
                    <button class="quantity-btn plus" data-id="<?= $item['food_id'] ?>">+</button>
                </div>
            </td>
            <td class="total-price" data-id="<?= $item['food_id'] ?>">
                <?= number_format($item['price'] * $item['quantity']) ?> VNĐ
            </td>
            <td>
                <a href="remove_cart.php?id=<?= $item['food_id'] ?>">Xóa</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>


<!-- Nút Thanh toán và Tiếp tục mua hàng -->
<div class="cart-footer">
    <h3>Thành tiền: <span id="final-total"><?= number_format($total_price) ?> VNĐ</span></h3>
    <a href="index.php" class="btn btn-primary">Tiếp tục mua hàng</a>
    <a href="checkout.php" class="btn btn-success">Thanh toán</a>
</div>


<script>
$(document).ready(function() {
    function updateCart(food_id, quantity) {
        $.ajax({
            url: "update_cart.php",
            method: "POST",
            data: { food_id: food_id, quantity: quantity },
            success: function() {
                location.reload();
            }
        });
    }

    $(".minus").click(function() {
        var food_id = $(this).data("id");
        var input = $(".quantity[data-id='" + food_id + "']");
        var newQuantity = parseInt(input.val()) - 1;
        if (newQuantity < 1) newQuantity = 1;
        input.val(newQuantity);
        updateCart(food_id, newQuantity);
    });

    $(".plus").click(function() {
        var food_id = $(this).data("id");
        var input = $(".quantity[data-id='" + food_id + "']");
        var newQuantity = parseInt(input.val()) + 1;
        input.val(newQuantity);
        updateCart(food_id, newQuantity);
    });

    $(".quantity").on("change", function() {
        var food_id = $(this).data("id");
        var newQuantity = $(this).val();
        if (newQuantity < 1) newQuantity = 1;
        updateCart(food_id, newQuantity);
    });
});
</script>

</body>
</html>

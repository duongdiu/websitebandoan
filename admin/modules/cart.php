<?php
session_start();
include '../../config.php'; // Kết nối CSDL


// Lấy danh sách giỏ hàng của tất cả khách hàng
$query = "SELECT cart.id AS cart_id,   
       users.name AS user_name,   
       foods.name AS food_name,   
       foods.price,   
       cart.quantity   
FROM cart   
JOIN users ON cart.user_id = users.user_id   
JOIN foods ON cart.food_id = foods.food_id  
ORDER BY users.name";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giỏ hàng</title>
    <style>
        h2 {
    text-align: center;
    color: #343a40;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Bảng */
table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

/* Tiêu đề cột */
th {
    background: #e1671a;
    color: #ffffff;
    padding: 12px;
    text-align: left;
}

/* Dòng dữ liệu */
td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

/* Dòng xen kẽ màu */
tr:nth-child(even) {
    background: #f2f2f2;
}

/* Hiệu ứng hover */
tr:hover {
    background: #e9ecef;
}

/* Nút xóa */
a {
    background: #dc3545;
    text-decoration: none;
    color:white;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 4px;
    transition: 0.3s;
}

a:hover {
    background: #dc3545;
    color: white;
}

/* Container */
.container {
    max-width: 1200px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

    </style>
</head>
<body>
    <h2>Quản lý giỏ hàng</h2>
    <table border="1">
        <tr>
            <th>Khách hàng</th>
            <th>Món ăn</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
            <th>Hành động</th>
        </tr>
        <?php 
        if (!$result) {
            die("Lỗi truy vấn SQL: " . $conn->error);
        }
        while ($row = $result->fetch_assoc()) { 
            $subtotal = $row['price'] * $row['quantity'];
        ?>
        <tr>
            <td><?= $row['user_name'] ?></td>
            <td><?= $row['food_name'] ?></td>
            <td><?= number_format($row['price'], 0, ',', '.') ?>đ</td>
            <td><?= $row['quantity'] ?></td>
            <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
            <td>
                <a href="delete_cart.php?cart_id=<?= $row['cart_id'] ?>" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

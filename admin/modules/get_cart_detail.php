<?php
session_start();
include '../../config.php';

if (!isset($_POST['user_id'])) { echo '<p class="text-center text-muted">Thiếu thông tin khách hàng</p>'; exit; }

$user_id = (int)$_POST['user_id'];

$query = "SELECT foods.name AS food_name, foods.price, cart.quantity
          FROM cart
          JOIN foods ON cart.food_id = foods.food_id
          WHERE cart.user_id = $user_id";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo '<table class="table table-bordered">
            <thead>
                <tr>
                    <th>Món ăn</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>';
    while ($row = $result->fetch_assoc()) {
        $total = $row['price'] * $row['quantity'];
        echo '<tr>
                <td>'.htmlspecialchars($row['food_name']).'</td>
                <td>'.number_format($row['price'],0,',','.').'đ</td>
                <td>'.$row['quantity'].'</td>
                <td>'.number_format($total,0,',','.').'đ</td>
              </tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<p class="text-center text-muted">Giỏ hàng trống</p>';
}

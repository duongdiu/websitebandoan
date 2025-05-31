<?php
session_start();
include '../../config.php'; // Kết nối CSDL

// Thêm đơn hàng có trạng thái "shipped" vào delivery_order nếu chưa có
$fetch_shipped_orders = "SELECT * FROM orders WHERE order_status = 'shipped'";
$shipped_result = $conn->query($fetch_shipped_orders);

while ($row = $shipped_result->fetch_assoc()) {
    $order_id = $row['order_id'];
    $user_id = $row['user_id'];
    $fullname = $row['fullname'];
    $phone = $row['phone'];
    $address = $row['address'];
    $total_price = $row['total_price'];
    $created_at = $row['created_at'];

    // Kiểm tra xem đơn hàng này đã có trong bảng delivery_order chưa
    $check_existing = "SELECT * FROM delivery_order WHERE order_id = '$order_id'";
    $existing_result = $conn->query($check_existing);

    if ($existing_result->num_rows == 0) {
        // Nếu chưa có, chèn vào bảng delivery_order
        $insert_delivery = "INSERT INTO delivery_order (order_id, user_id, fullname, phone, address, total_price, status, created_at) 
                            VALUES ('$order_id', '$user_id', '$fullname', '$phone', '$address', '$total_price', 'delivering', '$created_at')";
        $conn->query($insert_delivery);
    }
}

// Lấy danh sách đơn hàng cần giao (kèm theo shipper nếu có)
$query = "SELECT d.*, s.name as shipper_name, s.phone as shipper_phone
          FROM delivery_order d
          LEFT JOIN shippers s ON d.shipper_id = s.id
          WHERE d.status = 'delivering'";
$result = $conn->query($query);

// Lấy danh sách shipper để gán cho đơn hàng
$shippers_query = "SELECT * FROM shippers WHERE status = 'active'";
$shippers_result = $conn->query($shippers_query);
$shippers = [];
while ($shipper = $shippers_result->fetch_assoc()) {
    $shippers[] = $shipper;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý giao hàng</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            text-align: center;
        }
        h2 {  
    color: #333;  
    font-weight: bold; /* Hoặc có thể sử dụng font-weight: 700; */  
}  
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color:rgb(219, 79, 28);
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        button {
            padding: 8px 12px;
            border: none;
            background-color: #28a745;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #218838;
        }
        select {
            padding: 6px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>Danh sách đơn hàng cần giao</h2>
    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Tên khách hàng</th>
            <th>Số điện thoại</th>
            <th>Địa chỉ</th>
            <th>Trạng thái</th>
            <th>Shipper</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr id="order_<?php echo $row['order_id']; ?>">
                <td><?php echo 'ĐH'.$row['order_id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>

                <?php
                $status_mapping = [
                    'pending'    => 'Chờ xử lý',
                    'delivering' => 'Đang giao hàng',
                    'delivered'  => 'Hoàn thành'
                ];
                ?>
                <td><?php echo $status_mapping[$row['status']] ?? 'Không xác định'; ?></td>

                <td>
                    <?php if (!empty($row['shipper_name'])) { ?>
                        <span id="shipper_<?php echo $row['order_id']; ?>">
                            <?php echo $row['shipper_name'] . " (" . $row['shipper_phone'] . ")"; ?>
                        </span>
                    <?php } else { ?>
                        <form id="assignShipperForm_<?php echo $row['order_id']; ?>">
                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                            <select name="shipper_id" required>
                                <option value="">Chọn shipper</option>
                                <?php foreach ($shippers as $shipper) { ?>
                                    <option value="<?php echo $shipper['id']; ?>">
                                        <?php echo $shipper['name'] . " (" . $shipper['phone'] . ")"; ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <button type="button" onclick="assignShipper(<?php echo $row['order_id']; ?>)">Gán</button>
                        </form>
                    <?php } ?>
                </td>

                <td>
                    <button onclick="completeOrder(<?php echo $row['order_id']; ?>)">Hoàn tất</button>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script>
        function assignShipper(orderId) {
            let formData = $("#assignShipperForm_" + orderId).serialize();

            $.post("modules/assign_shipper.php", formData, function(response) {
                $("#shipper_" + orderId).html(response);
                alert("Gán shipper thành công!");
                reloadCurrentModule();
            }).fail(function() {
                alert("Lỗi khi gán shipper!");
            });
        }

        function completeOrder(orderId) {
            $.post("modules/update_delivery_status.php", { order_id: orderId, complete: true }, function(response) {
                alert("Cập nhật trạng thái đơn hàng thành công!");
                $("#order_" + orderId).remove();
            }).fail(function() {
                alert("Lỗi khi cập nhật trạng thái đơn hàng!");
            });
        }
    </script>
</body>
</html>

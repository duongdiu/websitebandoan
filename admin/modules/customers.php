<?php
session_start();
require_once '../../config.php'; // Kết nối database

// Lấy từ khóa tìm kiếm từ thanh tìm kiếm trên header
$search = isset($_GET['global_search']) ? $_GET['global_search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
// Truy vấn lấy danh sách khách hàng và tổng tiền đã chi tiêu

$sql = "SELECT * FROM users WHERE role = 'customer'";
if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
}
if (!empty($status)) {
    $sql .= " AND status = '$status'";
}
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý khách hàng</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            text-align: center;
        }
        h2 {
            color: #333;
            font-weight: bold;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            table-layout: fixed;
        }
        th, td {
            width: 200%;
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            word-wrap: break-word;
        }
        th {
            background:rgb(208, 68, 25);
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .status-button {
            padding: 8px 12px;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .status-button.active {
            background: #28a745;
        }
        .status-button.inactive {
            background: #dc3545;
        }
    </style>
</head>
<body>
<h2>Quản lý khách hàng</h2>  
<table>
        <tr>
            <th style="width: 10%">ID</th>
            <th style="width: 20%">Họ và Tên</th>
            <th style="width: 20%">Email</th>
            <th style="width: 15%">Điện thoại</th>
            <th style="width: 15%">Giới tính</th>
            <th style="width: 15%">Ngày sinh</th>
            <th style="width: 15%">Địa chỉ</th>
            <th style="width: 15%">Thành viên</th>
            <th style="width: 20%">Trạng thái</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
            <td><?php echo "KH" . $row['user_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php 
    echo ($row['gender'] == 'male') ? 'Nam' : 
         (($row['gender'] == 'female') ? 'Nữ' : $row['gender']); 
?></td>
                <td><?php echo date('d-m-Y', strtotime($row['dob'])); ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['membership']; ?></td>
                <td>
    <button class="status-button <?php echo ($row['status'] == 'active') ? 'active' : 'inactive'; ?>" 
        data-user-id="<?php echo $row['user_id']; ?>">
        <?php echo ($row['status'] == 'active') ? 'Hoạt động' : 'Vô hiệu hóa'; ?>
    </button>
</td>
            </tr>
        <?php } ?>
    </table>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".status-button").click(function () {
        var button = $(this);
        var userId = button.data("user-id");

        $.ajax({
            url: "modules/toggle_status.php",
            type: "POST",
            data: { user_id: userId },
            success: function (response) {
                if (response === "active") {
                    button.removeClass("inactive").addClass("active").text("Hoạt động");
                } else {
                    button.removeClass("active").addClass("inactive").text("Vô hiệu hóa");
                }
            }
        });
    });
});
</script>
</body>
</html>

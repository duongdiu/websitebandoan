

<?php   

include '../../config.php'; // Kết nối CSDL
include '../check_admin.php';// Lấy danh sách giỏ hàng tạm tính theo khách
$query = "SELECT cart.user_id, users.name AS user_name, 
                 SUM(cart.quantity) AS total_items,
                 SUM(cart.quantity * foods.price) AS total_amount
          FROM cart
          JOIN users ON cart.user_id = users.user_id
          JOIN foods ON cart.food_id = foods.food_id
          GROUP BY cart.user_id
          ORDER BY users.name";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        h2 {
            text-align: center; 
            color: #343a40; 
            margin-bottom: 20px; 
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }
        th, td {
            padding: 12px 15px;
           border: 1px solid #120401ff;
            text-align: left;
        }
        th {
            background: #e1671a; 
            color: #fff;
        }
        tr:nth-child(even) { background: #f9f9f9; }
        tr:hover { background: #f1f3f5; }
        a.button {
            background: #007bff; 
            text-decoration: none; 
            color:white; 
            font-weight: bold; 
            padding: 6px 12px; 
            border-radius: 4px; 
            transition: 0.3s;
        }
        a.button:hover { background: #0056b3; }
        .container {
            max-width: 1200px; 
            margin: 40px auto; 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

       /* Modal custom */
.modal-dialog {
    display: flex;
    align-items: center;   /* căn giữa theo chiều dọc */
    justify-content: center; /* căn giữa theo chiều ngang */
    min-height: 100vh;     /* chiếm toàn chiều cao màn hình */
}

.modal-content {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    max-width: 90%;        /* responsive */
}

/* Header */
.modal-header {
    background: #e1671a; 
    color: #fff;
    border-bottom: 1px solid #dee2e6;
}

/* Table trong modal */
.modal-body table {
    width: 100%;
    border: 1px solid #dee2e6;
    border-collapse: collapse;
}
.modal-body th, .modal-body td {
    border: 1px solid #dee2e6;
    padding: 8px;
    text-align: left;
}

/* Responsive */
@media(max-width: 768px){
    table, thead, tbody, th, td, tr { display: block; }
    th { text-align: right; }
    td { text-align: right; padding-left: 50%; position: relative; }
    td::before {
        position: absolute; 
        left: 12px; 
        width: 45%; 
        padding-right: 10px; 
        white-space: nowrap; 
        font-weight: bold; 
        text-align: left;
    }
    td:nth-of-type(1)::before { content: "Khách hàng"; }
    td:nth-of-type(2)::before { content: "Số món"; }
    td:nth-of-type(3)::before { content: "Tổng giá tạm tính"; }
    td:nth-of-type(4)::before { content: "Hành động"; }
}

    </style>
</head>
<body>
<div class="container">
    <h2>QUẢN LÝ GIỎ HÀNG</h2>
    <table>
        <thead>
            <tr>
                <th>Khách hàng</th>
                <th>Số món</th>
                <th>Tổng giá tạm tính</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        if (!$result) { die("Lỗi truy vấn SQL: " . $conn->error); }
        while ($row = $result->fetch_assoc()) { 
        ?>
        <tr>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= $row['total_items'] ?></td>
            <td><?= number_format($row['total_amount'], 0, ',', '.') ?>đ</td>
            <td>
    <button class="view-cart-detail btn btn-primary" data-user-id="<?= $row['user_id']; ?>">
        🔍 Xem
    </button>
</td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal chi tiết giỏ hàng -->
<div class="modal fade" id="cartDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết giỏ hàng</h5>
                
            </div>
            <div class="modal-body" id="cartDetailContent">
                <p class="text-center text-muted">Đang tải dữ liệu...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    $(".view-cart-detail").click(function () {
        var userId = $(this).data("user-id");
        $.post("modules/get_cart_detail.php", {user_id: userId}, function(response){
            $("#cartDetailContent").html(response);
            var myModal = new bootstrap.Modal(document.getElementById('cartDetailModal'));
            myModal.show();
        }).fail(function(){
            alert("Lỗi khi tải chi tiết giỏ hàng!");
        });
    });
});
</script>
</body>
</html>

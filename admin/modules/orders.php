

<?php  

include '../../config.php'; // Kết nối CSDL

include '../check_admin.php';
// Số đơn hàng trên mỗi trang
$limit = 5;

// Xác định trang hiện tại (mặc định là trang 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính vị trí bắt đầu của dữ liệu trên trang hiện tại
$start = ($page - 1) * $limit;

// ==========================
// Đếm số đơn theo từng trạng thái
// ==========================
$status_counts = [
    'waiting'         => 0,
    'pending_payment' => 0,
    'paid'            => 0,
    'failed'          => 0,
    'processing'      => 0,
    'shipped'         => 0,
    'completed'       => 0,
    'canceled'        => 0
];

$sql_count = "SELECT order_status, COUNT(*) as cnt FROM orders GROUP BY order_status";
$result_count = mysqli_query($conn, $sql_count);

while ($row = mysqli_fetch_assoc($result_count)) {
    $status = $row['order_status'];
    if (isset($status_counts[$status])) {
        $status_counts[$status] = (int)$row['cnt'];
    }
}
$total_orders = array_sum($status_counts);

// ==========================
// Điều kiện lọc trạng thái
// ==========================
$where = "WHERE 1"; 
if (isset($_GET['status']) && $_GET['status'] != '') {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where .= " AND order_status = '$status'";
}

// Truy vấn tổng số đơn hàng (có lọc)
$query_total = "SELECT COUNT(*) AS total FROM orders $where";
$result_total = mysqli_query($conn, $query_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_records = $row_total['total'];

// Tính tổng số trang
$total_pages = ceil($total_records / $limit);

// Truy vấn danh sách đơn hàng có phân trang (có lọc)
$query_orders = "SELECT * FROM orders $where ORDER BY created_at DESC LIMIT $start, $limit";
$result_orders = mysqli_query($conn, $query_orders);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUẢN LÝ ĐƠN HÀNG</title>
    <style> 
   .container {
    width: 1200px;          /* đặt chiều rộng cố định thay vì % */
    max-width: 100%;        /* nhưng vẫn co lại nếu màn hình nhỏ */
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    text-align: center;
}

/* Tiêu đề */
h2 {
    color: #333;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Bảng danh sách đơn hàng */
#orders-table table {
            width: 100%;
    border-collapse: separate; /* để border-radius có hiệu lực */
    border-spacing: 0;          /* tránh khoảng cách giữa các ô */
    border: 1px solid #ddd;     /* border bao quanh bảng */
    border-radius: 10px;         /* bo tròn bảng */
    overflow: hidden;      
        }

        #orders-table th, 
        #orders-table td {
            border: 1px solid #120401ff;
            padding: 10px;
            text-align: center;
        
            font-size: 14px;
        }

        #orders-table th {
            color: #ffffff;
            background-color: #e1671a;
            font-weight: bold;
        }

        #orders-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        #orders-table tbody tr:hover {
            background-color: #eef6ff;
            transition: background-color 0.2s;
        }

        /* Nút hành động */
        .update-status,
        .view-order,
        .delete-order {
            padding: 5px 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            border-radius: 4px;
            transition: 0.2s;
        }

        .update-status {
            background-color: #007bff;
            color: #fff;
        }

        .update-status:hover {
            background-color: #0056b3;
        }

        .view-order {
            background-color: #ffc107;
            color: #000;
        }

        .view-order:hover {
            background-color: #e0a800;
        }

        .delete-order {
            background-color: #dc3545;
            color: #fff;
        }

        .delete-order:hover {
            background-color: #a71d2a;
        }

        /* Trạng thái hoàn thành hoặc hủy */
        .order-status-completed {
            color: #28a745;
            font-weight: bold;
        }

        .order-status-canceled {
            color: #dc3545;
            font-weight: bold;
        }

       

/* Trạng thái đơn hàng */
td form {
    display: inline-block;
}
td.date-col {
    white-space: nowrap;   /* không cho xuống dòng */
    text-align: center;    /* căn giữa cho đẹp */
    padding: 6px 10px;
}
/* ====== BUTTON STYLE ====== */
.update-status {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Xác nhận */
.update-status.confirm {
    background-color: #28a745;
    color: white;
}
.update-status.confirm:hover {
    background-color: #218838;
}

/* Hủy */
.update-status.cancel {
    background-color: #e74c3c;
    color: white;
}
.update-status.cancel:hover {
    background-color: #c0392b;
}

/* Bếp nấu (processing) */
.update-status[data-status="processing"] {
    background-color: #ff9800; /* cam */
    color: white;
}
.update-status[data-status="processing"]:hover {
    background-color: #e68900;
}

/* Giao hàng (shipped) */
.update-status[data-status="shipped"] {
    background-color: #17a2b8; /* xanh cyan */
    color: white;
}
.update-status[data-status="shipped"]:hover {
    background-color: #117a8b;
}

/* Hoàn thành (completed) */
.update-status[data-status="completed"] {
    background-color: #007bff; /* xanh dương */
    color: white;
}
.update-status[data-status="completed"]:hover {
    background-color: #0056b3;
}

/* Đã thanh toán (paid) */
.update-status[data-status="pending"] {
    background-color: #6f42c1; /* tím */
    color: white;
}
.update-status[data-status="pending"]:hover {
    background-color: #5936a2;
}

/* ====== BADGE STYLE ====== */
.order-status-waiting {
    color: #f39c12;
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 6px;
    background: #fff3cd;
    display: inline-block;
}

.order-status-completed {
    color: #28a745;
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 6px;
    background: #d4edda;
    display: inline-block;
}

.order-status-canceled {
    color: #dc3545;
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 6px;
    background: #f8d7da;
    display: inline-block;
}

/* Nút xóa */
.delete-order {
    background-color: #e74c3c;
    color: white;
}

.delete-order:hover {
    background-color: #c0392b;
}

/* Hover */
button:hover {
    opacity: 0.8;
}

/* Thông báo */
.success {
    color: green;
    font-weight: bold;
    margin-bottom: 10px;
}

.error {
    color: red;
    font-weight: bold;
    margin-bottom: 10px;
}
.order-status-completed {  
    color: green;  
    font-weight: bold;  
}  
.view-order {
    background-color: #17a2b8; /* Màu xanh dương nhạt */
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.view-order:hover {
    background-color: #138496; /* Màu xanh đậm hơn khi hover */
}
#orderPopup {  
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 20px;
    border: 1px solid #ccc;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
    z-index: 1000;}

        #popupContent {  
            margin-bottom: 15px;  
        }  

        #popupContent h2 {  
            font-size: 1.7em;  
            margin-bottom: 12px;  
            color: #333;  
            font-weight: bold;  
        }  

        #popupContent p {  
            margin: 8px 0;  
            color: #555;  
            line-height: 1.5;  
        }  

        #popupContent h3 {  
            font-size: 1.3em;  
            margin-top: 20px;  
            margin-bottom: 8px;  
            color: #333;  
            font-weight: bold;  
        }  

        #popupContent ul {  
            list-style: none;  
            padding: 0;  
        }  

        #popupContent li {  
            padding: 10px;  
            border-bottom: 1px solid #ddd;  
            display: flex;  
            align-items: center;  
        }  

        #popupContent li:last-child {  
            border-bottom: none;  
        }  

        #popupContent img {  
            vertical-align: middle;  
            margin-right: 12px;  
            width: 60px;  
            height: 60px;  
            border-radius: 5px;  
            object-fit: cover;  
        }  

        #orderPopup button {  
            margin-top: 15px;  
            padding: 10px 20px;  
            background-color: #5cb85c;  
            color: white;  
            border: none;  
            border-radius: 5px;  
            cursor: pointer;  
            font-size: 1em;  
        }  
        .pagination {
    margin-top: 20px;
    justify-content: center;
    text-align: center;
}

.pagination a {
    display: inline-block;
    padding: 8px 12px;
    margin: 0 5px;
    text-decoration: none;
    background: #ddd;
    color: #333;
    border-radius: 5px;
}

.pagination a.active {
    background: rgb(222, 77, 10);
    color: white;
    font-weight: bold;
}

.pagination a:hover {
    background: #bbb;
}
/* ----- Container chính ----- */
.order-status-filter {
    display: flex;
    flex-wrap: nowrap; /* Không cho xuống dòng */
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding: 10px;
    background: #f9fafb;
    border: 1px solid #ddd;
    border-radius: 8px;

    overflow-x: auto; /* Nếu quá hẹp, sẽ scroll ngang */
    -webkit-overflow-scrolling: touch; /* Cuộn mượt trên iOS */
}

/* Ẩn thanh scroll nhưng vẫn cuộn được */
.order-status-filter::-webkit-scrollbar {
    display: none;
}

/* ----- Các nút lọc trạng thái ----- */
.order-status-filter .filter-status {
    flex: 1 1 auto; /* Tự co giãn linh hoạt */
    text-align: center;
    padding: 8px 12px;
    font-size: 14px;
    color: #333;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 6px;
    background-color: #fff;
    transition: all 0.3s ease;
    white-space: nowrap; /* Giữ chữ trên 1 dòng */
    flex-shrink: 1; /* Cho phép thu nhỏ khi thiếu chỗ */
}

/* Hover hiệu ứng */
.order-status-filter .filter-status:hover {
    background-color: #f3f4f6;
    border-color: #bbb;
}

/* Active */
.order-status-filter .filter-status.active {
    background-color: #4CAF50;
    color: #fff;
    border-color: #4CAF50;
}

/* Responsive: giảm padding và font-size khi màn hình nhỏ */
@media (max-width: 768px) {
    .order-status-filter .filter-status {
        padding: 6px 8px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .order-status-filter .filter-status {
        padding: 5px 6px;
        font-size: 12px;
    }
}
.btn-invoice, .btn-delivery {
    display: inline-block;
    padding: 6px 10px;
    margin-top: 5px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    color: white;
    transition: 0.3s;
}

.btn-invoice {
    background: #28a745; /* xanh lá */
}

.btn-invoice:hover {
    background: #218838;
}

.btn-delivery {
    background: #007bff; /* xanh dương */
}

.btn-delivery:hover {
    background: #0056b3;
}
#popupContent {
  background: #fff;
  width: 500px;
  max-width: 95%;
  max-height: 90vh;
  overflow-y: auto;  /* cuộn khi nội dung dài */
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  font-family: Arial, sans-serif;
  animation: fadeIn 0.3s ease;
}

/* Tiêu đề */
#popupContent h2 {
  margin-top: 0;
  font-size: 20px;
  border-bottom: 2px solid #f0f0f0;
  padding-bottom: 10px;
  color: #333;
}

/* Tiêu đề phụ */
#popupContent h3 {
  margin-top: 20px;
  font-size: 18px;
  color: #444;
}

/* Danh sách món ăn */
#popupContent ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

#popupContent ul li {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 0;
  border-bottom: 1px solid #eee;
  font-size: 14px;
  color: #333;
}

#popupContent ul li img {
  width: 60px;
  height: 60px;
  border-radius: 6px;
  object-fit: cover;
  flex-shrink: 0;
}

/* Hiệu ứng */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

.action-buttons {
    display: flex;
    gap: 10px;              /* khoảng cách giữa 2 nút */
    justify-content: center; /* căn giữa ngang */
    margin-top: 10px;
}

.update-status {
    flex: 1; /* 2 nút bằng nhau */
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.update-status.confirm {
    background-color: #4CAF50;
    color: white;
}

.update-status.cancel {
    background-color: #f44336;
    color: white;
}

.update-status:hover {
    opacity: 0.85;
    transform: translateY(-2px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<script>  
$(document).ready(function() { // Đảm bảo rằng DOM đã sẵn sàng  

    

    $(document).on("click", ".update-status", function() {
    let btn = $(this);
    let orderId = btn.closest("td").find(".order-id").val();
    let newStatus = btn.data("status");
    let buttonContainer = btn.closest("td");

    // Disable nút để tránh click liên tục
    btn.prop('disabled', true);

    $.ajax({
        url: "modules/update_order.php",
        method: "POST",
        data: { order_id: orderId, order_status: newStatus },
        dataType: "json",
        success: function(data) {
            if (data.success) {
                // Cập nhật nút/badge trong DOM
                updateButtonUI(buttonContainer, newStatus);
            } else {
                alert("Lỗi: " + data.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("Lỗi:", error);
            alert("Lỗi khi cập nhật trạng thái đơn hàng!");
        },
        complete: function() {
            // Enable lại nút sau khi AJAX xong
            btn.prop('disabled', false);
        }
    });
});

    function updateButtonUI(buttonContainer, newStatus, paymentMethod = 'cod') {
    // Xóa nút/badge cũ
    buttonContainer.find(".update-status, .order-status-waiting, .order-status-paid, .order-status-completed, .order-status-canceled").remove();

    let newButton = '';
    let newContent = '';

    if (paymentMethod === 'cod') {
        switch (newStatus) {
            case "waiting":
                newContent = `<span class="order-status-waiting">⏳ Chờ xác nhận (COD)</span>`;
                newButton = `<button class="update-status confirm" data-status="pending">✔️ Xác nhận</button>
                             <button class="update-status cancel" data-status="canceled">❌ Hủy</button>`;
                break;

            case "pending":
                newButton = `<button class="update-status" data-status="processing">👨‍🍳 Bếp nấu</button>`;
                break;

            case "processing":
                newButton = `<button class="update-status" data-status="shipped">🚚 Giao hàng</button>`;
                break;

            case "shipped":
                newButton = `<button class="update-status" data-status="completed">✅ Hoàn thành</button>`;
                break;

            case "completed":
                newContent = `<span class="order-status-completed">✅ Đã hoàn thành (COD)</span>`;
                break;

            case "canceled":
                newContent = `<span class="order-status-canceled">❌ Đã hủy</span>`;
                break;
        }
    } else {
        // ONLINE (VNPay, ZaloPay,...)
        switch (newStatus) {
            case "waiting":
                newContent = `<span class="order-status-waiting">🕒 Chờ thanh toán</span>`;
                break;

            case "paid":
                newButton = `<button class="update-status" data-status="pending">✔️ Xác nhận</button>`;
                break;

            case "pending":
                newButton = `<button class="update-status" data-status="processing">👨‍🍳 Bếp nấu</button>`;
                break;

            case "processing":
                newButton = `<button class="update-status" data-status="shipped">🚚 Giao hàng</button>`;
                break;

            case "shipped":
                newButton = `<button class="update-status" data-status="completed">✅ Hoàn thành</button>`;
                break;

            case "completed":
                newContent = `<span class="order-status-completed">✅ Đã hoàn thành</span>`;
                break;

            case "canceled":
                newContent = `<span class="order-status-canceled">❌ Đã hủy</span>`;
                break;
        }
    }

    if (newContent) buttonContainer.append(newContent);
    if (newButton) buttonContainer.append(newButton);
}






    // Xử lý sự kiện xoá đơn hàng  
    $(document).on("click", ".delete-order", function() {  
    let orderId = $(this).closest("tr").find(".order-id").val();  
    let row = $(this).closest("tr");  

    if (!confirm("Bạn có chắc chắn muốn xóa đơn hàng này?")) return;  

    $.ajax({  
        url: "modules/delete_order.php",  
        type: "POST",  
        data: { order_id: orderId },  
        dataType: "json",  
        success: function(response) {  
            console.log(response); // Kiểm tra phản hồi từ server

            if (response.status === "success") {  
                alert(response.message);  
                row.fadeOut(300, function() {  
                    $(this).remove();  
                });  
            } else {  
                alert("Lỗi: " + response.message);  
            }  
        },  
        error: function(xhr, status, error) {  
            console.error("Lỗi kết nối:", error);  
            alert("Lỗi kết nối khi xóa đơn hàng!");  
        }  
    });  
});
});  
</script>   

<body>  
    <div class="container">   
    <h2>QUẢN LÝ ĐƠN HÀNG</h2>  

    <?php if (isset($_SESSION['success'])) { ?>
        <p class='success'><?= $_SESSION['success']; ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php } ?>

    <?php if (isset($_SESSION['error'])) { ?>
        <p class='error'><?= $_SESSION['error']; ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php } ?>

    <!-- Bộ lọc trạng thái -->
<div class="order-status-filter">  
    <?php $status = isset($_GET['status']) ? $_GET['status'] : ''; ?>

    <!-- Tất cả -->
    <a href="#" data-status="" class="filter-status <?= ($status == '') ? 'active' : ''; ?>">
        📋 Tất cả (<?= array_sum($status_counts); ?>)
    </a>

    <!-- Online Payment -->
    <a href="#" data-status="pending_payment" class="filter-status <?= ($status == 'pending_payment') ? 'active' : ''; ?>">
        💳 Chờ thanh toán (<?= $status_counts['pending_payment']; ?>)
    </a>
    <a href="#" data-status="paid" class="filter-status <?= ($status == 'paid') ? 'active' : ''; ?>">
        💰 Đã thanh toán (<?= $status_counts['paid']; ?>)
    </a>

    <!-- Common (COD & Online sau khi đã thanh toán) -->
    <a href="#" data-status="waiting" class="filter-status <?= ($status == 'waiting') ? 'active' : ''; ?>">
        🕒 Chờ xác nhận (<?= $status_counts['waiting']; ?>)
    </a>
    <a href="#" data-status="processing" class="filter-status <?= ($status == 'processing') ? 'active' : ''; ?>">
        👨‍🍳 Bếp nấu (<?= $status_counts['processing']; ?>)
    </a>
    <a href="#" data-status="shipped" class="filter-status <?= ($status == 'shipped') ? 'active' : ''; ?>">
        🚚 Đang giao (<?= $status_counts['shipped']; ?>)
    </a>
    <a href="#" data-status="completed" class="filter-status <?= ($status == 'completed') ? 'active' : ''; ?>">
        ✅ Hoàn thành (<?= $status_counts['completed']; ?>)
    </a>

    <!-- Failed / Canceled -->
    <a href="#" data-status="failed" class="filter-status <?= ($status == 'failed') ? 'active' : ''; ?>">
        ⚠️ Thất bại (<?= $status_counts['failed']; ?>)
    </a>
    <a href="#" data-status="canceled" class="filter-status <?= ($status == 'canceled') ? 'active' : ''; ?>">
        ❌ Đã hủy (<?= $status_counts['canceled']; ?>)
    </a>
</div>



    <!-- Bảng đơn hàng -->
    <div id="orders-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Tổng tiền</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_orders && mysqli_num_rows($result_orders) > 0): ?>
                <?php while ($order = mysqli_fetch_assoc($result_orders)) : ?>
                    <tr>
                        <td><?= 'ĐH' . htmlspecialchars($order['order_id']); ?></td>
                        <td><?= htmlspecialchars($order['fullname']); ?></td>
                        <td><?= htmlspecialchars($order['phone']); ?></td>
                        <td><?= htmlspecialchars($order['address']); ?></td>
                        <td><?= number_format($order['final_total'], 0, ',', '.'); ?> VND</td>
                        <td>
   <?php 
   if ($order['payment_method'] == 'cod') echo "Tiền mặt";
   elseif ($order['payment_method'] == 'vnpay') echo "VNPay";
   elseif ($order['payment_method'] == 'zalopay') echo "ZaloPay";
   else echo "Khác";
   ?>
</td><td>
    <input type="hidden" class="order-id" value="<?= htmlspecialchars($order['order_id']); ?>">
    <div class="action-buttons">
        <?php if ($order['payment_method'] == 'cod'): ?>
            <!-- Luồng COD -->
            <?php if ($order['order_status'] == 'waiting'): ?>
                <button class="update-status confirm" data-status="pending">✔️ Xác nhận</button>
                <button class="update-status cancel" data-status="canceled">❌ Hủy</button>

            <?php elseif ($order['order_status'] == 'pending'): ?>
                <button class="update-status" data-status="processing">👨‍🍳 Bếp nấu</button>

            <?php elseif ($order['order_status'] == 'processing'): ?>
                <button class="update-status" data-status="shipped">🚚 Giao hàng</button>

            <?php elseif ($order['order_status'] == 'shipped'): ?>
                <button class="update-status" data-status="completed">✅ Hoàn thành</button>

            <?php elseif ($order['order_status'] == 'completed'): ?>
                <span class="order-status-completed">✅ Đã hoàn thành</span>

            <?php elseif ($order['order_status'] == 'canceled'): ?>
                <span class="order-status-canceled">❌ Đã hủy</span>
            <?php endif; ?>

        <?php else: ?>
            <!-- Luồng ONLINE -->
            <?php if ($order['order_status'] == 'waiting'): ?>
                <span class="order-status-waiting">🕒 Chờ thanh toán</span>

            <?php elseif ($order['order_status'] == 'paid'): ?>
                <button class="update-status" data-status="pending">✔️ Xác nhận</button>

            <?php elseif ($order['order_status'] == 'pending'): ?>
                <button class="update-status" data-status="processing">👨‍🍳 Bếp nấu</button>

            <?php elseif ($order['order_status'] == 'processing'): ?>
                <button class="update-status" data-status="shipped">🚚 Giao hàng</button>

            <?php elseif ($order['order_status'] == 'shipped'): ?>
                <button class="update-status" data-status="completed">✅ Hoàn thành</button>

            <?php elseif ($order['order_status'] == 'completed'): ?>
                <span class="order-status-completed">✅ Đã hoàn thành</span>

            <?php elseif ($order['order_status'] == 'canceled'): ?>
                <span class="order-status-canceled">❌ Đã hủy</span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</td>



                        <td class="date-col">
    <?= date('d-m-Y', strtotime($order['created_at'])); ?>
</td>
                        <td>
                            <button class="view-order" data-order-id="<?= htmlspecialchars($order['order_id']); ?>">🔍 Xem</button>
                            <button class="delete-order">🗑️ Xóa</button>
                        
    

    <?php if ($order['order_status'] == 'completed'): ?>
        <!-- Xuất hóa đơn khi đã hoàn thành -->
        <a href="modules/export_invoice.php?order_id=<?= $order['order_id']; ?>" target="_blank" class="btn-invoice">
            🧾 Xuất hóa đơn
        </a>
    <?php elseif (in_array($order['order_status'], ['processing', 'shipped'])): ?>
        <!-- Xuất phiếu giao hàng khi đang xử lý hoặc đang giao -->
        <a href="modules/export_delivery.php?order_id=<?= $order['order_id']; ?>" target="_blank" class="btn-delivery">
            📦 Phiếu giao hàng
        </a>
    <?php endif; ?>
</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">Không có đơn hàng</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Phân trang -->
    <div class="pagination">
        <?php
        $status_param = isset($_GET['status']) ? '&status=' . urlencode($_GET['status']) : '';
        if ($page > 1): ?>
            <a href="?page=<?= ($page - 1) . $status_param; ?>">⬅️ Trang trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i . $status_param; ?>" class="<?= ($i == $page) ? 'active' : ''; ?>"><?= $i; ?></a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?= ($page + 1) . $status_param; ?>">Trang sau ➡️</a>
        <?php endif; ?>
    </div>
</div>
    <!-- Popup hiển thị chi tiết đơn hàng -->  
<div id="orderPopup" style="display: none;">  
    <div id="popupContent"></div>  
    <button onclick="closePopup()">Đóng</button>  
</div>  

<script> 
document.querySelector("tbody").addEventListener("click", function(event) {  
    if (event.target.classList.contains("view-order")) {  
        let orderId = event.target.getAttribute("data-order-id");  
        if (orderId) {  
            fetchOrderDetails(orderId);  
        }  
    }  
});  

function fetchOrderDetails(orderId) {  
    fetch("modules/get_order_details.php?order_id=" + orderId)  
        .then(response => response.json())  
        .then(data => {  
            if (data.success) {  
                showOrderPopup(data.order, data.items);  
            } else {  
                alert("Không tìm thấy đơn hàng!");  
            }  
        })  
        .catch(error => {  
            console.error("Lỗi khi lấy dữ liệu đơn hàng:", error);  
            alert("Có lỗi xảy ra, vui lòng kiểm tra Console (F12)!");  
        });  
}  

function showOrderPopup(order, items) {  
    let popup = document.getElementById("orderPopup");  
    let content = document.getElementById("popupContent");  

   const statusLabels = {  
    'waiting': '🕒 Chờ thanh toán',  
    'paid': '💳 Đã thanh toán',  
    'pending': '✔️ Đã xác nhận',  
    'processing': '👨‍🍳 Bếp đang nấu',  
    'shipped': '🚚 Đang giao hàng',  
    'completed': '✅ Hoàn thành',  
    'canceled': '❌ Đã hủy'  
};



    let formattedTotal = Number(order.final_total).toLocaleString('vi-VN') + ' VND';

// Render HTML
content.innerHTML = `   
    <h2>Chi tiết đơn hàng #${order.order_id}</h2>  
    <p><strong>Ngày đặt:</strong> ${new Date(order.created_at).toLocaleDateString('en-GB')}</p>  
    <p><strong>Trạng thái:</strong> ${statusLabels[order.order_status]}</p>  
    <p><strong>Ghi chú:</strong> ${order.note ? order.note : "Không có ghi chú"}</p>
    <p><strong>Tổng tiền:</strong> ${formattedTotal}</p>    
    <h3>Món ăn:</h3>  
    <ul>  
        ${items.map(item => `  
            <li>  
                <img src="${item.image}" width="60">  
                ${item.name} - SL: ${item.quantity} - ${Number(item.subtotal).toLocaleString('vi-VN')} VND  
            </li>`).join('')}  
    </ul>  
`;  

    popup.style.display = "block";  
}


function updateOrderStatus(orderId, newStatus) {
    fetch('modules/update_order_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `order_id=${orderId}&order_status=${newStatus}`
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            reloadCurrentModule(); // Reload lại trang sau khi cập nhật
        }
    })
    .catch(error => console.error('Lỗi:', error));
}
function closePopup() {  
    document.getElementById("orderPopup").style.display = "none";  
}  
</script>
<script>
$(function(){
    // Hàm load bảng orders (AJAX). Dùng khi muốn load bảng theo page/status.
    function loadOrdersAjax(page = 1, status = '') {
        $.get('modules/orders.php', { page: page, status: status, ajax: 1 }, function(html) {
            // Nếu #order-content tồn tại (dashboard đang dùng), chèn vào #order-content
            if ($('#order-content').length) {
                // Nếu file modules/orders.php trả về chỉ nội dung bảng, chèn vào #order-content
                $('#order-content').html(html);
            } else if ($('#orders-table').length) {
                // Nếu đang ở trực tiếp modules/orders.php, chèn vào wrapper
                $('#orders-table').replaceWith(html);
            } else {
                // fallback: thay table đầu tiên trên trang
                $('table').first().replaceWith(html);
            }
        }).fail(function() {
            alert('Lỗi tải dữ liệu. Kiểm tra server.');
        });
    }

    // Bắt click cho nút filter (class filter-status hoặc .order-status-filter a)
    $(document).on('click', '.filter-status, .order-status-filter a', function(e) {
        e.preventDefault();
        // lấy status từ data-status nếu có, ngược lại parse từ href query string
        let status = $(this).data('status');
        if (typeof status === 'undefined') {
            const href = $(this).attr('href') || '';
            // lấy query part
            const query = href.split('?')[1] || href.replace(/^\?/, '');
            const params = new URLSearchParams(query);
            status = params.get('status') || '';
        }
        // load page 1 của status đó
        loadOrdersAjax(1, status);

        // update active class
        $('.order-status-filter a, .filter-status').removeClass('active');
        $(this).addClass('active');

        // update URL trên address bar (không reload)
        let newUrl = 'dashboard.php?module=orders';
        if (status) newUrl += '&status=' + encodeURIComponent(status);
        history.replaceState(null, '', newUrl);
    });

    // Bắt click cho phân trang link (delegated). Các link phân trang là ?page=...&status=...
    $(document).on('click', '#orders-table .pagination a, .pagination a', function(e) {
        e.preventDefault();
        const href = $(this).attr('href') || '';
        const query = href.split('?')[1] || href.replace(/^\?/, '');
        const params = new URLSearchParams(query);
        const page = params.get('page') || 1;
        const status = params.get('status') || (new URLSearchParams(location.search).get('status') || '');
        loadOrdersAjax(page, status);

        // update URL trên address bar
        let newUrl = 'dashboard.php?module=orders';
        if (status) newUrl += '&status=' + encodeURIComponent(status);
        if (page) newUrl += '&page=' + encodeURIComponent(page);
        history.replaceState(null, '', newUrl);
    });

    // Keep existing delegated handlers for update-status, delete-order, view-order (bạn đã có)
});
</script>


</body>
</html>
   
          
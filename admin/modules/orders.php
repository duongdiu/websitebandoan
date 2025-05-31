<?php
session_start();
include '../../config.php'; // Kết nối CSDL

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] != 'admin') {  
    header("Location: login.php");  
    exit();  
}  

// Số đơn hàng trên mỗi trang
$limit = 5; 

// Xác định trang hiện tại (mặc định là trang 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính vị trí bắt đầu của dữ liệu trên trang hiện tại
$start = ($page - 1) * $limit;

// Truy vấn tổng số đơn hàng
$query_total = "SELECT COUNT(*) AS total FROM orders";
$result_total = mysqli_query($conn, $query_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_records = $row_total['total'];

// Tính tổng số trang
$total_pages = ceil($total_records / $limit);

// Truy vấn danh sách đơn hàng có phân trang
$query_orders = "SELECT * FROM orders ORDER BY created_at DESC LIMIT $start, $limit";
$result_orders = mysqli_query($conn, $query_orders);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng</title>
    <style> 
    .container {
    width: 90%;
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
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

table th {
    background:rgb(222, 77, 10);
    color: white;
}

/* Trạng thái đơn hàng */
td form {
    display: inline-block;
}

/* Định dạng chung cho nút */
button {
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
}

/* Nút xác nhận */
.update-status[data-status="processing"] {
    background-color: #4CAF50;
    color: white;
}

.update-status[data-status="processing"]:hover {
    background-color: #45a049;
}

/* Nút hủy */
.update-status[data-status="canceled"] {
    background-color: #e74c3c;
    color: white;
}

.update-status[data-status="canceled"]:hover {
    background-color: #c0392b;
}

/* Nút giao hàng */
.update-status[data-status="shipped"] {
    background-color: #f39c12;
    color: white;
}

.update-status[data-status="shipped"]:hover {
    background-color: #e67e22;
}

/* Nút hoàn thành */
.update-status[data-status="completed"] {
    background-color: #3498db;
    color: white;
}

.update-status[data-status="completed"]:hover {
    background-color: #2980b9;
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

</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<script>  
$(document).ready(function() { // Đảm bảo rằng DOM đã sẵn sàng  

    // Uỷ quyền sự kiện cho nút update-status  
    $(document).on("click", ".update-status", function() {  
        let orderId = $(this).closest("td").find(".order-id").val();  
        let newStatus = $(this).data("status"); // Sử dụng .data() thay vì getAttribute  
        let buttonContainer = $(this).closest("td");  

        $.ajax({  
            url: "modules/update_order.php",  
            method: "POST",  
            data: { order_id: orderId, order_status: newStatus },  
            dataType: "json",  
            success: function(data) {  
                if (data.success) {  
                    updateButtonUI(buttonContainer, newStatus);  
                } else {  
                    alert(data.message);  
                }  
            },  
            error: function(xhr, status, error) {  
                console.error("Lỗi:", error);  
                alert("Lỗi khi cập nhật trạng thái đơn hàng!"); // Thông báo lỗi chung chung hơn  
            }  
        });  
    });  

    function updateButtonUI(buttonContainer, newStatus) {  
        // Cách tốt hơn: Chỉ thay thế các nút, không phải toàn bộ nội dung của ô  
        let updateButtons = buttonContainer.find(".update-status");  
        updateButtons.remove(); // Xóa các nút hiện tại  

        let newButton = '';  
        if (newStatus === "processing") {  
            newButton = `<button class="update-status" data-status="shipped">🚚 Giao hàng</button>`;  
        } else if (newStatus === "shipped") {  
            newButton = `<button class="update-status" data-status="completed">✅ Hoàn thành</button>`; 
         } else if (newStatus === "completed") {  
         newContent = `<span class="order-status-completed">✅ Đã hoàn thành</span>`; // Thêm nhãn  
    } 
        buttonContainer.append(newButton); // Thêm nút mới  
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
        <h2>Quản lý đơn hàng</h2>  
        <?php if (isset($_SESSION['success'])) {  
            echo "<p class='success'>" . $_SESSION['success'] . "</p>";  
            unset($_SESSION['success']);  
        } ?>  
        <?php if (isset($_SESSION['error'])) {  
            echo "<p class='error'>" . $_SESSION['error'] . "</p>";  
            unset($_SESSION['error']);  
        } ?>  

        <table border="1">  
            <thead>  
                <tr>  
                    <th>ID</th>  
                    <th>Khách hàng</th>  
                    <th>SĐT</th>  
                    <th>Địa chỉ</th>  
                    <th>Tổng tiền</th>  
                    <th>Trạng thái</th>  
                    <th>Ngày đặt</th>  
                    <th>Hành động</th>  
                </tr>  
            </thead>  
            <tbody>  
                <?php while ($order = mysqli_fetch_assoc($result_orders)) : ?>  
                    <tr>  
                        <td><?php echo 'ĐH' . $order['order_id']; ?></td>  
                        <td><?php echo htmlspecialchars($order['fullname']); ?></td>  
                        <td><?php echo htmlspecialchars($order['phone']); ?></td>  
                        <td><?php echo htmlspecialchars($order['address']); ?></td>  
                        <td><?php echo number_format($order['final_total'], 0, ',', '.'); ?> VND</td>  
                        <td>  
                            <input type="hidden" class="order-id" name="order_id" value="<?php echo $order['order_id']; ?>">  

                            <?php if ($order['order_status'] == 'pending') : ?>  
    <button class="update-status" data-status="processing">✔️ Xác nhận</button>  
    <button class="update-status" data-status="canceled">❌ Hủy</button>  
<?php elseif ($order['order_status'] == 'processing') : ?>  
    <button class="update-status" data-status="shipped">🚚 Giao hàng</button>  
<?php elseif ($order['order_status'] == 'shipped') : ?>  
    <button class="update-status" data-status="completed">✅ Hoàn thành</button>  
<?php elseif ($order['order_status'] == 'completed') : ?>  
    <span class="order-status-completed">✅ Đã hoàn thành</span>  
<?php elseif ($order['order_status'] == 'canceled') : ?>  
    <span class="order-status-canceled">❌ Đã hủy đơn hàng</span>  
<?php endif; ?>
                        </td>  
                        <td><?php echo date('d-m-Y', strtotime($order['created_at'])); ?></td> 
                        <td>  
                            <input type="hidden" class="order-id" value="<?php echo $order['order_id']; ?>">  
                            <button class="view-order" data-order-id="<?php echo $order['order_id']; ?>">🔍 Xem</button>  
                            <button class="delete-order">🗑️ Xóa</button>  
                        </td>  
                    </tr>  
                    
                <?php endwhile; ?>  
            </tbody>  

        </table>  
        <div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?php echo ($page - 1); ?>">⬅️ Trang trước</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>  
    <a href="modules/orders.php?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>">  
        <?php echo $i; ?>  
    </a>  
<?php endfor; ?> 

    <?php if ($page < $total_pages): ?>
        <a href="?page=<?php echo ($page + 1); ?>">Trang sau ➡️</a>
    <?php endif; ?>
</div>
        
    </div> <!-- ĐÃ THÊM THẺ ĐÓNG DIV -->  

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

    // Map trạng thái tiếng Anh sang tiếng Việt  
    const statusLabels = {  
        'pending': '🕒 Chờ xác nhận',  
        'processing': '🔄 Đang xử lý',  
        'shipped': '🚚 Đang giao hàng',  
        'completed': '✅ Đã hoàn thành',  
        'canceled': '❌ Đã hủy'  
    };  

    let formattedTotal = Number(order.final_total).toLocaleString('vi-VN') + ' VND';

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

</body>
</html>
   
          
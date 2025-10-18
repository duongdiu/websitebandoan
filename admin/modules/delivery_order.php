<?php  
session_start();
include '../../config.php';

// --- Đồng bộ orders đang processing hoặc shipped vào delivery_order ---
$sync_orders = $conn->query("
    SELECT o.order_id, o.fullname, o.phone, o.address, o.final_total, o.order_status
    FROM orders o
    LEFT JOIN delivery_order d ON o.order_id = d.order_id
    WHERE o.order_status IN ('processing', 'shipped') AND d.order_id IS NULL
");

while ($order = $sync_orders->fetch_assoc()) {
    $order_id = (int)$order['order_id'];
    $fullname = $conn->real_escape_string($order['fullname']);
    $phone    = $conn->real_escape_string($order['phone']);
    $address  = $conn->real_escape_string($order['address']);
    $total    = (int)$order['final_total'];
    $status   = 'delivering'; // mapping tất cả sang delivering trong delivery_order

    $conn->query("
        INSERT INTO delivery_order (order_id, fullname, phone, address, total_price, status, created_at)
        VALUES ($order_id, '$fullname', '$phone', '$address', $total, '$status', NOW())
    ");
}

// --- Xử lý phân trang ---
$limit = 5; 
$page_delivering = isset($_GET['page_delivering']) ? (int)$_GET['page_delivering'] : 1;
$page_delivered  = isset($_GET['page_delivered']) ? (int)$_GET['page_delivered'] : 1;

$offset_delivering = ($page_delivering - 1) * $limit;
$offset_delivered  = ($page_delivered - 1) * $limit;

// Đơn đang giao
$total_delivering = $conn->query("SELECT COUNT(*) as total FROM delivery_order WHERE status = 'delivering'")->fetch_assoc()['total'];
$result_delivering = $conn->query("
    SELECT d.*, s.name as shipper_name, s.phone as shipper_phone
    FROM delivery_order d
    LEFT JOIN shippers s ON d.shipper_id = s.id
    WHERE d.status = 'delivering'
    ORDER BY d.id DESC
    LIMIT $limit OFFSET $offset_delivering
");

// Đơn đã giao
$total_delivered = $conn->query("SELECT COUNT(*) as total FROM delivery_order WHERE status = 'delivered'")->fetch_assoc()['total'];
$result_delivered = $conn->query("
    SELECT d.*, s.name as shipper_name, s.phone as shipper_phone
    FROM delivery_order d
    LEFT JOIN shippers s ON d.shipper_id = s.id
    WHERE d.status = 'delivered'
    ORDER BY d.id DESC
    LIMIT $limit OFFSET $offset_delivered
");

// Shipper
$shippers_query = "SELECT * FROM shippers WHERE status = 'active'";
$shippers_result = $conn->query($shippers_query);
$shippers = [];
while ($shipper = $shippers_result->fetch_assoc()) {
    $shippers[] = $shipper;
}

// Hàm render phân trang
function renderPagination($total, $limit, $currentPage, $paramName) {
    $pages = ceil($total / $limit);
    if ($pages <= 1) return '';
    $html = '<div class="pagination">';
    for ($i = 1; $i <= $pages; $i++) {
        $active = ($i == $currentPage) ? 'active' : '';
        $html .= "<a class='$active' href='?{$paramName}=$i'>$i</a>";
    }
    $html .= '</div>';
    return $html;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giao hàng</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 20px; }
        h2 { text-align: center; color: #343a40; margin-bottom: 20px; font-weight: bold; }
        table { width: 95%; margin: 20px auto; border-collapse: collapse; background: #fff; border: 1px solid #000; border-radius: 10px; overflow: hidden; }
        th, td { padding: 10px; border: 1px solid #000; text-align: left; }
        th { background: #db4f1c; color: #fff; }
        tr:hover { background: #f1f1f1; }

        .btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; color: #fff; }
        .btn-assign { background: #007bff; }
        .btn-assign:hover { background: #0056b3; }
        .btn-complete { background: #28a745; }
        .btn-complete:hover { background: #218838; }

        .status { font-weight: bold; }
        .status.delivering { color: #2196f3; }
        .status.delivered { color: #4caf50; }

        .pagination { margin: 15px auto; text-align: center; justify-content: center;}
        .pagination a { display: inline-block; margin: 0 5px; padding: 6px 12px; border: 1px solid #000; border-radius: 5px; text-decoration: none; color: #000; background: #fff; }
        .pagination a.active { background: #db4f1c; color: #fff; border-color: #db4f1c; }
        .pagination a:hover { background: #f1f1f1; }
    </style>
</head>
<body>

<h2>🚚 DANH SÁCH ĐƠN HÀNG CẦN GIAO</h2>
<table>
    <tr>
        <th>Mã đơn</th><th>Khách hàng</th><th>Điện thoại</th><th>Địa chỉ</th>
        <th>Tổng tiền</th><th>Trạng thái</th><th>Shipper</th><th>Hành động</th>
    </tr>
    <?php while ($row = $result_delivering->fetch_assoc()) { ?>
    <tr id="order_<?php echo $row['order_id']; ?>">
        <td>ĐH<?php echo $row['order_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo number_format($row['total_price'], 0, ',', '.'); ?> đ</td>
        <td class="status delivering">Đang giao</td>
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
                    <button type="button" class="btn btn-assign" onclick="assignShipper(<?php echo $row['order_id']; ?>)">Gán</button>
                </form>
            <?php } ?>
        </td>
        <td>
            <button class="btn btn-complete" onclick="completeOrder(<?php echo $row['order_id']; ?>)">Hoàn tất</button>
        </td>
    </tr>
    <?php } ?>
</table>
<?php echo renderPagination($total_delivering, $limit, $page_delivering, 'page_delivering'); ?>

<h2>✅ DANH SÁCH ĐƠN HÀNG ĐÃ GIAO</h2>
<table>
    <tr>
        <th>Mã đơn</th><th>Khách hàng</th><th>Điện thoại</th><th>Địa chỉ</th>
        <th>Tổng tiền</th><th>Trạng thái</th><th>Shipper</th><th>Ngày giao</th>
    </tr>
    <?php while ($row = $result_delivered->fetch_assoc()) { ?>
    <tr>
        <td>ĐH<?php echo $row['order_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo number_format($row['total_price'], 0, ',', '.'); ?> đ</td>
        <td class="status delivered">Hoàn thành</td>
        <td><?php echo $row['shipper_name'] . " (" . $row['shipper_phone'] . ")"; ?></td>
        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
    </tr>
    <?php } ?>
</table>
<?php echo renderPagination($total_delivered, $limit, $page_delivered, 'page_delivered'); ?>

<script>
function assignShipper(orderId) {
    let formData = $("#assignShipperForm_" + orderId).serialize();
    $.post("modules/assign_shipper.php", formData, function(response) {
        // Lấy thông tin shipper đã chọn
        let shipperText = $("#assignShipperForm_" + orderId + " select option:selected").text();
        // Thay form bằng tên shipper
        $("#assignShipperForm_" + orderId).parent().html('<span id="shipper_' + orderId + '">' + shipperText + '</span>');
        alert("Gán shipper thành công!");
    }).fail(function() {
        alert("Lỗi khi gán shipper!");
    });
}

function completeOrder(orderId) {
    $.post("modules/update_delivery_status.php", { order_id: orderId, complete: true }, function(response) {
        // Cập nhật trạng thái trực tiếp
        let row = $("#order_" + orderId);
        row.find(".status").removeClass("delivering").addClass("delivered").text("Hoàn tất");
        row.find(".btn-complete").remove(); // ẩn nút hoàn tất
        alert("Đã hoàn tất đơn hàng!");
    }).fail(function() {
        alert("Lỗi khi cập nhật trạng thái!");
    });
}
</script>

</body>
</html>

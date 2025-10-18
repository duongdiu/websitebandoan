<?php
session_start();
include 'config.php'; // Kết nối database
include 'header.php';

// Kiểm tra nếu khách hàng chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Xác định trang hiện tại (mặc định là trang 1)
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 5; // Số đơn hàng mỗi trang
$offset = ($page - 1) * $limit;

// Lấy tổng số đơn hàng để tính số trang
$total_sql = "SELECT COUNT(*) AS total FROM orders WHERE user_id = '$user_id'";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_orders = $total_row['total'];
$total_pages = ceil($total_orders / $limit);

// Lấy danh sách đơn hàng với phân trang
$sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <title>Đơn hàng của tôi</title>
    <style>
    .container {
        width: 80%;
        margin: 80px auto;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    table th, table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: center;
    }

    table th {
        background: #ff6600;
        color: white;
    }

    table tr:nth-child(even) {
        background: #f2f2f2;
    }

    table tr:hover {
        background: #f9c2a0;
    }

    .status {
         display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 0.9rem;
    color: #fff;
    min-width: 110px;
    text-align: center;
    }
    
/* Background riêng cho từng status */
.status.waiting {
    background-color: #6c757d; /* xám */
    color: #fff;
}

.status.pending {
    background-color: #ffcc00; /* vàng */
    color: #fff;
}

.status.processing {
    background-color: #007bff; /* xanh dương */
    color: #fff;
}

.status.shipped {
    background-color: #17a2b8; /* xanh ngọc */
    color: #fff;
}

.status.completed {
    background-color: #28a745; /* xanh lá */
    color: #fff;
}

.status.canceled {
    background-color: #dc3545; /* đỏ */
    color: #fff;
}

/* ===== thêm mới cho thanh toán ===== */
.status.pending-payment {
    background-color: #fd7e14; /* cam */
    color: #fff;
}

.status.paid {
    background-color: #20c997; /* xanh ngọc đậm hơn */
    color: #fff;
}

.status.failed {
    background-color: #6f42c1; /* tím đậm */
    color: #fff;
}

    .pagination-btn {
    display: inline-block;
    padding: 8px 12px;
    margin: 5px;
    text-decoration: none;
    color: white;
    background-color: #ff6600;
    border-radius: 4px;
}

.pagination-btn:hover {
    background-color: #ff4500;
}

.pagination-btn.active {
    background-color: #333;
}
.btn-detail {
    display: inline-block;
    padding: 6px 14px;
    background-color: #17a2b8;  /* xanh biển */
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-detail:hover {
    background-color: #138496;  /* xanh đậm khi hover */
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.status-pending-payment { color: orange; font-weight: bold; }
.status-paid { color: green; font-weight: bold; }
.status-failed { color: red; font-weight: bold; }

    </style>
</head>
<body>

<div class="container">
    <h2>Đơn hàng của tôi</h2>

    <?php if (empty($orders)): ?>
        <p style="text-align: center;">Chưa có đơn hàng nào.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo 'DH' . $order['order_id']; ?></td>
                    <td><?php echo date('d-m-Y H:i:s', strtotime($order['created_at'])); ?></td>
                    <td><?php echo number_format($order['final_total'], 0, ',', '.'); ?> VNĐ</td>
                    <td>
                        <span class="status <?php echo strtolower($order['order_status']); ?>">
                           <?php  
$status = strtolower($order['order_status']);
$class = 'status'; // class chung cho badge
$text = '';

switch ($status) {
    case 'waiting':
        $text = "⏳ Chờ xử lý";
        $class .= ' status-waiting';
        break;
    case 'pending':
        $text = "✅ Đã xác nhận";
        $class .= ' status-pending';
        break;
    case 'processing':
        $text = "🔄 Đang xử lý";
        $class .= ' status-processing';
        break;
    case 'shipped':
        $text = "🚚 Đang giao";
        $class .= ' status-shipped';
        break;
    case 'completed':
        $text = "✔️ Hoàn thành";
        $class .= ' status-completed';
        break;
    case 'canceled':
        $text = "❌ Đã hủy";
        $class .= ' status-canceled';
        break;

    // ==== mới thêm cho thanh toán ====
    case 'pending_payment':
        $text = "💳 Chờ thanh toán";
        $class .= ' status-pending-payment';
        break;
    case 'paid':
        $text = "💰 Đã thanh toán";
        $class .= ' status-paid';
        break;
    case 'failed':
        $text = "⚠️ Thanh toán thất bại";
        $class .= ' status-failed';
        break;

    default:
        $text = ucfirst($order['order_status']);
}

echo '<span class="' . $class . '">' . $text . '</span>';
?>

                        </span>
                    </td>
                    <td>
    <a href="order_detail.php?order_id=<?= $order['order_id'] ?>" class="btn-detail">
        🔍 Xem chi tiết
    </a>
</td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <?php if ($total_pages > 1): ?>
    <div style="text-align: center; margin-top: 20px;">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo ($page - 1); ?>" class="pagination-btn">← Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="pagination-btn <?php echo ($i == $page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo ($page + 1); ?>" class="pagination-btn">Sau →</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
</div>

</body>
</html>

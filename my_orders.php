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
    <link rel="stylesheet" href="style.css">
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
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 5px;
        display: inline-block;
    }

    .status.pending {
        background-color: #ffcc00;
        color: #000;
    }

    .status.processing {
        background-color: #007bff;
        color: #fff;
    }

    .status.shipped {
        background-color: #17a2b8;
        color: #fff;
    }

    .status.completed {
        background-color: #28a745;
        color: #fff;
    }

    .status.canceled {
        background-color: #dc3545;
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
                                switch ($status) {
                                    case 'pending':
                                        echo "⏳ Chờ xác nhận";
                                        break;
                                    case 'processing':
                                        echo "🔄 Đang xử lý";
                                        break;
                                    case 'shipped':
                                        echo "🚚 Đang giao";
                                        break;
                                    case 'completed':
                                        echo "✅ Hoàn thành";
                                        break;
                                    case 'canceled':
                                        echo "❌ Đã hủy";
                                        break;
                                    default:
                                        echo ucfirst($order['order_status']);
                                }
                            ?>
                        </span>
                    </td>
                    <td>
                        <a href="order_detail.php?order_id=<?php echo $order['order_id']; ?>">Xem chi tiết</a>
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

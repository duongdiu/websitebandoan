<?php  
require_once '../../config.php';
include '../check_admin.php';
// ===== Kiểm tra ID khách hàng hợp lệ =====
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID khách hàng không hợp lệ.</div>";
    exit;
}

$user_id = intval($_GET['id']);

// ===== Lấy thông tin khách hàng =====
$sqlUser = "SELECT * FROM users WHERE user_id = $user_id AND role = 'customer'";
$resultUser = mysqli_query($conn, $sqlUser);

if (!$resultUser) {
    die("<div class='alert alert-danger'>Lỗi SQL khi lấy thông tin khách hàng: " . mysqli_error($conn) . "</div>");
}

$user = mysqli_fetch_assoc($resultUser);

if (!$user) {
    echo "<div class='alert alert-danger'>Không tìm thấy khách hàng.</div>";
    exit;
}

// ===== PHÂN TRANG =====
$limit = 5; // Số đơn hàng trên mỗi trang
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Lấy tổng số đơn hàng để tính số trang
$sqlCount = "SELECT COUNT(*) AS total_orders FROM orders WHERE user_id = $user_id";
$resultCount = mysqli_query($conn, $sqlCount);
$totalOrders = mysqli_fetch_assoc($resultCount)['total_orders'];
$totalPages = ceil($totalOrders / $limit);

// ===== Lấy danh sách đơn hàng có phân trang =====
$sqlOrders = "
    SELECT order_id, final_total, order_status, created_at 
    FROM orders 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC 
    LIMIT $limit OFFSET $offset
";
$resultOrders = mysqli_query($conn, $sqlOrders);

if (!$resultOrders) {
    die("<div class='alert alert-danger'>Lỗi SQL khi lấy danh sách đơn hàng: " . mysqli_error($conn) . "</div>");
}

// ===== Tính tổng tiền đã chi tiêu =====
$sqlTotal = "SELECT SUM(final_total) AS total_spent FROM orders WHERE user_id = $user_id";
$resultTotal = mysqli_query($conn, $sqlTotal);
$totalSpentData = mysqli_fetch_assoc($resultTotal);
$totalSpent = $totalSpentData['total_spent'] ?? 0;
?>

<div class="container mt-4">
    <!-- Thông tin khách hàng -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Thông tin khách hàng</h5>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item"><strong>Mã KH:</strong> KH<?php echo htmlspecialchars($user['user_id']); ?></li>
                <li class="list-group-item"><strong>Họ và tên:</strong> <?php echo htmlspecialchars($user['name']); ?></li>
                <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
                <li class="list-group-item"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($user['phone']); ?></li>
                <li class="list-group-item"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($user['address']); ?></li>
                <li class="list-group-item"><strong>Loại thành viên:</strong> 
                    <?php 
                        echo ($user['membership'] === 'vip') ? '<span class="badge bg-warning text-dark">VIP</span>' : 
                             (($user['membership'] === 'premium') ? '<span class="badge bg-info text-dark">Premium</span>' : '<span class="badge bg-secondary">Thường</span>');
                    ?>
                </li>
                <li class="list-group-item"><strong>Trạng thái:</strong> 
                    <?php echo ($user['status'] === 'active') 
                        ? '<span class="badge bg-success">Hoạt động</span>' 
                        : '<span class="badge bg-danger">Vô hiệu hóa</span>'; ?>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tổng chi tiêu -->
    <div class="alert alert-success">
        <strong>Tổng chi tiêu:</strong> <?php echo number_format($totalSpent, 0, ',', '.'); ?> VND
    </div>

    <!-- Danh sách đơn hàng -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Danh sách đơn hàng</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Mã đơn</th>
                            <th class="text-center">Ngày đặt</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-end">Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if (mysqli_num_rows($resultOrders) > 0) {
                        while ($order = mysqli_fetch_assoc($resultOrders)) { ?>
                            <tr>
                                <td class="text-center">DH<?php echo htmlspecialchars($order['order_id']); ?></td>
                                <td class="text-center"><?php echo date('d-m-Y H:i', strtotime($order['created_at'])); ?></td>
                                <td class="text-center">
                                    <?php 
                                        $statusClass = [
                                            'pending' => 'badge bg-warning text-dark',
                                            'processing' => 'badge bg-info text-dark',
                                            'completed' => 'badge bg-success',
                                            'cancelled' => 'badge bg-danger'
                                        ];
                                        $class = $statusClass[strtolower($order['order_status'])] ?? 'badge bg-secondary';
                                        echo "<span class='$class'>".ucfirst(htmlspecialchars($order['order_status']))."</span>";
                                    ?>
                                </td>
                                <td class="text-end"><?php echo number_format($order['final_total'], 0, ',', '.'); ?> VND</td>
                            </tr>
                        <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Khách hàng chưa có đơn hàng nào.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PHÂN TRANG -->
        <?php if ($totalPages > 1): ?>
            <div class="card-footer">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <!-- Nút Previous -->
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?id=<?php echo $user_id; ?>&page=<?php echo $page - 1; ?>" aria-label="Previous">
                                &laquo;
                            </a>
                        </li>

                        <!-- Số trang -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?id=<?php echo $user_id; ?>&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <!-- Nút Next -->
                        <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?id=<?php echo $user_id; ?>&page=<?php echo $page + 1; ?>" aria-label="Next">
                                &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

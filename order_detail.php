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

// Kiểm tra nếu có order_id truyền vào
if (!isset($_GET['order_id'])) {
    die("Lỗi: Không có mã đơn hàng.");
}

$order_id = intval($_GET['order_id']);

// Lấy thông tin đơn hàng
$sql_order = "SELECT * FROM orders WHERE order_id = '$order_id' AND user_id = '$user_id'";
$result_order = mysqli_query($conn, $sql_order);
$order = mysqli_fetch_assoc($result_order);

if (!$order) {
    die("Lỗi: Không tìm thấy đơn hàng.");
}
// ====== Xử lý hủy đơn ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    if ($order['order_status'] !== 'waiting') {
        echo "<script>alert('Chỉ có thể hủy đơn ở trạng thái chờ xử lý!');</script>";
    } else {
        mysqli_begin_transaction($conn);
        try {
            // Cập nhật trạng thái đơn hàng
            $sql_cancel = "UPDATE orders SET order_status = 'canceled' WHERE order_id = $order_id AND user_id = $user_id";
            if (!mysqli_query($conn, $sql_cancel)) {
                throw new Exception("Lỗi khi cập nhật đơn hàng: " . mysqli_error($conn));
            }

            // Cộng lại số lượng món ăn
            $sql_items = "SELECT food_id, quantity FROM order_items WHERE order_id = $order_id";
            $result_items = mysqli_query($conn, $sql_items);

            while ($item = mysqli_fetch_assoc($result_items)) {
                $food_id = intval($item['food_id']);
                $qty = intval($item['quantity']);

                $sql_update_stock = "UPDATE foods SET so_luong = so_luong + $qty WHERE food_id = $food_id";
                if (!mysqli_query($conn, $sql_update_stock)) {
                    throw new Exception("Lỗi khi cập nhật tồn kho: " . mysqli_error($conn));
                }
            }

            mysqli_commit($conn);

            echo "<script>alert('Đơn hàng đã được hủy thành công!'); 
                  window.location.href='my_orders.php';</script>";
            exit();

        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>alert('Lỗi khi hủy đơn: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}


// Lấy danh sách món ăn trong đơn hàng kèm review
$sql_items = "
    SELECT oi.food_id, oi.quantity, oi.price, (oi.quantity * oi.price) AS subtotal,
           f.name, f.image,
           r.rating, r.comment
    FROM order_items oi
    JOIN foods f ON oi.food_id = f.food_id
    LEFT JOIN reviews r 
           ON r.order_id = oi.order_id 
          AND r.food_id = oi.food_id 
          AND r.user_id = '".mysqli_real_escape_string($conn, $user_id)."'
    WHERE oi.order_id = '".mysqli_real_escape_string($conn, $order_id)."'
";
$result_items = mysqli_query($conn, $sql_items);
$order_items = mysqli_fetch_all($result_items, MYSQLI_ASSOC);

// Xử lý khi khách hàng gửi đánh giá
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    foreach ($_POST['rating'] as $food_id => $rating) {
        $comment = mysqli_real_escape_string($conn, $_POST['comment'][$food_id] ?? '');
        $food_id = intval($food_id);
        $rating = intval($rating);

        // Kiểm tra xem đã tồn tại review chưa
        $sql_check = "SELECT id FROM reviews WHERE order_id='$order_id' AND user_id='$user_id' AND food_id='$food_id'";
        $result_check = mysqli_query($conn, $sql_check);

        if (mysqli_num_rows($result_check) > 0) {
            // update
            $sql_update = "UPDATE reviews SET rating='$rating', comment='$comment'
                           WHERE order_id='$order_id' AND user_id='$user_id' AND food_id='$food_id'";
            mysqli_query($conn, $sql_update);
        } else {
            // insert
            $sql_insert = "INSERT INTO reviews (order_id, user_id, food_id, rating, comment, created_at)
                           VALUES ('$order_id', '$user_id', '$food_id', '$rating', '$comment', NOW())";
            mysqli_query($conn, $sql_insert);
        }
    }
    $message = "Đã lưu đánh giá cho các món ăn!";
}

// Xóa toàn bộ đánh giá cho đơn hàng này
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review'])) {
    $sql = "DELETE FROM reviews WHERE order_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    if ($stmt->execute()) {
        echo "<script>alert('Đã xóa tất cả đánh giá cho đơn này!'); window.location.href='order_detail.php?order_id=$order_id';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa đánh giá!');</script>";
    }
}

?>
<?php
$payment_text = '';
switch (strtolower($order['payment_method'])) {
    case 'cod':
        $payment_text = 'Thanh toán tiền mặt';
        break;
    case 'vnpay':
        $payment_text = 'Thanh toán qua VNPay';
        break;
         case 'zalopay':
        $payment_text = 'Thanh toán ZaloPay';
        break;
    default:
        $payment_text = strtoupper($order['payment_method']); // fallback
        break;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* Định dạng chung */


.container {
    max-width: 800px;
    margin: 30px auto;
    padding: 20px;
    background: white;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

/* Tiêu đề */
h2 {
    color: #ff6600;
    justify-content: center;
    align-items: center;
    text-align: center;
}


/* Thông tin đơn hàng */
/* Container chứa thông tin đơn hàng */
.order-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px; /* Khoảng cách giữa các dòng */
}

/* Mỗi dòng thông tin */
.order-info p {
    display: flex;
    align-items: center;
    gap: 8px; /* Khoảng cách giữa icon và nội dung */
    font-size: 16px;
    color: #555;
    margin: 5px 0;
}

/* Biểu tượng */
.order-info p i {
    font-size: 18px;
}
/* Trạng thái đơn hàng */
.status {
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
}

.status.pending { background: #f39c12; }  /* Đang chờ */
.status.processing { background: #3498db; }  /* Đang xử lý */
.status.completed { background: #2ecc71; }  /* Hoàn thành */
.status.cancelled { background: #e74c3c; }  /* Đã hủy */

/* Bảng danh sách món ăn */
.order-table {
    width: 100%; /* bám theo container */
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 15px;
    text-align: center;
}

.order-table th, .order-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.order-table th {
    background: #ff6600;
    color: white;
    font-size: 16px;
}

.order-table tr:nth-child(even) {
    background: #f2f2f2;
}

.order-table tr:hover {
    background: #ffdab9;
}

/* Hình ảnh món ăn */
.food-img {
    width: 80px;
    border-radius: 8px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
}

/* Định dạng giá tiền */
.price {
    font-weight: bold;
    color: #ff6600;
}

/* Nút quay lại */
.back-btn {
    display: inline-block;
    text-decoration: none;
    padding: 10px 15px;
    background: #ff6600;
    color: white;
    border-radius: 5px;
    margin-top: 20px;
    transition: 0.3s;
}

.back-btn:hover {
    background: #e65c00;
}
/* Màu sắc cho trạng thái đơn hàng */
.status {
    font-weight: bold;
    padding: 5px 12px;
    border-radius: 5px;
    display: inline-block;
    color: white;
    text-transform: uppercase;
}

/* Màu nền tương ứng với từng trạng thái */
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
form {
    margin-top: 15px;
    padding: 10px;
    background: #fff3e6;
    border-radius: 8px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
}

form label {
    font-weight: bold;
}

textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    resize: vertical;
}

button {
    background-color: #ff6600;
    color: white;
    padding: 8px 15px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    margin-top: 10px;
}

button:hover {
    background-color: #e65c00;
}
.container h3 {
    margin-top: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 15px;
}

.review-card {
    background: #fff8f0;
    border: 1px solid #ffd6a5;
    border-radius: 8px;    /* bo góc ít hơn */
    padding: 8px 10px;     /* bớt khoảng trống bên trong */
    margin-bottom: 10px;   /* các thẻ gần nhau hơn */
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.review-food {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.review-food img {
    width: 70px;
    height: 50px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #ddd;
}

.review-food h4 {
    margin: 0;
    font-size: 14px;
    color: #333;
}

.rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-start;
    margin-bottom: 10px;
}

.rating input { display: none; }

.rating label {
    font-size: 28px;
    color: #ccc;
    cursor: pointer;
    transition: color 0.3s;
    margin: 0 2px;
}

.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
    color: gold;
}

textarea {
     font-size: 13px;            /* chữ nhỏ hơn */
    padding: 6px;
}

.btn-submit {
    margin-top: 15px;
    background: #ff6600;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #e65c00;
}
.order-summary {
    margin-top: 10px;
    max-width: 280px;  /* giới hạn chiều rộng nhỏ */
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
     margin-left: auto;   /* ✅ Đẩy sang phải */
    margin-right: 0;   
}

.summary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: bold;
    color: #333;
    cursor: pointer;
    padding: 8px 12px;
    background: #f9f9f9;
}

.summary-header:hover {
    background: #f1f1f1;
}

.summary-details {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.3s ease;
    padding: 0 12px;
    background: #fffaf5;
    border-top: 1px solid #ffe0c2;
}

.summary-details.open {
    max-height: 300px; 
    padding: 8px 12px;
}

.summary-details p {
    display: flex;
    justify-content: space-between;
    margin: 6px 0;
    font-size: 13px;
    color: #444;
}

.final-total {
    color: #e65c00;
    font-size: 15px;
    font-weight: bold;
}
.order-progress {
    margin: 30px 0;
    padding: 0 20px;
}
.order-progress ul {
    display: flex;
    justify-content: space-between;
    list-style: none;
    padding: 0;
    position: relative;
}
.order-progress ul::before {
    content: "";
    position: absolute;
    top: 20px;
    left: 8%;
    right: 8%;
    height: 4px;
    background: #ddd;
    z-index: 0;
}
.order-progress li {
    text-align: center;
    position: relative;
    z-index: 1;
    flex: 1;
}
.order-progress li .icon {
    width: 50px;
    height: 50px;
    margin: 0 auto 8px;
    border-radius: 50%;
    background: #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 22px;  /* icon to rõ */
}
.order-progress li .label {
    font-size: 14px;
    color: #666;
}
.order-progress li.completed .icon,
.order-progress li.active .icon {
    background: #28a745;
}
.order-progress li.completed .label,
.order-progress li.active .label {
    color: #28a745;
    font-weight: bold;
}
.order-progress li.completed::after {
    content: "";
    position: absolute;
    top: 20px;
    left: 50%;
    width: 100%;
    height: 4px;
    background: #28a745;
    z-index: -1;
}


    </style>
</head>
<body>
<div class="container"> 
    <h2>Chi tiết đơn hàng #<?php echo $order['order_id']; ?></h2>

    <div class="order-info">
        <p><i class="fas fa-calendar-alt"></i> <strong>Ngày đặt hàng:</strong> <?php echo $order['created_at']; ?></p>

        <p><i class="fas fa-map-marker-alt"></i> <strong>Địa chỉ nhận hàng:</strong> 
            <?php echo htmlspecialchars($order['address']); ?>
        </p>

        <p><i class="fas fa-credit-card"></i> 
   <strong>Phương thức thanh toán:</strong> 
   <?php echo $payment_text; ?>
</p>
        <p><i class="fas fa-coins"></i> <strong>Tổng tiền:</strong> 
            <span class="price"><?php echo number_format($order['final_total'], 0, ',', '.'); ?> VNĐ</span>
        </p>
    </div>
<!-- Thanh trạng thái -->
<?php if ($order['order_status'] == 'canceled'): ?>
    <!-- Nếu đơn hàng đã hủy -->
    <div class="status canceled" style="margin:15px 0; font-size:16px; padding:10px; background:#dc3545; color:#fff; text-align:center; border-radius:6px;">
        ❌ Đơn hàng này đã bị hủy
    </div>

<?php elseif ($order['order_status'] == 'failed' && $order['payment_method'] != 'cod'): ?>
    <!-- Nếu thanh toán thất bại (chỉ với online) -->
    <div class="status failed" style="margin:15px 0; font-size:16px; padding:10px; background:#6f42c1; color:#fff; text-align:center; border-radius:6px;">
        ⚠️ Thanh toán thất bại
    </div>

<?php else: ?>
    <!-- Ngược lại thì hiện thanh tiến trình -->
    <div class="order-progress">
        <ul>
            <?php 
            // Tách flow theo phương thức thanh toán
            if ($order['payment_method'] == 'cod') {
                // COD flow
                $steps = [
                    'waiting'    => ['label' => 'Chờ xác nhận', 'icon' => 'fas fa-hourglass-start'],
                    'pending'    => ['label' => 'Đã xác nhận',  'icon' => 'fas fa-clipboard-check'],
                    'processing' => ['label' => 'Bếp đang nấu', 'icon' => 'fas fa-utensils'],
                    'shipped'    => ['label' => 'Đang giao hàng','icon' => 'fas fa-truck'],
                    'completed'  => ['label' => 'Hoàn thành',   'icon' => 'fas fa-check-circle']
                ];
            } else {
                // Online payment flow
                $steps = [
                    'pending_payment' => ['label' => 'Chờ thanh toán', 'icon' => 'fas fa-credit-card'],
                    'paid'            => ['label' => 'Đã thanh toán', 'icon' => 'fas fa-money-bill-wave'],
                    'pending'         => ['label' => 'Đã xác nhận',   'icon' => 'fas fa-clipboard-check'],
                    'processing'      => ['label' => 'Bếp đang nấu',  'icon' => 'fas fa-utensils'],
                    'shipped'         => ['label' => 'Đang giao hàng','icon' => 'fas fa-truck'],
                    'completed'       => ['label' => 'Hoàn thành',    'icon' => 'fas fa-check-circle']
                ];
            }

            $current_status = $order['order_status'];
            $found = false;

            foreach ($steps as $key => $step): ?>
                <li class="<?php 
                    if ($key == $current_status) {
                        echo 'active';
                        $found = true;
                    } elseif (!$found) {
                        echo 'completed';
                    }
                ?>">
                    <div class="icon"><i class="<?php echo $step['icon']; ?>"></i></div>
                    <div class="label"><?php echo $step['label']; ?></div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


    <h3>🥘 Danh sách món ăn</h3>
    <table class="order-table">
        <tr>
            <th>Hình ảnh</th>
            <th>Tên món</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Thành tiền</th>
        </tr>
        <?php foreach ($order_items as $item) : ?>
            <tr>
                <td><img src="images/<?php echo $item['image']; ?>" class="food-img"></td>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                <td class="price"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?> VNĐ</td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="order-summary">
        <?php if ($order['order_status'] == 'waiting'): ?>
    <form method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này không?');">
        <button type="submit" name="cancel_order" style="background-color:#dc3545; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
            ❌ Hủy đơn hàng
        </button>
    </form>
<?php endif; ?>

    <div class="summary-header" onclick="toggleSummary()">
        <span><strong>Thành tiền:</strong></span>
        <span class="final-total">
            <?php echo number_format($order['final_total'], 0, ',', '.'); ?> VNĐ
        </span>
        <span id="arrow">▼</span>
    </div>
    <div class="summary-details" id="summaryDetails">
        <p><span>Tổng tiền hàng:</span> <span><?php echo number_format($order['total_price'], 0, ',', '.'); ?> VNĐ</span></p>
        <p><span>Phí vận chuyển:</span> <span><?php echo number_format($order['shipping_fee'], 0, ',', '.'); ?> VNĐ</span></p>
        <p><span>Voucher của Shop:</span> <span>-<?php echo number_format($order['discount_amount'], 0, ',', '.'); ?> VNĐ</span></p>
    </div>
</div>
    <?php if ($order['order_status'] == 'completed'): ?>
<h3>⭐ Đánh giá món ăn trong đơn hàng</h3>

<form method="POST" id="review-form">
    <div class="reviews-list">
        <?php foreach ($order_items as $item): ?>
            <div class="review-card">
                <div class="review-food">
                    <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <div>
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p class="price"><?php echo number_format($item['price'],0,',','.'); ?> VNĐ</p>
                    </div>
                </div>

                <div class="rating">
                    <?php for ($i=5; $i>=1; $i--): ?>
                        <input type="radio" id="star<?php echo $i.'-'.$item['food_id']; ?>"
                               name="rating[<?php echo $item['food_id']; ?>]"
                               value="<?php echo $i; ?>"
                               <?php echo ($item['rating'] == $i) ? 'checked' : ''; ?>>
                        <label for="star<?php echo $i.'-'.$item['food_id']; ?>">★</label>
                    <?php endfor; ?>
                </div>

                <textarea name="comment[<?php echo $item['food_id']; ?>]"
                          rows="2"
                          maxlength="500"
                          placeholder="Nhập nhận xét của bạn..."><?php echo htmlspecialchars($item['comment'] ?? ''); ?></textarea>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="submit" name="submit_review" class="btn-submit">💾 Lưu đánh giá</button>
</form>
<?php endif; ?>
</div>
<script>
function toggleSummary() {
    const details = document.getElementById("summaryDetails");
    const arrow = document.getElementById("arrow");

    details.classList.toggle("open");
    arrow.textContent = details.classList.contains("open") ? "▲" : "▼";
}
</script>

<script>
function confirmDelete() {
    return confirm("Bạn có chắc chắn muốn xóa đánh giá này?");
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const commentInput = document.getElementById("comment");
    const charCount = document.getElementById("char-count");
    const ratingError = document.getElementById("rating-error");
    const commentError = document.getElementById("comment-error");

    commentInput.addEventListener("input", function () {
        let length = commentInput.value.length;
        charCount.textContent = length + "/500 ký tự";
        charCount.style.color = length > 500 ? "red" : "black";
    });

    document.querySelector("#review-form").addEventListener("submit", function (event) {
        let isValid = true;

        // Kiểm tra bắt buộc chọn số sao
        let ratingChecked = document.querySelector('input[name="rating"]:checked');
        if (!ratingChecked) {
            ratingError.textContent = "Vui lòng chọn số sao trước khi gửi đánh giá!";
            isValid = false;
        } else {
            ratingError.textContent = "";
        }

        // Kiểm tra nhận xét (tối thiểu 5 ký tự, tối đa 500 ký tự)
        let comment = commentInput.value.trim();
        if (comment.length < 5) {
            commentError.textContent = "Nhận xét phải có ít nhất 5 ký tự!";
            isValid = false;
        } else if (comment.length > 500) {
            commentError.textContent = "Nhận xét không được vượt quá 500 ký tự!";
            isValid = false;
        } else {
            commentError.textContent = "";
        }

        // Nếu không hợp lệ, ngăn gửi form
        if (!isValid) {
            event.preventDefault();
        }
    });
});
</script>
</div>

</body>
</html>

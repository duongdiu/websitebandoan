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

// Lấy thông tin đơn hàng từ bảng orders
$sql_order = "SELECT * FROM orders WHERE order_id = '$order_id' AND user_id = '$user_id'";
$result_order = mysqli_query($conn, $sql_order);
$order = mysqli_fetch_assoc($result_order);

if (!$order) {
    die("Lỗi: Không tìm thấy đơn hàng.");
}

// Lấy danh sách món ăn trong đơn hàng từ order_items
$sql_items = "SELECT oi.food_id, oi.quantity, oi.price, oi.subtotal, f.name, f.image 
              FROM order_items oi
              JOIN foods f ON oi.food_id = f.food_id
              WHERE oi.order_id = '$order_id'";
$result_items = mysqli_query($conn, $sql_items);
$order_items = mysqli_fetch_all($result_items, MYSQLI_ASSOC);
//Reviews
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Kiểm tra xem khách hàng đã đánh giá chưa
    $sql_check = "SELECT * FROM reviews WHERE order_id = '$order_id' AND user_id = '$user_id'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        // Cập nhật đánh giá nếu đã tồn tại
        $sql_update = "UPDATE reviews SET rating='$rating', comment='$comment' WHERE order_id='$order_id' AND user_id='$user_id'";
        mysqli_query($conn, $sql_update);
        $message = "Cập nhật đánh giá thành công!";
    } else {
        // Thêm mới đánh giá
        $sql_insert = "INSERT INTO reviews (order_id, user_id, rating, comment) VALUES ('$order_id', '$user_id', '$rating', '$comment')";
        mysqli_query($conn, $sql_insert);
        $message = "Đánh giá đã được gửi!";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review'])) {
    $order_id = $_POST['order_id'];

    // Xóa đánh giá khỏi database
    $sql = "DELETE FROM reviews WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Đã xóa đánh giá thành công!'); window.location.href='order_detail.php?order_id=$order_id';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa đánh giá!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Chi tiết đơn hàng</title>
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
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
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

    </style>
</head>
<body>

<div class="container">
    <h2>Chi tiết đơn hàng #<?php echo $order['order_id']; ?></h2>

    <div class="order-info">
    <p><i class="fas fa-calendar-alt"></i> <strong>Ngày đặt hàng:</strong> <?php echo $order['created_at']; ?></p>
    <p><i class="fas fa-rocket"></i> <strong>Trạng thái:</strong> 
    <span class="status <?php echo strtolower($order['order_status']); ?>">
        <?php 
            $status = $order['order_status'];
            if ($status == 'pending') {
                echo "⏳ Chờ xác nhận";
            } elseif ($status == 'processing') {
                echo "🔄 Đang xử lý";
            } elseif ($status == 'shipped') {
                echo "🚚 Đang giao";
            } elseif ($status == 'completed') {
                echo "✅ Hoàn thành";
            } elseif ($status == 'canceled') {
                echo "❌ Đã hủy";
            }
        ?>
    </span>
</p>
    <p><i class="fas fa-credit-card"></i> <strong>Phương thức thanh toán:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
    <p><i class="fas fa-coins"></i> <strong>Tổng tiền:</strong> 
    <span class="price"><?php echo number_format($order['final_total'], 0, ',', '.'); ?> VNĐ</span>
</p>

</div>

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
    <?php if ($order['order_status'] == 'completed'): ?>
    <h3>⭐ Đánh giá đơn hàng</h3>

    <?php
   // Lấy đánh giá của khách hàng (nếu có)
$sql_review = "SELECT * FROM reviews WHERE order_id = '".mysqli_real_escape_string($conn, $order_id)."' AND user_id = '".mysqli_real_escape_string($conn, $user_id)."'";
$result_review = mysqli_query($conn, $sql_review);
$review = mysqli_fetch_assoc($result_review);

// Nếu có đánh giá trước đó, lấy số sao đã chọn
$selected_rating = isset($review['rating']) ? (int)$review['rating'] : 0;
?>

<style>
    .rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
    }
    .rating input {
        display: none;
    }
    .rating label {
        font-size: 30px;
        cursor: pointer;
        color: #ccc;
        transition: color 0.3s;
    }
    .rating input:checked ~ label,
    .rating label:hover,
    .rating label:hover ~ label {
        color: gold;
    }
</style>

<form method="POST" id="review-form">
<label for="rating">Đánh giá:</label>
<div class="rating">
        <input type="radio" name="rating" value="5" id="star5" <?= ($selected_rating == 5) ? 'checked' : ''; ?> />
        <label for="star5">★</label>

        <input type="radio" name="rating" value="4" id="star4" <?= ($selected_rating == 4) ? 'checked' : ''; ?> />
        <label for="star4">★</label>

        <input type="radio" name="rating" value="3" id="star3" <?= ($selected_rating == 3) ? 'checked' : ''; ?> />
        <label for="star3">★</label>

        <input type="radio" name="rating" value="2" id="star2" <?= ($selected_rating == 2) ? 'checked' : ''; ?> />
        <label for="star2">★</label>

        <input type="radio" name="rating" value="1" id="star1" <?= ($selected_rating == 1) ? 'checked' : ''; ?> />
        <label for="star1">★</label>
    </div>
    <span id="rating-error" class="error-message" style="color: red;"></span>

    <br><br>
    <label for="comment">Nhận xét:</label><br>
    <textarea name="comment" id="comment" rows="3" maxlength="500" required><?php echo isset($review['comment']) ? htmlspecialchars($review['comment']) : ''; ?></textarea>
    <span id="comment-error" class="error-message"></span>
    <p id="char-count">0/500 ký tự</p>

    <br><br>
    <button type="submit" name="submit_review">Gửi đánh giá</button>
    <?php if ($review): ?>
        <form method="POST">
    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
    <button type="submit" name="delete_review" onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?');">
        🗑 Xóa đánh giá
    </button>
</form>
<?php endif; ?>
</form>
<?php 
if (isset($message)) {
    echo "<p style='color: green;'>$message</p>"; 
} 
?>
<?php endif; ?>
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

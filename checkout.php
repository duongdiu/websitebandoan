<?php 
session_start();
include 'config.php'; // Kết nối CSDL

// ====== Kiểm tra đăng nhập ======
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);

// ====== Lấy thông tin khách hàng ======
$sql = "SELECT * FROM users WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Lỗi: Không tìm thấy thông tin người dùng.");
}
// ====== Xử lý đặt ngay (bỏ qua giỏ hàng) ======
if (isset($_GET['id']) && isset($_GET['quantity'])) {
    $food_id = intval($_GET['id']);
    $quantity = max(1, intval($_GET['quantity']));

    $sql_food = "SELECT f.food_id, f.name, f.price, f.image, p.discount_percent
                 FROM foods f
                 LEFT JOIN promotion_foods pf ON f.food_id = pf.food_id
                 LEFT JOIN promotions p ON pf.promotion_id = p.id
                     AND p.status = 'active'
                     AND NOW() BETWEEN p.start_date AND p.end_date
                 WHERE f.food_id = $food_id
                 LIMIT 1";
    $result_food = mysqli_query($conn, $sql_food);
    $food = mysqli_fetch_assoc($result_food);

    if ($food) {
        $price = $food['price'];
        $discounted_price = $price;

        if (!empty($food['discount_percent']) && $food['discount_percent'] > 0) {
            $discounted_price = $price * (1 - $food['discount_percent'] / 100);
        }

        $food['quantity'] = $quantity;
        $food['final_price'] = $discounted_price;
        $food['subtotal'] = $discounted_price * $quantity;

        $cart_items[] = $food;
        $total_price = $food['subtotal'];
    }
}


// ====== Lấy sản phẩm từ giỏ hàng ======
$cart_items = [];
$total_price = 0;

// ====== Xử lý đặt ngay ======
if (isset($_GET['id']) && isset($_GET['quantity'])) {
    $food_id = intval($_GET['id']);
    $quantity = max(1, intval($_GET['quantity']));

    $sql_food = "SELECT f.food_id, f.name, f.price, f.image, p.discount_percent
                 FROM foods f
                 LEFT JOIN promotion_foods pf ON f.food_id = pf.food_id
                 LEFT JOIN promotions p ON pf.promotion_id = p.id
                     AND p.status = 'active'
                     AND NOW() BETWEEN p.start_date AND p.end_date
                 WHERE f.food_id = $food_id
                 LIMIT 1";
    $result_food = mysqli_query($conn, $sql_food);
    $food = mysqli_fetch_assoc($result_food);

    if ($food) {
    // Lấy số lượng tồn kho từ DB
    $stock_query = "SELECT so_luong FROM foods WHERE food_id = $food_id LIMIT 1";
    $stock_result = mysqli_query($conn, $stock_query);
    $stock = mysqli_fetch_assoc($stock_result);

    $so_luong = intval($stock['so_luong'] ?? 0);

    // ❌ Nếu vượt kho thì dừng luôn
    if ($quantity > $so_luong) {
        echo "<script>alert('⚠ Số lượng vượt quá tồn kho! Chỉ còn {$so_luong} món.'); window.history.back();</script>";
        exit();
    }

    // ✅ Tính giá
    $price = $food['price'];
    $discounted_price = $price;

    if (!empty($food['discount_percent']) && $food['discount_percent'] > 0) {
        $discounted_price = $price * (1 - $food['discount_percent'] / 100);
    }

    $food['quantity'] = $quantity;
    $food['final_price'] = $discounted_price;
    $food['subtotal'] = $discounted_price * $quantity;

    $cart_items[] = $food;
    $total_price = $food['subtotal'];
}

}
// ====== Ngược lại: lấy từ giỏ hàng ======
else {
    $selected_ids = $_SESSION['selected_items'] ?? [];
    $selected_ids = is_array($selected_ids) ? array_map('intval', $selected_ids) : [];

    if (!empty($selected_ids)) {
        $ids_str = implode(',', $selected_ids);

        $sql_cart = "SELECT c.food_id, c.quantity, f.name, f.price, f.image, p.discount_percent
                     FROM cart c
                     JOIN foods f ON c.food_id = f.food_id
                     LEFT JOIN promotion_foods pf ON c.food_id = pf.food_id
                     LEFT JOIN promotions p ON pf.promotion_id = p.id
                         AND p.status = 'active'
                         AND NOW() BETWEEN p.start_date AND p.end_date
                     WHERE c.user_id = $user_id AND c.food_id IN ($ids_str)";
        $result_cart = mysqli_query($conn, $sql_cart);

        while ($row = mysqli_fetch_assoc($result_cart)) {
            $price = $row['price'];
            $discounted_price = $price;

            if (!empty($row['discount_percent']) && $row['discount_percent'] > 0) {
                $discounted_price = $price * (1 - $row['discount_percent'] / 100);
            }

            $row['final_price'] = $discounted_price;
            $row['subtotal'] = $discounted_price * $row['quantity'];

            $cart_items[] = $row;
            $total_price += $row['subtotal'];
        }
    }
}

// ====== Xử lý đặt hàng ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {
    // ====== Lấy dữ liệu từ form ======
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $note = mysqli_real_escape_string($conn, $_POST['note'] ?? '');
    $voucher_code = mysqli_real_escape_string($conn, trim($_POST['voucher_code'] ?? ''));

    // Địa chỉ giao hàng
    $district = mysqli_real_escape_string($conn, $_POST['district'] ?? '');
    $ward = mysqli_real_escape_string($conn, $_POST['ward'] ?? '');
    $street_address = mysqli_real_escape_string($conn, $_POST['street_address'] ?? '');
    $full_address = trim("$street_address, $ward, $district");

    // Lấy phí ship từ form (client gửi lên)
    $shipping_fee = isset($_POST['shipping_fee']) ? floatval($_POST['shipping_fee']) : 0.0;

    // ====== Tính giảm giá từ voucher (server-side) ======
    $discount_amount = 0.0;
    if (!empty($voucher_code)) {
        $voucher_query = "
            SELECT discount_percent, min_order_amount
            FROM promotions
            WHERE code = '$voucher_code'
              AND status = 'active'
              AND apply_type = 'order'
              AND NOW() BETWEEN start_date AND end_date
            LIMIT 1
        ";
        $voucher_result = mysqli_query($conn, $voucher_query);

        if (!$voucher_result) {
            die("Lỗi truy vấn voucher: " . mysqli_error($conn));
        }

        $voucher = mysqli_fetch_assoc($voucher_result);
        if ($voucher) {
            $discount_percent = floatval($voucher['discount_percent']);
            $min_order = floatval($voucher['min_order_amount']);

            if ($total_price >= $min_order) {
                $discount_amount = ($total_price * $discount_percent) / 100;
            } else {
                echo "<script>alert('Mã giảm giá chỉ áp dụng cho đơn từ " . number_format($min_order, 0, ',', '.') . "₫!'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Mã giảm giá không hợp lệ hoặc đã hết hạn!'); window.history.back();</script>";
            exit();
        }
    }

    // ====== Tính tổng cuối cùng ======
    $final_total = max(0, $total_price - $discount_amount + $shipping_fee);

    // Debug để kiểm tra server nhận đúng chưa
  


   // ====== Lưu vào CSDL ====== 
mysqli_begin_transaction($conn);
try {
    // Xác định trạng thái ban đầu theo phương thức thanh toán
    if ($payment_method === "cod") {
        $status = "waiting"; // Chờ xử lý với COD
    } else {
        $status = "pending_payment"; // Online: chờ thanh toán thành công
    }

    // Lưu đơn hàng
    $order_query = "
    INSERT INTO orders 
        (user_id, fullname, phone, address, total_price, discount_amount, payment_method, order_status, created_at, final_total, shipping_fee, note)
    VALUES 
        ('$user_id', '$name', '$phone', '$full_address', $total_price, $discount_amount, '$payment_method', '$status', NOW(), $final_total, $shipping_fee, '$note')
";


    if (!mysqli_query($conn, $order_query)) {
        throw new Exception("Lỗi khi lưu đơn hàng: " . mysqli_error($conn) . " | Query: " . $order_query);
    }

    $order_id = mysqli_insert_id($conn);

    // Lưu chi tiết món ăn
    foreach ($cart_items as $item) {
        $food_id = intval($item['food_id']);
        $quantity = intval($item['quantity']);
        $price = floatval($item['final_price']);
        $subtotal = $quantity * $price;

        $order_item_query = "
            INSERT INTO order_items (order_id, food_id, quantity, price, subtotal)
            VALUES ('$order_id', '$food_id', '$quantity', '$price', '$subtotal')
        ";
        if (!mysqli_query($conn, $order_item_query)) {
            throw new Exception("Lỗi khi lưu chi tiết món ăn: " . mysqli_error($conn));
        }

        // ❌ Chỉ trừ kho ngay khi COD hoặc thanh toán online đã thành công
        if ($payment_method === "cod") {
            $update_stock_query = "
                UPDATE foods 
                SET so_luong = GREATEST(so_luong - $quantity, 0) 
                WHERE food_id = $food_id
            ";
            if (!mysqli_query($conn, $update_stock_query)) {
                throw new Exception("Lỗi khi cập nhật tồn kho: " . mysqli_error($conn));
            }
        }
    }

    // 🔔 Tạo thông báo cho admin
    $admin_msg = "📦 Có đơn hàng mới (#$order_id) từ khách hàng $name";
    $noti_query = $conn->prepare("INSERT INTO admin_notifications (order_id, message) VALUES (?, ?)");
    $noti_query->bind_param("is", $order_id, $admin_msg);
    $noti_query->execute();

    // Xóa sản phẩm đã đặt khỏi giỏ
    if (!empty($selected_ids)) {
        $ids_str = implode(",", $selected_ids);
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id AND food_id IN ($ids_str)");
    }
    unset($_SESSION['selected_items']);

    // Commit giao dịch
    mysqli_commit($conn);

    // Điều hướng theo phương thức thanh toán
    if ($payment_method === "cod") {
        header("Location: order_success.php?order_id=" . urlencode($order_id));
    } elseif ($payment_method === "vnpay") {
        header("Location: vnpay_payment.php?final_total=$final_total&order_id=$order_id");
    } elseif ($payment_method === "zalopay") {
        header("Location: zalopay_payment.php?final_total=$final_total&order_id=$order_id");
    }

    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Lỗi: " . $e->getMessage());
}
} 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <style>
body { 
  font-family: "Nunito", sans-serif;
  background: #f9fafb;
  color: #333;
}

.checkout-container {
  width: 90%;
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.checkout-container h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #2c3e50;
}

.checkout-form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
}

/* Cột trái và phải */
.user-info, .cart-items {
  background: #fdfdfd;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.user-info h3, .cart-items h3 {
  margin-bottom: 15px;
  color: #16a085;
  font-size: 1.2rem;
}
.user-info label, .cart-items label {
  display: block;
  margin-top: 10px;
  font-weight: 700; /* In đậm hơn */
  color: #222;      /* Cho màu chữ đậm rõ hơn */
}


.user-info input, 
.user-info select, 
.user-info textarea, 
.cart-items select, 
.cart-items input, 
.cart-items textarea {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  transition: border 0.3s;
}

.user-info input:focus,
.user-info select:focus,
.user-info textarea:focus,
.cart-items input:focus,
.cart-items select:focus,
.cart-items textarea:focus {
  border-color: #16a085;
}

/* Voucher */
.voucher-select {
  display: flex;
  gap: 10px;
  margin-top: 5px;
}

.voucher-select input {
  flex: 1;
}

.voucher-select button {
  background: #16a085;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 10px 15px;
  cursor: pointer;
  transition: 0.3s;
}

.voucher-select button:hover {
  background: #149174;
}

/* Giỏ hàng */
.cart-item {
  display: flex;
  gap: 10px;
  align-items: center;
  margin-bottom: 15px;
  border-bottom: 1px solid #eee;
  padding-bottom: 10px;
}

.cart-item img {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 10px;
}

.cart-item span {
  font-size: 0.95rem;
}

/* Tóm tắt giá */
.total-price, .discount-price, .shipping-fee, .final-price {
  display: flex;
  justify-content: space-between;
  margin: 6px 0;
  font-size: 0.95rem;
}

.final-price strong {
  color: #e74c3c;
  font-size: 1.1rem;
}

/* Nút đặt hàng */
button[type="submit"], .btn-submit {
  width: 100%;
  background: #e67e22;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 15px;
  font-size: 1rem;
  transition: 0.3s;
}

button[type="submit"]:hover, .btn-submit:hover {
  background: #d35400;
}

/* Modal Voucher */
.modal {
  display: none;
  position: fixed;
  z-index: 10;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.4);
}

.modal-content {
  background: #fff;
  width: 400px;
  max-width: 90%;
  margin: 10% auto;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
}

.modal-content .close {
  float: right;
  cursor: pointer;
  color: #555;
  font-size: 22px;
}

.modal-content h3 {
  margin-bottom: 15px;
  color: #16a085;
}

/* Responsive cho mobile */
@media (max-width: 768px) {
  .checkout-form {
    grid-template-columns: 1fr;
  }

  .checkout-container {
    padding: 20px;
  }
}

    </style>
</head>
<body>
    
    <div class="checkout-container">
        <h2>Thông tin đặt hàng</h2>
        <?php if (empty($cart_items)) : ?>
            <p class="empty-cart">Giỏ hàng của bạn đang trống!</p>
        <?php else : ?>
            <form method="POST" class="checkout-form">

            <div class="user-info">
            <label>Họ và tên:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                
                <label>Số điện thoại:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                
                
                <!-- Quận/Huyện -->  
            <label for="district">Quận/Huyện:</label>  
            <select id="district" name="district" required>  
  <option value="">--Chọn Quận--</option>  
  <?php  
  $districts = [
    'Ba Đình', 'Hoàn Kiếm', 'Hai Bà Trưng', 'Đống Đa',
    'Cầu Giấy', 'Thanh Xuân', 'Hoàng Mai', 'Long Biên',
    'Tây Hồ', 'Bắc Từ Liêm', 'Nam Từ Liêm'
  ];  
  foreach ($districts as $district) {  
      echo "<option value=\"{$district}\">{$district}</option>";  
  }  
  ?>  
</select>
            
            <!-- Phường/Xã -->  
            <label for="ward">Phường/Xã:</label>  
            <select id="ward" name="ward" required>  
                <option value="">--Chọn Phường/Xã--</option>  
            </select>  
            
            <!-- Địa chỉ cụ thể -->  
            <label for="street_address">Địa chỉ cụ thể:</label>  
            <input type="text" id="street_address" name="street_address" placeholder="Nhập địa chỉ (số nhà, tên đường)..." required>  
        </div>  
                <div class="cart-items">
                <label>Sản phẩm</label>
               <?php foreach ($cart_items as $item) : ?>
    <div class="cart-item">
        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
             alt="<?php echo htmlspecialchars($item['name']); ?>" 
             onerror="this.onerror=null; this.src='images/default.jpg';">

        <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>

        <?php if (!empty($item['discount_percent']) && $item['discount_percent'] > 0): ?>
            <span>
                <del><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫</del>
                <strong><?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫</strong>
            </span>
        <?php else: ?>
            <span><?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫</span>
        <?php endif; ?>
    </div>
<?php endforeach; ?>


                
                <label>Ghi chú:</label>
                <textarea name="note" placeholder="Nhập ghi chú nếu có..."></textarea>
                <!-- Ô nhập mã giảm giá -->
<label>Mã giảm giá:</label>
<div class="voucher-select">
  <input type="text" id="voucherCode" name="voucher_code" readonly placeholder="Chọn mã giảm giá">
  <button type="button" id="openVoucherModal">Chọn Voucher</button>
</div>

<!-- Popup hiển thị danh sách khuyến mãi -->
<div id="voucherModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Chọn mã giảm giá</h3>
        <ul id="voucherList"></ul>
    </div>
</div>
<!-- Các input ẩn -->
<input type="hidden" name="discount_amount" id="discountInput" value="0">
<input type="hidden" name="shipping_fee" id="shipping_fee_input" value="0">
<input type="hidden" name="total_price" id="totalPriceInput" value="<?php echo $total_price; ?>">
<input type="hidden" id="baseTotal" data-total="<?php echo $total_price; ?>">
<input type="hidden" name="final_total" id="finalTotalInput" value="0">

<div class="total-price">Tổng tiền: <span id="totalOrderValue"><?php echo number_format($total_price, 0, ',', '.'); ?>₫</span></div>
<!-- Hiển thị thông tin thanh toán -->
<div class="discount-price">
    Giảm giá voucher: <span id="discountAmount">0₫</span>
</div>
<div class="shipping-fee">
    Phí ship: <span id="shippingFee">0₫</span>
</div>
<div class="final-price">
    <strong>Thành tiền: <span id="finalTotal"><?php echo number_format($total_price, 0, ',', '.'); ?>₫</span></strong>
</div>


            <label>Phương thức thanh toán:</label>
<select name="payment_method" required>
<option value="" selected>-- Chọn phương thức thanh toán --</option>
    <option value="cod">Thanh toán khi nhận hàng</option>
<option value="vnpay">Chuyển khoản qua VNPAY</option>
<option value="zalopay">Thanh toán qua ZaloPay</option>

</select>
<button type="submit">Đặt hàng</button>
            </form>
        <?php endif; ?>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');

    form.addEventListener('submit', function (e) {
        // Lấy dữ liệu từ giao diện
        const shippingFee = parseFloat(document.getElementById('shippingFee').innerText.replace(/[^\d]/g, '')) || 0;
        const discountAmount = parseFloat(document.getElementById('discountAmount').innerText.replace(/[^\d]/g, '')) || 0;
        const finalTotal = parseFloat(document.getElementById('finalTotal').innerText.replace(/[^\d]/g, '')) || 0;

        // Cập nhật vào input hidden
        document.getElementById('shipping_fee_input').value = shippingFee;
        document.getElementById('discountInput').value = discountAmount;
        document.getElementById('finalTotalInput').value = finalTotal;

        console.log("=== DEBUG BEFORE SUBMIT ===");
        console.log({
            shippingFee: shippingFee,
            discountAmount: discountAmount,
            finalTotal: finalTotal
        });
    });
});
</script>

   <script>
document.getElementById("openVoucherModal").addEventListener("click", function () {
    let subtotal = getTotalOrderValue();

    fetch("get_vouchers.php")
        .then(res => res.json())
        .then(data => {
            console.log("Voucher data:", data); // debug

            let html = "";
            if (data.length > 0) {
                data.forEach(v => {
                    let disabled = subtotal < v.min_order_amount;
                    html += `
                        <div class="voucher-item ${disabled ? 'disabled' : ''}" 
                             ${disabled ? '' : `onclick="selectVoucher(${v.id}, '${v.code}', ${v.discount_percent}, ${subtotal})"`}>
                            <strong>${v.title || v.code}</strong><br>
                            Giảm: ${v.discount_percent}%<br>
                            Đơn tối thiểu: ${parseInt(v.min_order_amount).toLocaleString('vi-VN')}₫<br>
                            HSD: ${v.start_date} - ${v.end_date}
                        </div>`;
                });
            } else {
                html = "<p>Không có voucher khả dụng.</p>";
            }
            document.getElementById("voucherList").innerHTML = html;
            document.getElementById("voucherModal").style.display = "block";
        });
});

// Đóng modal
document.querySelector("#voucherModal .close").addEventListener("click", function () {
    document.getElementById("voucherModal").style.display = "none";
});
window.onclick = function (e) {
    let modal = document.getElementById("voucherModal");
    if (e.target === modal) modal.style.display = "none";
};

function selectVoucher(id, code, discount_percent, subtotal) { 
    let shippingFee = getShippingFee(); // Lấy phí ship hiện tại từ input
    let discountAmount = Math.floor(subtotal * discount_percent / 100);
    let finalTotal = subtotal - discountAmount + shippingFee;

    // Gán voucher code
    document.getElementById("voucherCode").value = code;

    // Hiển thị
    document.getElementById("discountAmount").innerText = "- " + discountAmount.toLocaleString("vi-VN") + "₫";
    document.getElementById("shippingFee").innerText = shippingFee.toLocaleString("vi-VN") + "₫";
    document.getElementById("finalTotal").innerText = finalTotal.toLocaleString("vi-VN") + "₫";

    // Lưu dữ liệu vào hidden input
    document.getElementById("discountInput").value = discountAmount;
    document.getElementById("totalPriceInput").value = subtotal;
    document.getElementById("shipping_fee_input").value = shippingFee;

    // 🔹 Thêm dòng này
    document.getElementById("finalTotalInput").value = finalTotal;

    // Đóng modal
    document.getElementById("voucherModal").style.display = "none";
}






// Trả về tổng tiền đơn hàng gốc (chưa áp dụng giảm giá)
function getTotalOrderValue() {
    let total = document.getElementById("baseTotal").dataset.total;
    return parseInt(total || 0, 10);
}

function getShippingFee() {
    return parseInt(document.getElementById("shipping_fee_input").value) || 0;
}

// ✅ Áp dụng mã giảm giá
function applyVoucherDiscount(voucher) {
    let totalOrder = getTotalOrderValue();
    let shippingFee = getShippingFee();
    let discount = 0;

    if (voucher.discount_percent) {
        discount = Math.floor(totalOrder * voucher.discount_percent / 100);
    } else if (voucher.discount_amount) {
        discount = voucher.discount_amount;
    }

    let finalTotal = totalOrder - discount + shippingFee;

    document.getElementById("discountAmount").innerText = `- ${discount.toLocaleString('vi-VN')}₫`;
    document.getElementById("shippingFee").innerText = `${shippingFee.toLocaleString('vi-VN')}₫`;
    document.getElementById("finalTotal").innerText = `${finalTotal.toLocaleString('vi-VN')}₫`;

    document.getElementById("discountInput").value = discount;
    document.getElementById("totalPriceInput").value = totalOrder;
}

// Bảo vệ dữ liệu input ẩn
document.querySelector("form").addEventListener("submit", function () {
    let discountField = document.getElementById("discountInput");
    if (!discountField.value || isNaN(discountField.value)) {
        discountField.value = "0";
    }
});
</script>

<!-- Load danh sách phường -->
<script>
    // Dữ liệu mẫu
    // ✅ Dữ liệu đầy đủ phường/xã của 21 quận, huyện Hà Nội (cập nhật 2025)
const wards = {
  "Ba Đình": [
    "Phúc Xá", "Trúc Bạch", "Vĩnh Phúc", "Cống Vị", "Ngọc Hà",
    "Điện Biên", "Kim Mã", "Ngọc Khánh", "Liễu Giai", "Giảng Võ", "Thành Công"
  ],
  "Hoàn Kiếm": [
    "Chương Dương", "Cửa Đông", "Cửa Nam", "Đồng Xuân", "Hàng Bạc",
    "Hàng Bài", "Hàng Bông", "Hàng Buồm", "Hàng Đào", "Hàng Gai",
    "Hàng Mã", "Hàng Trống", "Lý Thái Tổ", "Phan Chu Trinh", "Phúc Tân", "Trần Hưng Đạo"
  ],
  "Hai Bà Trưng": [
    "Bách Khoa", "Bạch Đằng", "Bạch Mai", "Cầu Dền", "Đống Mác",
    "Đồng Nhân", "Đồng Tâm", "Lê Đại Hành", "Minh Khai", "Ngô Thì Nhậm",
    "Nguyễn Du", "Phạm Đình Hổ", "Phố Huế", "Quỳnh Lôi", "Quỳnh Mai", "Thanh Lương", "Thanh Nhàn", "Trương Định", "Vĩnh Tuy"
  ],
  "Đống Đa": [
    "Cát Linh", "Hàng Bột", "Khâm Thiên", "Khương Thượng", "Kim Liên",
    "Láng Hạ", "Láng Thượng", "Nam Đồng", "Ngã Tư Sở", "Ô Chợ Dừa",
    "Phương Liên", "Phương Mai", "Quang Trung", "Quốc Tử Giám", "Thịnh Quang",
    "Thổ Quan", "Trung Liệt", "Trung Phụng", "Trung Tự", "Văn Chương", "Văn Miếu"
  ],
  "Cầu Giấy": [
    "Dịch Vọng", "Dịch Vọng Hậu", "Mai Dịch", "Nghĩa Đô",
    "Nghĩa Tân", "Quan Hoa", "Trung Hòa", "Yên Hòa"
  ],
  "Thanh Xuân": [
    "Hạ Đình", "Khương Đình", "Khương Mai", "Khương Trung", "Kim Giang",
    "Nhân Chính", "Phương Liệt", "Thanh Xuân Bắc", "Thanh Xuân Nam", "Thanh Xuân Trung"
  ],
  "Hoàng Mai": [
    "Đại Kim", "Định Công", "Giáp Bát", "Hoàng Liệt", "Hoàng Văn Thụ",
    "Lĩnh Nam", "Mai Động", "Tân Mai", "Thanh Trì", "Thịnh Liệt", "Trần Phú", "Tương Mai", "Vĩnh Hưng", "Yên Sở"
  ],
  "Long Biên": [
    "Bồ Đề", "Cự Khối", "Gia Thụy", "Giang Biên", "Ngọc Lâm",
    "Ngọc Thụy", "Phúc Đồng", "Phúc Lợi", "Sài Đồng", "Thạch Bàn", "Thượng Thanh", "Việt Hưng"
  ],
  "Tây Hồ": [
    "Bưởi", "Nhật Tân", "Phú Thượng", "Quảng An",
    "Thụy Khuê", "Tứ Liên", "Xuân La", "Yên Phụ"
  ],
  "Bắc Từ Liêm": [
    "Cổ Nhuế 1", "Cổ Nhuế 2", "Đông Ngạc", "Đức Thắng", "Liên Mạc",
    "Minh Khai", "Phú Diễn", "Phúc Diễn", "Tây Tựu", "Thụy Phương", "Thượng Cát", "Xuân Đỉnh", "Xuân Tảo"
  ],
  "Nam Từ Liêm": [
    "Cầu Diễn", "Đại Mỗ", "Mễ Trì", "Mỹ Đình 1", "Mỹ Đình 2",
    "Phú Đô", "Phương Canh", "Tây Mỗ", "Trung Văn"
  ],
 
};


    document.getElementById("district").addEventListener("change", function() {
        let district = this.value;
        let wardSelect = document.getElementById("ward");
        wardSelect.innerHTML = '<option value="">--Chọn Phường/Xã--</option>'; // reset

        if (wards[district]) {
            wards[district].forEach(function(ward) {
                let option = document.createElement("option");
                option.value = ward;
                option.textContent = ward;
                wardSelect.appendChild(option);
            });
        }
    });
</script>

<!-- Tự động tính phí vận chuyển -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    ['district', 'ward', 'street_address'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', calculateShipping);
        document.getElementById(id)?.addEventListener('blur', calculateShipping);
    });

    function calculateShipping() {
        const district = document.getElementById('district')?.value || '';
        const ward = document.getElementById('ward')?.value || '';
        const street = document.getElementById('street_address')?.value || '';

        if (!district || !ward || !street) return;

        const formData = new FormData();
        formData.append('district', district);
        formData.append('ward', ward);
        formData.append('street', street);

        fetch('calculate_shipping.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
    if (data.success) {
        const baseTotal = parseInt(document.getElementById('baseTotal').dataset.total, 10);
        const discount = parseInt(document.getElementById('discountInput').value) || 0;
        const final = baseTotal - discount + data.fee;

        document.getElementById('shippingFee').innerText = data.fee.toLocaleString('vi-VN') + '₫';
        document.getElementById('finalTotal').innerText = final.toLocaleString('vi-VN') + '₫';
        
        // Cập nhật input hidden
        document.getElementById('shipping_fee_input').value = data.fee;
        document.getElementById('finalTotalInput').value = final; // 🔹 Thêm dòng này
    } else {
        alert(data.message || 'Lỗi khi tính phí vận chuyển.');
    }
})

        .catch(() => alert("Không thể kết nối máy chủ."));
    }
});
document.querySelector("form").addEventListener("submit", function (e) {
    const shippingField = document.getElementById("shipping_fee_input");
    const discountField = document.getElementById("discountInput");
    const totalPriceField = document.getElementById("totalPriceInput");
    const finalTotalField = document.getElementById("finalTotalInput");

    console.log("=== Debug trước khi submit ===");
    console.log("Phí ship:", shippingField.value);
    console.log("Giảm giá:", discountField.value);
    console.log("Tổng tiền gốc:", totalPriceField.value);
    console.log("Thành tiền (final):", finalTotalField.value);

    if (!shippingField.value || isNaN(parseInt(shippingField.value))) {
        console.warn("Phí ship chưa hợp lệ, đặt về 0");
        shippingField.value = "0";
    }
});



</script>
</body>
</html>
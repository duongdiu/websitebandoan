<?php  
session_start();  
include 'config.php'; // Kết nối CSDL  


// Kiểm tra nếu chưa đăng nhập  
if (!isset($_SESSION['user_id'])) {  
    header('Location: login.php');  
    exit();  
}  

$user_id = intval($_SESSION['user_id']);  

// Lấy thông tin khách hàng từ CSDL  
$sql = "SELECT * FROM users WHERE user_id = $user_id";  
$result = mysqli_query($conn, $sql);  
$user = mysqli_fetch_assoc($result);  
if (!$user) {  
    die("Lỗi: Không tìm thấy thông tin người dùng.");  
}

// Lấy giỏ hàng từ database  
$cart_items = [];  
$total_price = 0;  

if (isset($_GET['id'])) {  
    $food_id = intval($_GET['id']);  
    $sql_cart = "SELECT food_id, name, price, image FROM foods WHERE food_id = $food_id";  
} else {  
    $sql_cart = "SELECT c.food_id, c.quantity, f.name, f.price, f.image  
                 FROM cart c   
                 JOIN foods f ON c.food_id = f.food_id   
                 WHERE c.user_id = $user_id";  
}  

$result_cart = mysqli_query($conn, $sql_cart);  

if (!$result_cart) {  
    die("Lỗi truy vấn giỏ hàng: " . mysqli_error($conn));  
}  

while ($row = mysqli_fetch_assoc($result_cart)) {  
    $row['quantity'] = isset($_GET['id']) ? 1 : $row['quantity'];  
    $cart_items[] = $row;  
    $total_price += $row['price'] * $row['quantity'];  
}  

// Xử lý đơn hàng khi khách hàng đặt  
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($cart_items)) {  
    $name = mysqli_real_escape_string($conn, $_POST['name']);  
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);  
    $address = mysqli_real_escape_string($conn, $_POST['address']);  
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);  
    $note = mysqli_real_escape_string($conn, $_POST['note']);  
    $voucher_code = $_POST['voucher_code'] ?? '';  

    // Chuyển kiểu dữ liệu
    // Lấy địa chỉ đầy đủ từ form  
    $district = $_POST['district'] ?? '';  
    $ward = $_POST['ward'] ?? '';  
    $street_address = $_POST['street_address'] ?? '';  
    $full_address = trim($street_address . ', ' . $ward . ', ' . $district);  
    $shipping_fee = intval($_POST['shipping_fee']);

    // Địa chỉ shop
$total_price = (int)$_POST['total_price'];
    $discount_amount = 0;  
// Cập nhật tổng tiền sau giảm và cộng ship
$final_total = max(0, $total_price - $discount_amount + $shipping_fee);
    
    // Kiểm tra và áp dụng mã giảm giá  
    if (!empty($voucher_code)) {  
        $voucher_code = mysqli_real_escape_string($conn, $voucher_code);  

        // Truy vấn lấy thông tin mã giảm giá hợp lệ  
        $voucher_query = "SELECT * FROM promotions  
                          WHERE code = '$voucher_code'  
                          AND status = 'active'  
                          AND NOW() BETWEEN start_date AND end_date";  

        $voucher_result = mysqli_query($conn, $voucher_query);  

        if (!$voucher_result) {  
            die("Lỗi SQL khi lấy mã giảm giá: " . mysqli_error($conn));  
        }  

        $voucher = mysqli_fetch_assoc($voucher_result);  

        if ($voucher) {  
            $discount_percent = floatval($voucher['discount_percent']);  

            if ($total_price >= 200000) {  
                $discount_amount = ($total_price * $discount_percent) / 100;  
            } else {  
                echo "<script>alert('Mã giảm giá chỉ áp dụng cho đơn hàng trên 200K!');</script>";  
                $discount_amount = 0;  
            }  
        } else {  
            echo "<script>alert('Mã giảm giá không hợp lệ hoặc đã hết hạn!');</script>";  
            $discount_amount = 0;  
        }
    }  

   
    

    // Bắt đầu lưu đơn hàng  
    mysqli_begin_transaction($conn);  
    try {  
        $order_query = "INSERT INTO orders (user_id, fullname, phone, address, total_price, discount_amount, final_total, shipping_fee, payment_method, order_status, created_at)  
                        VALUES ('$user_id', '$name', '$phone', '$full_address', '$total_price', $discount_amount, $final_total, $shipping_fee, '$payment_method', 'pending', NOW())";
        if (!mysqli_query($conn, $order_query)) {
            throw new Exception("Lỗi SQL: " . mysqli_error($conn));
        }
        $order_id = mysqli_insert_id($conn);
        if (!$order_id) {
            throw new Exception("Lỗi: Không tạo được đơn hàng.");
        }

        // Thêm chi tiết người đặt
        $order_details_query = "INSERT INTO order_details (order_id, name, phone, address, payment_method, note)
                                VALUES ('$order_id', '$name', '$phone', '$full_address', '$payment_method', '$note')";
        mysqli_query($conn, $order_details_query);
        // **Thêm từng món ăn vào order_items**
        foreach ($cart_items as $item) {  
            $food_id = intval($item['food_id']);  
            $quantity = intval($item['quantity']);  
            $price = floatval($item['price']);  
            $subtotal = $quantity * $price;  

            $order_items_query = "INSERT INTO order_items (order_id, food_id, quantity, price, subtotal)   
                                  VALUES ('$order_id', '$food_id', '$quantity', '$price', '$subtotal')";  
            mysqli_query($conn, $order_items_query);  
        }  

        // **Xóa giỏ hàng nếu thanh toán COD**
        if ($payment_method == "COD") {  
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");  
            mysqli_commit($conn);  
            header("Location: order_success.php?order_id=" . urlencode($order_id));  
            exit();  
        } else if ($payment_method == "VNPAY") {  
            mysqli_commit($conn);  
            header("Location: vnpay_payment.php?final_total=" . urlencode($final_total) . "&order_id=" . urlencode($order_id));  
            exit();    
        }  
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
    font-family: 'Roboto', sans-serif;  
    background-color: #f8f9fa;  
    margin: 0;  
    padding: 0;  
    display: flex;  
    justify-content: center;  
    align-items: center;  
    min-height: 100vh;  
}  

.checkout-container {  
    width: 90%;  
    max-width: 500px;  
    margin: 20px auto;  
    padding: 30px;  
    background-color: #fff;  
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);  
    border-radius: 10px;  
}  

.checkout-container h2 {  
    text-align: center;  
    margin-bottom: 20px;  
    color: #343a40;  
}  

.checkout-container .empty-cart {  
    text-align: center;  
    color: #dc3545;  
    font-size: 1.2em;  
}  

.checkout-container form {  
    display: flex;  
    flex-direction: column;  
}  

.user-info, .cart-items {  
    margin-bottom: 20px;  
    padding: 15px;  
    border: 1px solid #ddd;  
    border-radius: 5px;  
}  

.user-info label, .cart-items label {  
    margin-bottom: 5px;  
    display: block;  
    font-weight: bold;  
    color: #495057;  
}  

.user-info input[type="text"],  
.user-info input[type="email"],  
.user-info textarea,  
.checkout-container select {  
    width: 100%;  
    padding: 10px;  
    margin-bottom: 15px;  
    border: 1px solid #ced4da;  
    border-radius: 4px;  
    box-sizing: border-box;  
    font-size: 16px;  
}  

.user-info input[type="text"]:focus,  
.user-info input[type="email"]:focus,  
.user-info textarea:focus,  
.checkout-container select:focus {  
    border-color: #80bdff;  
    outline: 0;  
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);  
}  

.cart-items .cart-item {  
    display: flex;  
    align-items: center;  
    margin-bottom: 8px;  
    padding: 8px;  
    border-bottom: 1px solid #eee;  
    justify-content: space-between; /* Thêm thuộc tính này */  
}  

.cart-items .cart-item:last-child {  
    border-bottom: none;  
}  

.cart-items .cart-item img {  
    width: 40px;  
    height: 40px;  
    margin-right: 8px;  
    border-radius: 5px;  
    object-fit: cover;  
}  

.cart-items .cart-item span:first-child {  
    flex-grow: 1;  
}  

.cart-items .cart-item .item-name { /* Thêm class để dễ quản lý */  
    font-size: 14px;  
    color: #212529;  
}  

.cart-items .cart-item .item-price { /* Thêm class để dễ quản lý */  
    font-size: 14px;  
    color: #212529;  
}  
.cart-items textarea {  
    width: 100%;  
    padding: 6px; /* Giảm padding */  
    margin-top: 4px; /* Thêm margin để tạo khoảng cách */  
    margin-bottom: 0; /* Loại bỏ margin bottom mặc định */  
    border: 1px solid #ced4da;  
    border-radius: 4px;  
    box-sizing: border-box;  
    font-size: 12px; /* Giảm kích thước font */  
    resize: vertical;  
}  

.total-price {  
    font-size: 1.2em;  
    font-weight: bold;  
    text-align: right;  
    color: #28a745;  
    margin-bottom: 15px;  
}  

.checkout-container select {  
    margin-bottom: 20px;  
}  

.checkout-container button[type="submit"] {  
    background-color: #007bff;  
    color: white;  
    padding: 12px 20px;  
    border: none;  
    border-radius: 5px;  
    cursor: pointer;  
    font-size: 18px;  
    transition: background-color 0.3s ease;  
}  

.checkout-container button[type="submit"]:hover {  
    background-color: #0056b3;  
}  

/* Responsive Design */  
@media (max-width: 500px) {  
    .checkout-container {  
        padding: 20px;  
    }  

    .cart-items .cart-item {  
        flex-direction: column;  
        align-items: flex-start;  
    }  

    .cart-items .cart-item img {  
        margin-bottom: 10px;  
    }  

    .cart-items .cart-item span:first-child {  
        margin-bottom: 5px;  
    }  

    .total-price {  
        text-align: left;  
    }  
}  
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
}

.modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    max-width: 500px;
    margin: 10% auto;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.close {
    float: right;
    font-size: 22px;
    cursor: pointer;
}

.voucher-item {
    padding: 10px;
    border: 1px solid #ddd;
    margin: 5px 0;
    cursor: pointer;
    background: #f9f9f9;
    transition: 0.3s;
}

.voucher-item:hover {
    background: #d4edda;
}
.voucher-section {
    border: 2px solid #ddd;
    padding: 10px;
    border-radius: 8px;
    background-color: #f9f9f9;
    width: fit-content;
}

.voucher-section input {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.voucher-section button {
    background-color:rgb(197, 80, 17);
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.voucher-section button:hover {
    background-color:rgb(188, 68, 68);
}

.total-price {
    font-size: 16px;
    font-weight: bold;
   
}

.discount-price,
.shipping-fee,
.final-price {
    display: flex;
    justify-content: flex-end; /* đẩy nội dung sang phải */
    gap: 8px;
    padding: 6px 0;
    font-size: 16px;
}

/* Giảm giá và phí ship */
.discount-price span,
.shipping-fee span {
    color: #dc3545;
    font-weight: bold;
}

/* Thành tiền */
.final-price {
    font-size: 18px;
    font-weight: bold;
    border-top: 1px solid #ddd;
    margin-top: 10px;
    padding-top: 10px;
    color: #d10024;
}


button[type="submit"] {
    width: 100%;
    padding: 12px;
    background-color: #28a745; /* xanh lá */
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #218838;
}

    </style>
</head>
<body>
    <div class="checkout-container">
        <h2>Thông tin đặt hàng</h2>
        <?php if (empty($cart_items)) : ?>
            <p class="empty-cart">Giỏ hàng của bạn đang trống!</p>
        <?php else : ?>
            <form method="POST">
            <div class="user-info">
            <label>Họ và tên:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                
                <label>Số điện thoại:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                
                
                <!-- Quận/Huyện -->  
            <label for="district">Quận/Huyện:</label>  
            <select id="district" name="district" required>  
                <option value="">--Chọn Quận/Huyện--</option>  
                <?php  
                $districts = ['Ba Đình', 'Hoàn Kiếm', 'Hai Bà Trưng', 'Đống Đa', 'Cầu Giấy', 'Thanh Xuân', 'Hoàng Mai', 'Long Biên', 'Tây Hồ', 'Bắc Từ Liêm', 'Nam Từ Liêm', 'Sơn Tây', 'Ba Vì', 'Chương Mỹ', 'Thanh Oai', 'Thường Tín', 'Phú Xuyên', 'Ứng Hòa', 'Mỹ Đức', 'Đan Phượng', 'Hoài Đức'];  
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
                <label>Thông tin giỏ hàng</label>
                <?php foreach ($cart_items as $item) : ?>
                    <div class="cart-item">
                    <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.onerror=null; this.src='images/default.jpg';">
                        <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</span>
                    </div>
                    
                <?php endforeach; ?>
                
                <label>Ghi chú:</label>
                <textarea name="note" placeholder="Nhập ghi chú nếu có..."></textarea>
                <!-- Ô nhập mã giảm giá -->
<label>Mã giảm giá:</label>
<input type="text" id="voucherCode" name="voucher_code" readonly placeholder="Chọn mã giảm giá">

<!-- Nút mở danh sách khuyến mãi -->
<button type="button" id="openVoucherModal" class="btn btn-success">Chọn Voucher</button>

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
<div class="total-price">Tổng tiền: <span id="totalOrderValue"><?php echo number_format($total_price, 0, ',', '.'); ?>₫</span></div>
<!-- Hiển thị thông tin thanh toán -->
<div class="discount-price">
    Giảm giá: <span id="discountAmount">0₫</span>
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
    <option value="COD">Thanh toán khi nhận hàng</option>
    <option value="VNPAY">Chuyển khoản qua VNPAY</option>
</select>
<button type="submit">Đặt hàng</button>
            </form>
        <?php endif; ?>
    </div>
    <script>
// Mở modal và hiển thị danh sách mã giảm giá
document.getElementById("openVoucherModal").addEventListener("click", function () {
    fetch("get_vouchers.php?total=" + getTotalOrderValue())
        .then(response => response.json())
        .then(data => {
            let voucherList = document.getElementById("voucherList");
            voucherList.innerHTML = "";
            data.forEach(voucher => {
                let li = document.createElement("li");
                li.innerHTML = `<strong>${voucher.code}</strong> - Giảm ${voucher.discount_percent ? voucher.discount_percent + '%' : voucher.discount_amount.toLocaleString('vi-VN') + '₫'} 
                (Tối thiểu ${voucher.min_order_value.toLocaleString('vi-VN')}₫)`;

                li.addEventListener("click", function () {
                    let totalOrder = getTotalOrderValue();
                    if (totalOrder < voucher.min_order_value) {
                        alert("Đơn hàng chưa đủ điều kiện áp dụng mã này!");
                        return;
                    }

                    document.getElementById("voucherCode").value = voucher.code;
                    applyVoucherDiscount(voucher);
                    document.getElementById("voucherModal").style.display = "none";
                });

                voucherList.appendChild(li);
            });
        });

    document.getElementById("voucherModal").style.display = "block";
});

// Đóng modal khi click dấu X hoặc vùng ngoài
document.querySelector(".close").addEventListener("click", function () {
    document.getElementById("voucherModal").style.display = "none";
});
window.onclick = function (event) {
    let modal = document.getElementById("voucherModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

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
document.getElementById('district').addEventListener('change', function() {
    const district = this.value;
    const wardSelect = document.getElementById('ward');
    wardSelect.innerHTML = '<option value="">--Chọn Phường/Xã--</option>';

    if (district) {
        fetch('load_wards.php?district=' + encodeURIComponent(district))
            .then(response => response.json())
            .then(data => {
                data.forEach(function(ward) {
                    const option = document.createElement('option');
                    option.value = ward;
                    option.textContent = ward;
                    wardSelect.appendChild(option);
                });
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
                document.getElementById('shipping_fee_input').value = data.fee;
            } else {
                alert(data.message || 'Lỗi khi tính phí vận chuyển.');
            }
        })
        .catch(() => alert("Không thể kết nối máy chủ."));
    }
});
</script>
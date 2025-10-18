<?php 
session_start();
require 'config.php'; 
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<h2>Bạn cần đăng nhập để xem giỏ hàng!</h2>";
    echo "<a href='index.php'>Quay lại mua sắm</a>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy sản phẩm trong giỏ
$query = "
    SELECT 
        c.food_id, 
        c.quantity, 
        f.name, 
        f.price, 
        f.image,
        (SELECT p.discount_percent 
         FROM promotions p 
         JOIN promotion_foods pf ON pf.promotion_id = p.id 
         WHERE pf.food_id = f.food_id 
           AND p.status = 'active' 
           AND CURDATE() BETWEEN p.start_date AND p.end_date
         ORDER BY p.id DESC
         LIMIT 1) AS discount_percent
    FROM cart c
    JOIN foods f ON c.food_id = f.food_id
    WHERE c.user_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $final_price = (float)$row['price'];
    if (!empty($row['discount_percent']) && $row['discount_percent'] > 0) {
        $final_price -= ($final_price * $row['discount_percent'] / 100);
    }
    $row['final_price'] = $final_price;
    $cart_items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin:0; padding:0; }
        h2 { text-align:center; color:#e44d26; margin:30px 0; }
        table { width:90%; max-width:1000px; margin:20px auto; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        table th, table td { padding:15px; border-bottom:1px solid #eee; text-align:center; }
        table th { background:#e44d26; color:#fff; }
        table img { width:80px; height:80px; border-radius:8px; object-fit:cover; }
        .quantity-container { display:flex; justify-content:center; align-items:center; }
        .quantity-btn { padding:6px 10px; background:#e44d26; color:#fff; border:none; border-radius:5px; cursor:pointer; }
        .quantity { width:50px; text-align:center; margin:0 8px; padding:5px; border:1px solid #ddd; border-radius:5px; }
        .cart-footer { display:flex; flex-direction:column; align-items:flex-end; gap:10px; width:90%; max-width:1000px; margin:20px auto; }
        .cart-footer h3 {
    margin: 5px 0;
    font-weight: 500;
    color: #333;
}

#subtotal, 
#discount-amount {
    font-weight: bold;
    color: #007bff;
}

#applied-voucher {
    font-style: italic;
    color: #6c757d;
}

#final-total {
    font-weight: bold;
    font-size: 1.4em;
    color: #e44d26;
}

.cart-footer button,
.cart-footer a {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 1rem;
    margin-top: 5px;
}

#applyVoucherBtn {
    background: #ffc107;
    color: #000;
    transition: 0.3s;
}
#applyVoucherBtn:hover { background: #e0a800; }

.cart-footer .btn-success {
    background: #28a745;
    color: #fff;
    transition: 0.3s;
}
.btn-remove {
    display: inline-block;
    padding: 6px 12px;
    background-color: #dc3545;   /* màu đỏ */
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-remove:hover {
    background-color: #c82333;   /* đỏ đậm khi hover */
    transform: scale(1.05);
}

.cart-footer .btn-success:hover { background: #218838; }
        .btn-primary { background:#007bff; color:#fff; }
        .btn-success { background:#28a745; color:#fff; }
        .btn-warning { background:#ffc107; color:#000; }
        .btn-secondary { background:#6c757d; color:#fff; }
        .btn:hover { opacity:0.9; }

       .voucher-popup { display:flex; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999; opacity:0; visibility:hidden; transition:opacity 0.3s ease; }
    .voucher-popup.active { opacity:1; visibility:visible; }
    .voucher-content { background:#fff; padding:20px; border-radius:10px; width:400px; max-height:500px; overflow-y:auto; box-shadow:0 4px 15px rgba(0,0,0,0.3); }
    .voucher-item { padding:12px; border:1px solid #ddd; margin-bottom:10px; border-radius:8px; cursor:pointer; transition:all 0.3s ease; }
    .voucher-item:hover { background:#f9f9f9; border-color:#e44d26; }
    .voucher-item.disabled { opacity:0.5; pointer-events:none; cursor:not-allowed; }
    </style>
</head>
<body>
<h2>Giỏ hàng của bạn</h2>
<table>
    <tr>
        <th><input type="checkbox" id="checkAll"></th>
        <th>Hình ảnh</th>
        <th>Tên món</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
        <th>Hành động</th>
    </tr>

    <?php if (empty($cart_items)): ?>
        <tr><td colspan="6">Giỏ hàng của bạn đang trống.</td></tr>
    <?php else: ?>
        <?php foreach ($cart_items as $item): ?>
            <tr>
                <td>
                   <input type="checkbox" class="cart-checkbox" name="selected_items[]" 
       value="<?= $item['food_id'] ?>"
       data-price="<?= $item['final_price'] * $item['quantity'] ?>">
                </td>
                <td><img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.onerror=null;this.src='images/default.jpg'"></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td>
                    <?php if ($item['final_price'] < $item['price']): ?>
                        <span style="text-decoration:line-through;color:gray;"><?= number_format($item['price'],0,',','.') ?> VNĐ</span><br>
                        <span style="color:red;font-weight:bold;"><?= number_format($item['final_price'],0,',','.') ?> VNĐ</span>
                        <br><small style="color:green">-<?= htmlspecialchars($item['discount_percent']) ?>%</small>
                    <?php else: ?>
                        <?= number_format($item['price'],0,',','.') ?> VNĐ
                    <?php endif; ?>
                </td>
                <td>
                    <div class="quantity-container">
                        <button class="quantity-btn minus" data-id="<?= $item['food_id'] ?>">-</button>
                        <input type="number" class="quantity" data-id="<?= $item['food_id'] ?>" value="<?= $item['quantity'] ?>" min="1">
                        <button class="quantity-btn plus" data-id="<?= $item['food_id'] ?>">+</button>
                    </div>
                </td>
                <td class="total-price" data-id="<?= $item['food_id'] ?>"><?= number_format($item['final_price'] * $item['quantity'],0,',','.') ?> VNĐ</td>
               <td>
    <a href="remove_cart.php?id=<?= $item['food_id'] ?>" class="btn-remove" onclick="return confirm('Bạn có chắc muốn xóa món này không?');">
        🗑 Xóa
    </a>
</td>

            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<div class="cart-footer">
    <h3>Tạm tính: <span id="subtotal">0 VNĐ</span></h3>
    <h3>Giảm giá: <span id="discount-amount">0 VNĐ</span></h3>
    <h3>Voucher đã áp dụng: <span id="applied-voucher">Chưa có</span></h3>
    <h3>Thành tiền: <span id="final-total">0 VNĐ</span></h3>

    <?php if (!empty($cart_items)): ?>
        <button id="applyVoucherBtn">Áp dụng khuyến mãi</button>
        <a href="checkout.php" class="btn btn-success">Thanh toán</a>
    <?php endif; ?>
</div>


<!-- Popup Voucher -->
<div id="voucherPopup" class="voucher-popup">
    <div class="voucher-content">
        <h3>Chọn voucher</h3>
        <div id="voucherList">Đang tải...</div>
        <button onclick="closeVoucherPopup()" class="btn btn-secondary">Đóng</button>
    </div>
</div>

<script>
$(".btn-success").click(function(e){
    e.preventDefault();
    let selected = [];
    $(".cart-checkbox:checked").each(function(){
        selected.push($(this).val());
    });

    if(selected.length === 0){
        alert("Bạn chưa chọn món nào!");
        return;
    }

    $.post("save_selected_items.php", { items: selected }, function(){
        window.location.href = "checkout.php";
    });
});
$(document).ready(function() {
    // Cập nhật giỏ hàng
    function updateCart(food_id, quantity) {
        $.post("update_cart.php", { food_id: food_id, quantity: quantity }, function() {
            location.reload();
        });
    }

    $(".minus").click(function() {
        let id = $(this).data("id");
        let input = $(".quantity[data-id='" + id + "']");
        let val = parseInt(input.val()) - 1;
        if (val < 1) val = 1;
        input.val(val);
        updateCart(id, val);
    });

    $(".plus").click(function() {
        let id = $(this).data("id");
        let input = $(".quantity[data-id='" + id + "']");
        let val = parseInt(input.val()) + 1;
        input.val(val);
        updateCart(id, val);
    });

    $(".quantity").change(function() {
        let id = $(this).data("id");
        let val = parseInt($(this).val());
        if (val < 1 || isNaN(val)) val = 1;
        $(this).val(val);
        updateCart(id, val);
    });
function updateTotals() {
        let subtotal = 0;
        $(".cart-checkbox:checked").each(function(){
            subtotal += parseFloat($(this).data("price"));
        });
        $("#subtotal").text(subtotal.toLocaleString()+" VNĐ");
        $("#final-total").text(subtotal.toLocaleString()+" VNĐ");
    }

    $("#checkAll").change(function(){
        $(".cart-checkbox").prop("checked", this.checked);
        updateTotals();
    });

    $(".cart-checkbox").change(function(){
        if(!this.checked){ $("#checkAll").prop("checked", false); }
        updateTotals();
    });
    // Mở popup voucher
    $("#applyVoucherBtn").click(function(){
        $("#voucherPopup").addClass("active");
        let subtotal = 0;
        $(".cart-checkbox:checked").each(function(){ subtotal += parseFloat($(this).data("price")); });

        $.get("get_vouchers.php", function(data){
            let html="";
            if(data.length>0){
                data.forEach(v=>{
                    let disabled = subtotal < v.min_order_amount;
                    html+=`
                      <div class="voucher-item ${disabled?'disabled':''}" 
                           ${disabled?'':`onclick="selectVoucher(${v.id},${v.discount_percent},${subtotal})"`}>
                        <strong>${v.title}</strong><br>
                        Giảm: ${v.discount_percent}%<br>
                        Đơn tối thiểu: ${v.min_order_amount.toLocaleString()}đ<br>
                        HSD: ${v.start_date} - ${v.end_date}
                      </div>`;
                });
            } else { html="<p>Không có voucher phù hợp.</p>"; }
            $("#voucherList").html(html);
        },"json");
    });
});

function closeVoucherPopup(){ $("#voucherPopup").removeClass("active"); }

function selectVoucher(id,discount,subtotal){
    let discountAmount=subtotal*discount/100;
    let finalTotal=subtotal-discountAmount;
    $("#discount-amount").text(discountAmount.toLocaleString()+" VNĐ");
    $("#final-total").text(finalTotal.toLocaleString()+" VNĐ");
    $("#applied-voucher").text("Giảm "+discount+"%");
    closeVoucherPopup();
}
</script>
</body>
</html>
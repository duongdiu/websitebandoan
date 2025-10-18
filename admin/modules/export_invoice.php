<?php
require __DIR__ . '/../../vendor/autoload.php';
require '../../config.php';
session_start();

use Mpdf\Mpdf;

// 🔹 Lấy order_id từ URL
if (!isset($_GET['order_id'])) {
    die("Thiếu order_id !");
}
$order_id = intval($_GET['order_id']);

// 🔹 Lấy thông tin đơn hàng (từ bảng orders)
$sql_order = "SELECT * FROM orders WHERE order_id = $order_id";
$result_order = mysqli_query($conn, $sql_order);
if (!$result_order) {
    die("Lỗi SQL (orders): " . mysqli_error($conn));
}
$order = mysqli_fetch_assoc($result_order);
if (!$order) {
    die("Không tìm thấy đơn hàng!");
}

// 🔹 Lấy danh sách sản phẩm trong đơn hàng
$sql_items = "
    SELECT f.name, f.price, oi.quantity, (oi.quantity * f.price) AS subtotal
    FROM order_items oi
    JOIN foods f ON oi.food_id = f.food_id
    WHERE oi.order_id = $order_id
";
$result_items = mysqli_query($conn, $sql_items);
if (!$result_items) {
    die("Lỗi SQL (order_items): " . mysqli_error($conn));
}

// 🔹 Tạo nội dung HTML cho hóa đơn


// 🔹 Tạo nội dung HTML cho hóa đơn
$html = '
<div style="text-align:center; margin-bottom:20px;">
    <img src="../../images/logo.webp" width="80" style="margin-bottom:10px;">
    <h2 style="margin:0; font-family: DejaVu Sans;">HÓA ĐƠN BÁN HÀNG</h2>
    <hr>
</div>
<p><b>Mã đơn hàng:</b> ĐH' . $order['order_id'] . '</p>
<p><b>Ngày lập:</b> ' . date("d-m-Y H:i:s", strtotime($order['created_at'])) . '</p>
<p><b>Khách hàng:</b> ' . htmlspecialchars($order['fullname']) . '</p>
<p><b>Số điện thoại:</b> ' . htmlspecialchars($order['phone']) . '</p>
<p><b>Địa chỉ:</b> ' . htmlspecialchars($order['address']) . '</p>
<hr>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <thead>
        <tr>
            <th style="width:5%;">STT</th>
            <th style="width:45%;">Tên món</th>
            <th style="width:15%;">Đơn giá</th>
            <th style="width:10%;">SL</th>
            <th style="width:20%;">Thành tiền</th>
        </tr>
    </thead>
    <tbody>';
$stt = 1;
while ($item = mysqli_fetch_assoc($result_items)) {
    $html .= '<tr>
        <td align="center">' . $stt++ . '</td>
        <td>' . htmlspecialchars($item['name']) . '</td>
        <td align="right">' . number_format($item['price'], 0, ',', '.') . ' VND</td>
        <td align="center">' . $item['quantity'] . '</td>
        <td align="right">' . number_format($item['subtotal'], 0, ',', '.') . ' VND</td>
    </tr>';
}
$html .= '
    </tbody>
</table>

<h3 style="text-align:right;">Tạm tính: ' . number_format($order['total_price'], 0, ',', '.') . ' VND</h3>
<h3 style="text-align:right;">Phí vận chuyển: ' . number_format($order['shipping_fee'], 0, ',', '.') . ' VND</h3>
<h3 style="text-align:right;">Giảm giá: -' . number_format($order['discount_amount'], 0, ',', '.') . ' VND</h3>
<hr>
<h2 style="text-align:right;">TỔNG CỘNG: ' . number_format($order['final_total'], 0, ',', '.') . ' VND</h2>

<p><b>Phương thức thanh toán:</b> ' . strtoupper($order['payment_method']) . '</p>
<p><b>Trạng thái đơn hàng:</b> ' . ucfirst($order['order_status']) . '</p>
<p><b>Nhân viên xuất hóa đơn:</b> ' . ($_SESSION['admin_name'] ?? 'Admin') . '</p>
<p style="text-align:center; margin-top:50px;">--- Cảm ơn quý khách ---</p>
';

// 🔹 Xuất PDF
$mpdf = new Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output("hoadon_DH{$order_id}.pdf", "I");

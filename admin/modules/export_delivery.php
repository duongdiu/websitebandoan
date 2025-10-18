<?php 
require __DIR__ . '/../../vendor/autoload.php';
require '../../config.php';
session_start();

use Mpdf\Mpdf;

$mpdf = new Mpdf();

// Lấy ID giao hàng
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

$sql = "SELECT d.*, s.name AS shipper_name, s.phone AS shipper_phone, o.payment_method, o.order_status 
        FROM delivery_order d
        LEFT JOIN shippers s ON d.shipper_id = s.id
        LEFT JOIN orders o ON d.order_id = o.order_id
        WHERE d.order_id = $order_id";
$result = mysqli_query($conn, $sql);

// Nếu query sai thì in lỗi để debug
if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

$delivery = mysqli_fetch_assoc($result);

if (!$delivery) {
    echo "<h3 style='color:red; text-align:center; margin-top:50px;'>
            ❌ Không tìm thấy phiếu giao hàng cho đơn hàng (Order ID: $order_id)
          </h3>";
    exit;
}

// Lấy chi tiết sản phẩm trong đơn
$order_id = $delivery['order_id'];
$sql_items = "SELECT oi.*, f.name AS food_name, f.price 
              FROM order_items oi 
              JOIN foods f ON oi.food_id = f.food_id 
              WHERE oi.order_id = $order_id";
$items = mysqli_query($conn, $sql_items);

if (!$items) {
    die("SQL Error (items): " . mysqli_error($conn));
}

// Tính tổng tiền
$total = 0;
while ($it = mysqli_fetch_assoc($items)) {
    $total += $it['price'] * $it['quantity'];
}
mysqli_data_seek($items, 0);

// Xác định trạng thái thanh toán
$payment_status = "❓ Không rõ";
if ($delivery['payment_method'] === 'cod') {
    // COD: chỉ thu khi giao hàng xong
    if ($delivery['order_status'] === 'completed') {
        $payment_status = "Đã thanh toán (COD khi nhận hàng)";
    } else {
        $payment_status = "Chưa thanh toán (Thu COD khi giao)";
    }
} else {
    // ONLINE: dựa vào trạng thái thanh toán
    switch ($delivery['order_status']) {
        case 'pending_payment':
            $payment_status = "Chờ thanh toán Online";
            break;
        case 'failed':
            $payment_status = "Thanh toán thất bại";
            break;
        default:
            // Nếu đã paid, đang xử lý, giao, hoặc hoàn thành thì coi như đã thanh toán
            $payment_status = "Đã thanh toán (Online)";
            break;
    }
}


// HTML
$html = '
<div style="text-align:center; margin-bottom:20px;">
    <img src="../../images/logo.webp" width="80" style="margin-bottom:10px;">
    <h2 style="margin:0; font-family: DejaVu Sans;">PHIẾU GIAO HÀNG</h2>
    <hr>
</div>

<p><b>Mã phiếu giao hàng:</b> GH' . $delivery['id'] . '</p>
<p><b>Mã đơn hàng:</b> ĐH' . $delivery['order_id'] . '</p>
<p><b>Khách hàng:</b> ' . htmlspecialchars($delivery['fullname']) . '</p>
<p><b>SĐT KH:</b> ' . htmlspecialchars($delivery['phone']) . '</p>
<p><b>Địa chỉ:</b> ' . htmlspecialchars($delivery['address']) . '</p>
<p><b>Thanh toán:</b> ' . $payment_status . '</p>';

if ($delivery['shipper_id']) {
    $html .= '<p><b>Shipper:</b> ' . htmlspecialchars($delivery['shipper_name']) . ' - ' . htmlspecialchars($delivery['shipper_phone']) . '</p>';
} else {
    $html .= '<p><b>Shipper:</b> Chưa phân công</p>';
}

$html .= '
<p><b>Ngày giao:</b> ' . date('d-m-Y H:i:s', strtotime($delivery['created_at'])) . '</p>
<hr>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr style="background:#f2f2f2;">
            <th>Tên món</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>';

mysqli_data_seek($items, 0); 
while ($item = mysqli_fetch_assoc($items)) {
    $subtotal = $item['price'] * $item['quantity'];
    $html .= '
        <tr>
            <td>' . htmlspecialchars($item['food_name']) . '</td>
            <td align="center">' . $item['quantity'] . '</td>
            <td align="right">' . number_format($item['price'], 0, ',', '.') . ' đ</td>
            <td align="right">' . number_format($subtotal, 0, ',', '.') . ' đ</td>
        </tr>';
}

$html .= '
        <tr>
            <td colspan="3" align="right"><b>Tổng cộng</b></td>
            <td align="right"><b>' . number_format($total, 0, ',', '.') . ' đ</b></td>
        </tr>
    </tbody>
</table>

<br><br>
<table width="100%">
    <tr>
        <td style="text-align:center;">
            <b>Người giao hàng</b><br><br><br>
            ' . ($delivery['shipper_id'] ? $delivery['shipper_name'] : '(Chưa phân công)') . '
        </td>
        <td style="text-align:center;">
            <b>Khách hàng</b><br><br><br>
            (Ký & ghi rõ họ tên)
        </td>
    </tr>
</table>
';

$mpdf->WriteHTML($html);
$mpdf->Output("delivery_$order_id.pdf", "I");

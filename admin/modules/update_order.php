<?php  
session_start();
include '../../config.php'; 
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['order_id']) || empty($_POST['order_status'])) {
        echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ!"]);
        exit();
    }

    $order_id   = intval($_POST['order_id']);
    $new_status = trim($_POST['order_status']);

    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Lỗi kết nối CSDL!"]);
        exit();
    }

    // Lấy đơn hàng
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order  = $result->fetch_assoc();
    $stmt->close();

    if ($order) {
        // Nếu hủy thì hoàn lại tồn kho
        if ($new_status === 'canceled') {
            $sql_items = "SELECT food_id, quantity FROM order_items WHERE order_id = $order_id";
            $res_items = mysqli_query($conn, $sql_items);
            while ($item = mysqli_fetch_assoc($res_items)) {
                $fid = (int)$item['food_id'];
                $qty = (int)$item['quantity'];
                mysqli_query($conn, "UPDATE foods SET so_luong = so_luong + $qty WHERE food_id = $fid");
            }
        }

        // Update trạng thái mới
        $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
        $update_stmt->bind_param("si", $new_status, $order_id);

        if ($update_stmt->execute()) {
            $user_id  = (int)$order['user_id'];

            $messages = [
                'waiting'          => "Đơn hàng #$order_id đang chờ xử lý",
                'pending_payment'  => "Đơn hàng #$order_id đang chờ thanh toán",
                'paid'             => "Đơn hàng #$order_id đã thanh toán thành công",
                'pending'          => "Đơn hàng #$order_id đã được xác nhận",
                'processing'       => "Đơn hàng #$order_id đang được bếp chuẩn bị",
                'shipped'          => "Đơn hàng #$order_id đang giao hàng, vui lòng chú ý điện thoại",
                'completed'        => "Đơn hàng #$order_id đã hoàn thành",
                'failed'           => "Thanh toán đơn hàng #$order_id thất bại",
                'canceled'         => "Đơn hàng #$order_id đã bị hủy"
            ];

            $msg = $messages[$new_status] ?? "Đơn hàng #$order_id đã cập nhật trạng thái mới.";

            $insert_noti = $conn->prepare("INSERT INTO notifications (user_id, message, created_at) VALUES (?, ?, NOW())");
            $insert_noti->bind_param("is", $user_id, $msg);
            $insert_noti->execute();
            $insert_noti->close();

            echo json_encode(["success" => true, "message" => "Cập nhật thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "SQL Error: " . $update_stmt->error]);
        }
        $update_stmt->close();

    } else {
        echo json_encode(["success" => false, "message" => "Không tìm thấy đơn hàng!"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Phương thức không hợp lệ!"]);
}
?>

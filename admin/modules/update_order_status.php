<?php  
session_start();  
include '../../config.php'; // Kết nối CSDL  

header('Content-Type: application/json'); // Trả về JSON  

if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    if (!isset($_POST['order_id']) || !isset($_POST['order_status'])) {  
        echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ!"]);  
        exit();  
    }  

    $order_id = intval($_POST['order_id']);  
    $new_status = $_POST['order_status'];  

    if (!$conn) {  
        echo json_encode(["success" => false, "message" => "Lỗi kết nối CSDL!"]);  
        exit();  
    }  

    // Kiểm tra đơn hàng có tồn tại không  
    $stmt = $conn->prepare("SELECT user_id, fullname, phone, address FROM orders WHERE order_id = ?");  
    $stmt->bind_param("i", $order_id);  
    $stmt->execute();  
    $result = $stmt->get_result();  

    if ($result->num_rows > 0) {  
        $order = $result->fetch_assoc();
        $user_id = $order['user_id'];

        // Cập nhật trạng thái đơn hàng  
        $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");  
        $update_stmt->bind_param("si", $new_status, $order_id);  

        if ($update_stmt->execute()) {  
            // Nếu đơn hàng hoàn thành, cập nhật total_spent và membership  
            if ($new_status == 'completed') {  
                updateTotalSpent($user_id, $conn);
            }

            echo json_encode(["success" => true, "message" => "Cập nhật thành công!"]);  
        } else {  
            echo json_encode(["success" => false, "message" => "Lỗi cập nhật trạng thái đơn hàng!"]);  
        }  
        $update_stmt->close();  
    } else {  
        echo json_encode(["success" => false, "message" => "Đơn hàng không tồn tại!"]);  
    }  
    $stmt->close();  

} else {  
    echo json_encode(["success" => false, "message" => "Phương thức không được hỗ trợ!"]);  
}  

// 🔹 Cập nhật tổng số tiền đã chi tiêu của khách hàng
function updateTotalSpent($user_id, $conn) {
    $query = "SELECT COALESCE(SUM(total_price), 0) AS total_spent FROM orders WHERE user_id = ? AND order_status = 'completed'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_spent = $row['total_spent'];

    // Cập nhật total_spent vào bảng users
    $stmt = $conn->prepare("UPDATE users SET total_spent = ? WHERE user_id = ?");
    $stmt->bind_param("di", $total_spent, $user_id);
    $stmt->execute();

    // Cập nhật membership dựa trên total_spent
    updateMembership($user_id, $total_spent, $conn);
}

// 🔹 Xác định hạng thành viên dựa trên tổng số tiền đã chi tiêu
function updateMembership($user_id, $total_spent, $conn) {
    if ($total_spent >= 5000000) {
        $membership = 'Kim cương';
    } elseif ($total_spent >= 3000000) {
        $membership = 'Vàng';
    } elseif ($total_spent >= 1000000) {
        $membership = 'Bạc';
    } else {
        $membership = 'Thường';
    }

    // Cập nhật membership vào bảng users
    $stmt = $conn->prepare("UPDATE users SET membership = ? WHERE user_id = ?");
    $stmt->bind_param("si", $membership, $user_id);
    $stmt->execute();
}

// 🔹 Tạo bản ghi giao hàng trong bảng delivery khi trạng thái là "shipped"
if ($new_status == 'shipped') {  
    addToDeliveryOrder($order_id, $conn);
}

// 🔹 Thêm đơn hàng vào bảng delivery_order với trạng thái delivering
function addToDeliveryOrder($order_id, $conn) {
    // Kiểm tra xem đơn hàng đã có trong bảng delivery_order chưa
    $checkDelivery = $conn->prepare("SELECT id FROM delivery_order WHERE order_id = ?");
    $checkDelivery->bind_param("i", $order_id);
    $checkDelivery->execute();
    $result = $checkDelivery->get_result();

    if ($result->num_rows == 0) {
        // Lấy thông tin khách hàng từ orders
        $stmt = $conn->prepare("SELECT fullname, phone, address FROM orders WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        // Thêm vào bảng delivery_order
        $insertDelivery = $conn->prepare("INSERT INTO delivery_order (order_id, customer_name, customer_phone, customer_address, status)  
                                          VALUES (?, ?, ?, ?, 'delivering')");
        $insertDelivery->bind_param("isss", $order_id, $order['fullname'], $order['phone'], $order['address']);
        $insertDelivery->execute();
    }
}
?>

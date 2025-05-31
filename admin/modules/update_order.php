<?php  
session_start();  
include '../../config.php'; // Kết nối CSDL  

header('Content-Type: application/json'); // Đặt header để trả về JSON một lần  

if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    if (!isset($_POST['order_id']) || !isset($_POST['order_status'])) {  
        echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ!"]);  
        exit();  
    }  

    $order_id = intval($_POST['order_id']);  
    $new_status = $_POST['order_status'];  

    // Kiểm tra kết nối CSDL  
    if (!$conn) {  
        echo json_encode(["success" => false, "message" => "Lỗi kết nối CSDL!"]);  
        exit();  
    }  

    // Kiểm tra đơn hàng tồn tại  
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");  
    $stmt->bind_param("i", $order_id);  
    $stmt->execute();  
    $result = $stmt->get_result();  

    if ($result->num_rows > 0) {  
        // Cập nhật trạng thái đơn hàng  
        $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");  
        $update_stmt->bind_param("si", $new_status, $order_id);  

        if ($update_stmt->execute()) {  
            echo json_encode(["success" => true, "message" => "Cập nhật thành công!"]);  
        } else {  
            echo json_encode(["success" => false, "message" => "Lỗi cập nhật!"]);  
        }  
        $update_stmt->close();  
    } else {  
        echo json_encode(["success" => false, "message" => "Đơn hàng không tồn tại!"]);  
    }  
    $stmt->close(); // Đóng statement  

} else {  
    echo json_encode(["success" => false, "message" => "Phương thức không được hỗ trợ!"]);  
}  
?>  
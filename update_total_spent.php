<?php  
include 'config.php';  

// Kiểm tra kết nối  
if ($conn->connect_error) {  
    die("Kết nối thất bại: " . $conn->connect_error);  
}  

// Lấy tổng chi tiêu của mỗi user từ bảng orders  
$sql = "SELECT user_id, SUM(total_price) AS total_spent FROM orders WHERE order_status = 'completed' GROUP BY user_id";  
$result = $conn->query($sql);  

if ($result->num_rows > 0) {  
    // Duyệt qua từng dòng dữ liệu  
    while($row = $result->fetch_assoc()) {  
        $user_id = $row["user_id"];  
        $total_spent = $row["total_spent"] ?? 0; // Gán 0 nếu total_spent là null  

        // Cập nhật total_spent vào bảng users  
        $update_sql = "UPDATE users SET total_spent = $total_spent WHERE user_id = $user_id";  
        if ($conn->query($update_sql) === TRUE) {  
            echo "Đã cập nhật total_spent cho user ID " . $user_id . " thành " . number_format($total_spent) . "<br>";  
        } else {  
            echo "Lỗi cập nhật total_spent cho user ID " . $user_id . ": " . $conn->error . "<br>";  
        }  
    }  
} else {  
    echo "Không có dữ liệu order nào.";  
}  

$conn->close();  
?>  
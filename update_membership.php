<?php  
include 'config.php';  

// Kiểm tra kết nối  
if ($conn->connect_error) {  
    die("Kết nối thất bại: " . $conn->connect_error);  
}  

// Hàm xếp hạng thành viên  
function assign_membership_level($total_spent) {  
    if ($total_spent >= 1000000 && $total_spent <= 5000000) {  
        return "Đồng";  
    } elseif ($total_spent > 5000000 && $total_spent <= 10000000) {  
        return "Bạc";  
    } elseif ($total_spent > 10000000) {  
        return "Vàng";  
    } else {  
        return "Thường";  
    }  
}  

// Lấy thông tin user và total_spent từ bảng users  
$sql = "SELECT user_id, phone, membership, total_spent FROM users WHERE role != 'admin'";  
$result = $conn->query($sql);  

if ($result->num_rows > 0) {  
    // Duyệt qua từng user  
    while($row = $result->fetch_assoc()) {  
        $user_id = $row["user_id"];  
        $phone = $row["phone"];  
        $current_membership = $row["membership"];  
        $total_spent = $row["total_spent"] ?? 0;  

        // Xác định hạng thành viên mới  
        $new_membership = assign_membership_level($total_spent);  

        // Nếu hạng thành viên mới khác với hạng hiện tại, cập nhật vào database  
        if ($new_membership != $current_membership) {  
            $update_sql = "UPDATE users SET membership = '$new_membership' WHERE user_id = $user_id";  
            if ($conn->query($update_sql) === TRUE) {  
                echo "User " . $phone . " (ID: " . $user_id . ") đã được nâng hạng lên " . $new_membership . " (Tổng chi: " . number_format($total_spent) . ")<br>";  
            } else {  
                echo "Lỗi cập nhật hạng thành viên cho user " . $phone . ": " . $conn->error . "<br>";  
            }  
        } else {  
            echo "User " . $phone . " (ID: " . $user_id . ") đã ở hạng " . $current_membership . " (Tổng chi: " . number_format($total_spent) . ")<br>";  
        }  
    }  
} else {  
    echo "Không có user nào.";  
}  

$conn->close();  
?>  
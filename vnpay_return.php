<?php  
session_start();  
include 'config.php';  
require_once("vnpay_config.php");  

$vnp_SecureHash = $_GET['vnp_SecureHash'];  
$inputData = array();  
foreach ($_GET as $key => $value) {  
    if (substr($key, 0, 4) == "vnp_") {  
        $inputData[$key] = $value;  
    }  
}  
unset($inputData['vnp_SecureHash']);  
ksort($inputData);  
$hashdata = "";  
foreach ($inputData as $key => $value) {  
    $hashdata .= $key . "=" . $value . "&";  
}  
$hashdata = rtrim($hashdata, "&");  

$secureHash = hash_hmac("sha512", $hashdata, $vnp_HashSecret);  

// Kiểm tra session  
echo "<pre>";  
var_dump($_SESSION);  
echo "</pre>";  

if (isset($_SESSION['order_data']['order_id'])) {  
    $order_id = $_SESSION['order_data']['order_id'];  
} else {  
    echo "Lỗi: Không tìm thấy order_id trong session!";  
    exit();  
}  

$order_data = $_SESSION['order_data'];  

if ($secureHash == $vnp_SecureHash) {  
    // Kiểm tra mã phản hồi từ VNPAY  
    if ($_GET['vnp_ResponseCode'] == '00') {  
        // Thanh toán thành công  
        $total_price = $_GET['vnp_Amount'] / 100;  

        // Lấy dữ liệu từ session để tạo đơn hàng  
        $user_id = $order_data['user_id'];  
        $name = mysqli_real_escape_string($conn, $order_data['name']);  
        $phone = mysqli_real_escape_string($conn, $order_data['phone']);  
        $address = mysqli_real_escape_string($conn, $order_data['address']);  
        $note = mysqli_real_escape_string($conn, $order_data['note']);  

        // Cập nhật trạng thái đơn hàng và các thông tin khác  
        $order_details_query = "UPDATE order_details SET payment_status = 'paid' WHERE order_id = '$order_id'";  
        mysqli_query($conn, $order_details_query);  
        $order_query = "UPDATE orders SET status = 'completed' WHERE order_id = '$order_id'";  

        if (mysqli_query($conn, $order_query)) {  
            //Lấy order vừa tạo để thêm sản phẩm vào order_items  
            $sql_cart = "SELECT c.food_id, c.quantity, f.name, f.price, f.image  
                    FROM cart c   
                    JOIN foods f ON c.food_id = f.food_id   
                    WHERE c.user_id = $user_id";  
            $result_cart = mysqli_query($conn, $sql_cart);  

            if (!$result_cart) {  
                die("Lỗi truy vấn giỏ hàng: " . mysqli_error($conn)); // Hiển thị lỗi SQL  
            }  
            while ($row = mysqli_fetch_assoc($result_cart)) {  
                $food_id = intval($row['food_id']);  
                $quantity = intval($row['quantity']);  
                $price = floatval($row['price']);  
                mysqli_query($conn, "INSERT INTO order_items (order_id, food_id, quantity, price)   
                                    VALUES ('$order_id', '$food_id', '$quantity', '$price')");  
            }  
            // Xóa giỏ hàng khỏi database  
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");  

            // Giải phóng các biến session không cần thiết  
            unset($_SESSION['order_data']);  

            echo "<h2>Thanh toán thành công!</h2>";  
            echo "<p>Mã giao dịch: " . $_GET['vnp_TxnRef'] . "</p>";  
            echo "<p>Số tiền: " . number_format($total_price, 0, ',', '.') . " đ</p>";  
            // Chuyển hướng đến trang thành công hoặc trang chi tiết đơn hàng  
            header("Location: order_success.php?order_id=$order_id"); // Ví dụ  
            exit();  
        } else {  
            echo "Lỗi khi tạo đơn hàng: " . mysqli_error($conn);  
        }  
    } elseif ($_GET['vnp_ResponseCode'] == '24') {  
        // Giao dịch bị hủy bởi người dùng  
        echo "<h2>Giao dịch bị hủy!</h2>";  
        echo "<p>Bạn đã hủy giao dịch thanh toán.</p>";  
        // Chuyển hướng người dùng về trang giỏ hàng hoặc trang thanh toán  
        //  header("Location: checkout.php"); // Ví dụ  
        exit();  
    } else {  
        // Thanh toán thất bại vì một lý do khác  
        echo "<h2>Thanh toán thất bại!</h2>";  
        echo "<p>Mã lỗi: " . $_GET['vnp_ResponseCode'] . "</p>";  
        // Ghi log lỗi và hiển thị thông báo thân thiện với người dùng  
    }  
} else {  
    // Sai checksum  
    echo "<h2>Có lỗi xảy ra!</h2>";  
    echo "<p>Checksum không hợp lệ.</p>";  
    // Ghi log lỗi  
}  
?>  
<?php     
session_start();  
include 'config.php'; // Kết nối database  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $email = trim($_POST['email']);  
        $password = trim($_POST['password']);  

        if (empty($email) || empty($password)) {
            throw new Exception("Vui lòng nhập đầy đủ thông tin.");
        }

        $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='customer'");
        
        if (!$query) {
            throw new Exception("Lỗi truy vấn: " . mysqli_error($conn));
        }

        $user = mysqli_fetch_assoc($query);  

        if ($user && password_verify($password, $user['password'])) {  
            $_SESSION['user_id'] = $user['user_id'];  
            $_SESSION['role'] = 'customer';  
            $_SESSION['name'] = $user['name'];  
            $_SESSION['membership'] = $user['membership'];  
            $_SESSION['success_message'] = "Đăng nhập thành công!";
            header("Location: index.php");  
            exit();  
        } else {  
            throw new Exception("Email hoặc mật khẩu không đúng!");
        }

    } catch (Exception $e) {
        $_SESSION['login_error'] = $e->getMessage(); // Gửi lỗi qua session
        $_SESSION['show_login_popup'] = true; // Yêu cầu mở lại popup
        header("Location: index.php");
        exit();
    }
}
?>

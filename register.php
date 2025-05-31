<?php
session_start();
include 'config.php'; // Kết nối database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $dob = trim($_POST['dob']); // Ngày sinh
    $gender = trim($_POST['gender']); // Giới tính
    $role = 'customer'; // Mặc định là khách hàng

    // Kiểm tra email đã tồn tại chưa
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "<script>alert('Email đã tồn tại! Vui lòng đăng nhập.'); window.location.href='index.php';</script>";
        exit();
    } else {
        // Chèn vào database
        $query = "INSERT INTO users (name, email, password, phone, address, dob, gender, role, created_at) 
                  VALUES ('$name', '$email', '$password', '$phone', '$address', '$dob', '$gender', '$role', NOW())";
        if (mysqli_query($conn, $query)) {
            // Lấy ID user mới đăng ký
            $user_id = mysqli_insert_id($conn);
            
            // Lưu thông tin vào session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $name;

            // Chuyển hướng đến index.php với tư cách khách hàng
            echo "<script>alert('Đăng ký thành công!'); window.location.href='index.php';</script>";
            exit();
        } else {
            echo "Lỗi: " . mysqli_error($conn);
        }
    }
}
?>

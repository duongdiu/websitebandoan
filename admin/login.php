<?php  
session_start();
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Kiểm tra email trong bảng users
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
    if ($user['role'] === 'admin' || $user['role'] === 'staff') {
        $_SESSION['admin_id'] = $user['user_id'];   // 👉 KHÁC với user_id
        $_SESSION['admin_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            $_SESSION['admin_name'] = $user['name'];
        }

        if ($user['role'] === 'staff') {
            // Lấy tên nhân viên
            $stmt_staff = $conn->prepare("SELECT full_name FROM staff WHERE user_id = ?");
            $stmt_staff->bind_param("i", $user['user_id']);
            $stmt_staff->execute();
            $result_staff = $stmt_staff->get_result();
            $staff = $result_staff->fetch_assoc();

            $_SESSION['admin_name'] = $staff ? $staff['full_name'] : 'Nhân viên';

            // Load quyền
            $perm_query = $conn->prepare("
                SELECT p.name 
                FROM user_permissions up
                JOIN permissions p ON up.permission_id = p.permission_id
                WHERE up.user_id = ?
            ");
            $perm_query->bind_param("i", $user['user_id']);
            $perm_query->execute();
            $perm_result = $perm_query->get_result();

            $permissions = [];
            while ($row = $perm_result->fetch_assoc()) {
                $permissions[] = $row['name'];
            }
            $_SESSION['permissions'] = $permissions;
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Tài khoản này không có quyền vào hệ thống quản trị!";
    }


    } else {
        $error = "Email hoặc mật khẩu không đúng!";
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        .btn-login {
            background-color: #f16529;
            color: white;
            border: none;
        }
        .btn-login:hover {
            background-color: #e65100;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="text-center">Đăng Nhập Admin</h2>
        <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
            </div>
            <button type="submit" class="btn btn-login w-100">Đăng nhập</button>
        </form>
    </div>
</body>
</html>

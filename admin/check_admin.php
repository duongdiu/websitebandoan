<?php

session_start();

// Nếu chưa đăng nhập admin thì đá về trang login
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'], ['admin', 'staff'])) {
    header("Location: login.php");
    exit();
}

// Hàm kiểm tra quyền (nếu dùng phân quyền cho staff)
function hasPermission($perm) {
    // Admin có toàn quyền
    if ($_SESSION['admin_role'] === 'admin') {
        return true;
    }

    // Staff chỉ có quyền nếu tồn tại trong mảng $_SESSION['permissions']
    return isset($_SESSION['permissions']) && in_array($perm, $_SESSION['permissions']);
}

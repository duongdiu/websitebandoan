<?php
include '../../config.php';

if (isset($_POST['user_id']) && isset($_POST['permissions'])) {
    $user_id = intval($_POST['user_id']);
    $permissions = $_POST['permissions'];

    // Xóa quyền cũ
    $conn->query("DELETE FROM user_permissions WHERE user_id = $user_id");

    // Thêm quyền mới
    foreach ($permissions as $perm_id) {
        $perm_id = intval($perm_id);
        $conn->query("INSERT INTO user_permissions (user_id, permission_id) VALUES ($user_id, $perm_id)");
    }

    echo "Phân quyền thành công!";
} else {
    echo "Dữ liệu không hợp lệ!";
}
?>

<?php
require_once '../../config.php'; // Kết nối database

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // Lấy trạng thái hiện tại
    $query = mysqli_query($conn, "SELECT status FROM users WHERE user_id = '$user_id'");
    $row = mysqli_fetch_assoc($query);
    $new_status = ($row['status'] == 'active') ? 'inactive' : 'active';

    // Cập nhật trạng thái
    mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE user_id = '$user_id'");

    echo $new_status; // Trả về trạng thái mới
}
?>

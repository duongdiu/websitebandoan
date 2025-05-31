<?php
include '../../config.php'; // Kết nối CSDL

if (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);

    $query = "SELECT COUNT(*) AS total FROM foods WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    echo $row['total']; // Trả về số lượng món ăn hiện có trong danh mục
} else {
    echo "0"; // Nếu không có danh mục, trả về 0
}
?>

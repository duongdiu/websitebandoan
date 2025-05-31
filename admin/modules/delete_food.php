<?php

include '../../config.php'; // Kết nối CSDL

header('Content-Type: application/json; charset=UTF-8'); // Định dạng JSON

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['food_code'])) {
    $food_code = trim($_POST['food_code']); // Xóa khoảng trắng

    if (empty($food_code)) {
        echo json_encode(["status" => "error", "message" => "Mã món ăn không hợp lệ!"]);
        exit;
    }
    file_put_contents("debug_log.txt", "Food Code nhận: '" . $_POST['food_code'] . "'\n", FILE_APPEND);


    // Kiểm tra xem món ăn có tồn tại không
    $checkQuery = "SELECT image FROM foods WHERE food_code = ?";
    $stmtCheck = mysqli_prepare($conn, $checkQuery);

    if (!$stmtCheck) {
        echo json_encode(["status" => "error", "message" => "Lỗi truy vấn kiểm tra: " . mysqli_error($conn)]);
        exit;
    }

    mysqli_stmt_bind_param($stmtCheck, "s", $food_code);
    mysqli_stmt_execute($stmtCheck);
    $result = mysqli_stmt_get_result($stmtCheck);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo json_encode(["status" => "error", "message" => "Món ăn không tồn tại!"]);
        mysqli_stmt_close($stmtCheck);
        mysqli_free_result($result);
        exit;
    }

    // Xóa ảnh sản phẩm nếu có
    if (!empty($row['image'])) {
        $imagePath = "../../images/" . $row['image'];
        if (file_exists($imagePath) && !unlink($imagePath)) {
            echo json_encode(["status" => "error", "message" => "Lỗi khi xóa ảnh!"]);
            mysqli_stmt_close($stmtCheck);
            mysqli_free_result($result);
            exit;
        }
    }

    mysqli_stmt_close($stmtCheck);
    mysqli_free_result($result);

    // Xóa món ăn khỏi database
    $deleteQuery = "DELETE FROM foods WHERE food_code = ?";
    $stmtDelete = mysqli_prepare($conn, $deleteQuery);

    if (!$stmtDelete) {
        echo json_encode(["status" => "error", "message" => "Lỗi chuẩn bị truy vấn xóa: " . mysqli_error($conn)]);
        exit;
    }

    mysqli_stmt_bind_param($stmtDelete, "s", $food_code);
    if (mysqli_stmt_execute($stmtDelete)) {
        echo json_encode(["status" => "success", "message" => "Xóa món ăn thành công!", "food_code" => $food_code]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi khi xóa món ăn: " . mysqli_stmt_error($stmtDelete)]);
    }

    mysqli_stmt_close($stmtDelete);
} else {
    echo json_encode(["status" => "error", "message" => "Yêu cầu không hợp lệ!"]);
}
?>

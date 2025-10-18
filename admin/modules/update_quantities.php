<?php
include '../../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['so_luong']) || !is_array($_POST['so_luong'])) {
        echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ!"]);
        exit;
    }

    $updates = $_POST['so_luong'];
    $success = true;
    $updatedItems = [];

    foreach ($updates as $food_id => $quantity) {
        $food_id = intval($food_id);
        $quantity = intval($quantity);

        $query = "UPDATE foods SET so_luong='$quantity' WHERE food_id='$food_id'";
        if (mysqli_query($conn, $query)) {
            // Lấy lại thông tin để trả về
            $result = mysqli_query($conn, "SELECT food_id, food_code, name, so_luong FROM foods WHERE food_id='$food_id'");
            if ($row = mysqli_fetch_assoc($result)) {
                $updatedItems[] = $row;
            }
        } else {
            $success = false;
        }
    }

    if ($success) {
        echo json_encode([
            "status" => "success",
            "updated" => $updatedItems
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Có lỗi khi cập nhật dữ liệu!"]);
    }
}
?>

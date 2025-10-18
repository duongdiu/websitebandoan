<?php
session_start();
include '../../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id          = intval($_POST['id']);
    $title       = trim($_POST['title']);
    $code        = trim($_POST['code']);
    $description = $_POST['description'] ?? '';
    $discount    = floatval($_POST['discount']);
    $apply_type  = $_POST['apply_type'];
    $min_order   = ($apply_type === 'order') ? floatval($_POST['min_order_amount']) : 0;
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];
    $status      = $_POST['status'];
    $food_ids    = $_POST['food_ids'] ?? [];

    // === Upload ảnh nếu có ===
    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../images/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image_name;

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

            // Cập nhật có ảnh
            $stmt = $conn->prepare("UPDATE promotions 
                SET title=?, code=?, description=?, discount_percent=?, apply_type=?, min_order_amount=?, start_date=?, end_date=?, status=?, image=? 
                WHERE id=?");
            $stmt->bind_param(
                "sssdsdssssi",
                $title,
                $code,
                $description,
                $discount,
                $apply_type,
                $min_order,
                $start_date,
                $end_date,
                $status,
                $image_name,
                $id
            );
        } else {
            echo "error: Định dạng ảnh không hợp lệ!";
            exit;
        }
    } else {
        // Không upload ảnh mới → giữ ảnh cũ
        $stmt = $conn->prepare("UPDATE promotions 
            SET title=?, code=?, description=?, discount_percent=?, apply_type=?, min_order_amount=?, start_date=?, end_date=?, status=? 
            WHERE id=?");
        $stmt->bind_param(
            "sssdsdsssi",
            $title,
            $code,
            $description,
            $discount,
            $apply_type,
            $min_order,
            $start_date,
            $end_date,
            $status,
            $id
        );
    }

    if ($stmt->execute()) {
        // Xử lý bảng promotion_foods
        $conn->query("DELETE FROM promotion_foods WHERE promotion_id = $id");

        if ($apply_type === 'food' && !empty($food_ids) && is_array($food_ids)) {
            $pf_stmt = $conn->prepare("INSERT INTO promotion_foods (promotion_id, food_id) VALUES (?, ?)");
            foreach ($food_ids as $food_id) {
                $fid = intval($food_id);
                $pf_stmt->bind_param("ii", $id, $fid);
                $pf_stmt->execute();
            }
            $pf_stmt->close();
        }

        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "error: Dữ liệu không hợp lệ!";
}
?>

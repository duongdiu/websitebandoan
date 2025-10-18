<?php
session_start();
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $code        = trim($_POST['code'] ?? '');
    $description = $_POST['description'] ?? '';
    $discount    = floatval($_POST['discount'] ?? 0);
    $min_order   = floatval($_POST['min_order_amount'] ?? 0);
    $start_date  = $_POST['start_date'] ?? '';
    $end_date    = $_POST['end_date'] ?? '';
    $status      = "active";
    $apply_type  = $_POST['apply_type'] ?? 'order'; // mặc định order
    $food_ids    = $_POST['food_ids'] ?? [];

    // Xử lý upload ảnh
    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../images/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image_name;

        // Giới hạn loại file ảnh
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        } else {
            echo "error: Định dạng ảnh không hợp lệ!";
            exit;
        }
    }

    if ($title && $code && $discount && $start_date && $end_date) {
        $stmt = $conn->prepare("INSERT INTO promotions 
            (title, code, description, discount_percent, min_order_amount, start_date, end_date, status, apply_type, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "sssddsssss",
            $title,
            $code,
            $description,
            $discount,
            $min_order,
            $start_date,
            $end_date,
            $status,
            $apply_type,
            $image_name
        );

        if ($stmt->execute()) {
            $promotion_id = $stmt->insert_id;

            // Nếu là loại food → insert món ăn
            if ($apply_type === 'food' && !empty($food_ids) && is_array($food_ids)) {
                $pf_stmt = $conn->prepare("INSERT INTO promotion_foods (promotion_id, food_id) VALUES (?, ?)");
                foreach ($food_ids as $food_id) {
                    $fid = intval($food_id);
                    $pf_stmt->bind_param("ii", $promotion_id, $fid);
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
        echo "error: Vui lòng điền đầy đủ thông tin!";
    }
} else {
    echo "error: Phương thức không hợp lệ!";
}
?>

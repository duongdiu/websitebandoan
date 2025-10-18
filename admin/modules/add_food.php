<?php      
ob_start(); 
header('Content-Type: application/json; charset=UTF-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../config.php';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    if (!isset($_POST["name"], $_POST["description"], $_POST["price"], $_POST["category_id"], $_POST["so_luong"], $_FILES["image"])) {  
        echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ!"]);  
        exit;  
    }  

    $name = mysqli_real_escape_string($conn, trim($_POST["name"]));  
    $description = mysqli_real_escape_string($conn, trim($_POST["description"]));  
    $price = floatval($_POST["price"]);  
    $category_id = intval($_POST["category_id"]);  
    $so_luong = intval($_POST["so_luong"]);  

    // ✅ Các field dinh dưỡng
    $nguyen_lieu = mysqli_real_escape_string($conn, $_POST["nguyen_lieu"] ?? "");
    $calories = intval($_POST["calories"] ?? 0);
    $protein = floatval($_POST["protein"] ?? 0);
    $fat = floatval($_POST["fat"] ?? 0);
    $carbs = floatval($_POST["carbs"] ?? 0);
    $fiber = floatval($_POST["fiber"] ?? 0);
    $vitamins = mysqli_real_escape_string($conn, $_POST["vitamins"] ?? "");

    // Kiểm tra danh mục
    $query = "SELECT category_slug FROM categories WHERE category_id = ?";  
    $stmt = mysqli_prepare($conn, $query);  
    mysqli_stmt_bind_param($stmt, "i", $category_id);  
    mysqli_stmt_execute($stmt);  
    $result = mysqli_stmt_get_result($stmt);  

    if (!$row = mysqli_fetch_assoc($result)) {  
        echo json_encode(["status" => "error", "message" => "Danh mục không tồn tại!"]);  
        exit;  
    }  

    $category_slug = strtoupper($row['category_slug']);  
    $category_code = preg_replace('/[^A-Z]/', '', substr($category_slug, 0, 2));  

    // Đếm số lượng món ăn trong danh mục
    $query = "SELECT COUNT(*) AS total FROM foods WHERE category_id = ?";  
    $stmt = mysqli_prepare($conn, $query);  
    mysqli_stmt_bind_param($stmt, "i", $category_id);  
    mysqli_stmt_execute($stmt);  
    $result = mysqli_stmt_get_result($stmt);  
    $row = mysqli_fetch_assoc($result);  
    $count = $row['total'] + 1;  

    $food_code = $category_code . str_pad($count, 2, "0", STR_PAD_LEFT);  

    // Upload ảnh
    $target_dir = "../../images/";  
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }  

    $image_name = time() . "_" . basename($_FILES["image"]["name"]);  
    $image_path = $target_dir . $image_name;  
    $image_db_path = $image_name;  

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {  
        echo json_encode(["status" => "error", "message" => "Lỗi khi tải ảnh lên!"]);  
        exit;  
    }  

    // ✅ Thêm đủ các cột mới
    $sql = "INSERT INTO foods 
        (food_code, name, description, price, category_id, image, so_luong, 
         nguyen_lieu, calories, protein, fat, carbs, fiber, vitamins) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";  

    $stmt = mysqli_prepare($conn, $sql);  
    mysqli_stmt_bind_param($stmt, "sssdisssidddss", 
        $food_code, $name, $description, $price, $category_id, $image_db_path, $so_luong,
        $nguyen_lieu, $calories, $protein, $fat, $carbs, $fiber, $vitamins
    );  

    if (mysqli_stmt_execute($stmt)) {  
        echo json_encode([
            "status" => "success",  
            "message" => "Thêm món ăn thành công!",  
            "food_code" => $food_code  
        ]);  
    } else {  
        echo json_encode(["status" => "error", "message" => "Lỗi SQL: " . mysqli_stmt_error($stmt)]);  
    }  
    exit;
}  
ob_end_clean();
?>

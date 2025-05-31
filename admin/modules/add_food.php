<?php    
ob_start(); // Bắt đầu buffer để tránh in lỗi hoặc khoảng trắng trước JSON
header('Content-Type: application/json; charset=UTF-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../config.php';  

// Bật báo lỗi để kiểm tra nếu có vấn đề
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    header('Content-Type: application/json; charset=UTF-8');  

    if (!isset($_POST["name"], $_POST["description"], $_POST["price"], $_POST["category_id"], $_FILES["image"])) {  
        echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ!"]);  
        exit;  
    }  

    $name = trim($_POST["name"]);  
    $description = trim($_POST["description"]);  
    $price = floatval($_POST["price"]);  
    $category_id = intval($_POST["category_id"]);  

    $name = mysqli_real_escape_string($conn, $name);  
    $description = mysqli_real_escape_string($conn, $description);  

    // Kiểm tra danh mục có tồn tại không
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

    // Tạo mã món ăn
    $food_code = $category_code . str_pad($count, 2, "0", STR_PAD_LEFT);  

    // Đường dẫn ảnh
    $target_dir = "../../images/";  
    if (!is_dir($target_dir)) {  
        mkdir($target_dir, 0777, true);  
    }  

    $image_name = time() . "_" . basename($_FILES["image"]["name"]);  
    $image_path = $target_dir . $image_name;  
    $image_db_path = $image_name;  

    // Kiểm tra và lưu ảnh
    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {  
        echo json_encode(["status" => "error", "message" => "Lỗi khi tải ảnh lên!"]);  
        exit;  
    }  

    // Thêm dữ liệu vào database
    $sql = "INSERT INTO foods (food_code, name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?, ?)";  
    $stmt = mysqli_prepare($conn, $sql);  

    if (!$stmt) {  
        echo json_encode(["status" => "error", "message" => "Lỗi chuẩn bị truy vấn SQL!"]);  
        exit;  
    }  

    mysqli_stmt_bind_param($stmt, "sssdis", $food_code, $name, $description, $price, $category_id, $image_db_path);  

    if (mysqli_stmt_execute($stmt)) {  
        $response = [  
            "status" => "success",  
            "message" => "Thêm món ăn thành công!",  
            "food_code" => $food_code,  
            "name" => $name,  
            "description" => $description,  
            "price" => $price,  
            "category_id" => $category_id,  
            "image" => $image_db_path  
        ];  
    } else {  
        $response = [  
            "status" => "error",  
            "message" => "Lỗi khi thêm dữ liệu: " . mysqli_stmt_error($stmt),  
            "sqlstate" => mysqli_sqlstate($conn)  
        ];  
    }  

    mysqli_stmt_close($stmt);  

    // Xuất JSON và kiểm tra lỗi JSON
    $json_response = json_encode($response, JSON_UNESCAPED_UNICODE);
    if ($json_response === false) {
        echo json_encode(["status" => "error", "message" => "Lỗi JSON: " . json_last_error_msg()]);
    } else {
        echo $json_response;
    }

    flush(); // Đẩy dữ liệu ra ngay lập tức
    exit;
    

    
}  
ob_end_clean();
?>

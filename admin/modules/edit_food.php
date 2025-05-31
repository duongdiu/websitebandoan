<?php
include '../../config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_code = $_POST['food_code'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // Xử lý upload ảnh mới
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_path = "../../images" . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
        
        // Cập nhật ảnh trong database
        $update_query = "UPDATE foods SET name='$name', description='$description', price='$price', category_id='$category_id', image='$image_name' WHERE food_code='$food_code'";
    } else {
        // Không cập nhật ảnh
        $update_query = "UPDATE foods SET name='$name', description='$description', price='$price', category_id='$category_id' WHERE food_code='$food_code'";
    }

    if (mysqli_query($conn, $update_query)) {
        echo json_encode([
            "status" => "success",
            "food_code" => $food_code,
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "category_id" => $category_id,
            "image" => $image_name ?? "" // Trả về tên ảnh mới (nếu có)
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi khi cập nhật dữ liệu!"]);
    }
}
?>

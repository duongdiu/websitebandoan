<?php 
include '../../config.php';
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_code = $_POST['food_code'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $so_luong = intval($_POST['so_luong'] ?? 0);

    // ✅ Các field dinh dưỡng
    $nguyen_lieu = mysqli_real_escape_string($conn, $_POST["nguyen_lieu"] ?? "");
    $calories = intval($_POST["calories"] ?? 0);
    $protein = floatval($_POST["protein"] ?? 0);
    $fat = floatval($_POST["fat"] ?? 0);
    $carbs = floatval($_POST["carbs"] ?? 0);
    $fiber = floatval($_POST["fiber"] ?? 0);
    $vitamins = mysqli_real_escape_string($conn, $_POST["vitamins"] ?? "");

    $update_query = "";

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_path = "../../images/" . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);

        $update_query = "UPDATE foods SET 
            name='$name', description='$description', price='$price', category_id='$category_id', 
            so_luong='$so_luong', image='$image_name',
            nguyen_lieu='$nguyen_lieu', calories='$calories', protein='$protein', 
            fat='$fat', carbs='$carbs', fiber='$fiber', vitamins='$vitamins'
            WHERE food_code='$food_code'";
    } else {
        $update_query = "UPDATE foods SET 
            name='$name', description='$description', price='$price', category_id='$category_id', 
            so_luong='$so_luong',
            nguyen_lieu='$nguyen_lieu', calories='$calories', protein='$protein', 
            fat='$fat', carbs='$carbs', fiber='$fiber', vitamins='$vitamins'
            WHERE food_code='$food_code'";
    }

    if (mysqli_query($conn, $update_query)) {
        echo json_encode([
            "status" => "success",
            "message" => "Cập nhật thành công!",
            "food_code" => $food_code
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi khi cập nhật dữ liệu!"]);
    }
}
?>

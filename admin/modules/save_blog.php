<?php
session_start();
include '../../config.php'; // Kết nối CSDL

// Kiểm tra nếu người dùng gửi form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    // Xử lý ảnh
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']); // Tạo tên file tránh trùng
        $target = "../../images/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    // Thêm bài viết mới
    if ($id == 0) {
        $sql = "INSERT INTO blogs (title, content, image, created_at) VALUES ('$title', '$content', '$image', NOW())";
    } else {
        // Cập nhật bài viết
        if (!empty($image)) {
            $sql = "UPDATE blogs SET title='$title', content='$content', image='$image' WHERE id=$id";
        } else {
            $sql = "UPDATE blogs SET title='$title', content='$content' WHERE id=$id";
        }
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Lưu thành công!'); window.location.href = 'blogs.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi lưu bài viết!');</script>";
    }
}
?>

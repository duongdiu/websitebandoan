<?php
session_start();
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!preg_match('/^[a-zA-ZÀ-ỹ0-9\s.,-]+$/', $title)) {
        echo json_encode(['success' => false, 'message' => 'Tiêu đề không hợp lệ.']);
        exit;
    }

    if (strlen($content) < 10) {
        echo json_encode(['success' => false, 'message' => 'Nội dung phải có ít nhất 10 ký tự.']);
        exit;
    }

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['image']['name']);
        $targetPath = "../../images/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    $stmt = $conn->prepare("INSERT INTO blogs (title, image, content) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $imageName, $content);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không thể thêm bài viết.']);
    }
}
?>

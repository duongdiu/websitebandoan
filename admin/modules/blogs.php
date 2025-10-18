

<?php

include '../../config.php'; // Đảm bảo config.php nằm ở root hoặc điều chỉnh đường dẫn
include '../check_admin.php';
// Kiểm tra kết nối CSDL
if (!$conn) {
    die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}

// Xử lý yêu cầu AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $id = $_POST['id'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image = '';

    // Kiểm tra dữ liệu đầu vào
    if (empty($title) || strlen($content) < 10) {
        echo json_encode(['success' => false, 'message' => 'Tiêu đề hoặc nội dung không hợp lệ!']);
        exit;
    }

    // Xử lý upload ảnh
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
         $upload_dir = "../../images/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true); // Tạo thư mục nếu chưa tồn tại
        }
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $image;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            error_log("Upload failed: " . print_r($_FILES, true) . " to " . $target_path);
            echo json_encode(['success' => false, 'message' => 'Lỗi khi upload ảnh: ' . print_r(error_get_last(), true)]);
            exit;
        }
        error_log("Uploaded file: " . $target_path);
    }

    if ($id == '') {
        // Thêm mới
        $query = "INSERT INTO blogs (title, image, content, created_at) VALUES (?, ?, ?, NOW())";
        if ($stmt = $conn->prepare($query)) {
            $stmt->bind_param("sss", $title, $image, $content);
            if ($stmt->execute()) {
                $new_id = $stmt->insert_id;
                echo json_encode([
                    'success' => true,
                    'action' => 'add',
                    'data' => [
                        'id' => $new_id,
                        'title' => htmlspecialchars($title),
                        'image' => $image,
                        'content' => htmlspecialchars($content),
                        'created_at' => date('Y-m-d H:i:s')
                    ]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm bài viết: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị truy vấn: ' . $conn->error]);
        }
    } else {
        // Cập nhật
        if ($image != '') {
            // Xóa ảnh cũ nếu có
            $old_image_query = "SELECT image FROM blogs WHERE id = ?";
            $old_stmt = $conn->prepare($old_image_query);
            $old_stmt->bind_param("i", $id);
            $old_stmt->execute();
            $old_result = $old_stmt->get_result();
            if ($old_row = $old_result->fetch_assoc() && !empty($old_row['image']) && file_exists("../images/" . $old_row['image'])) {
                unlink("../images/" . $old_row['image']);
            }
            $old_stmt->close();

            $query = "UPDATE blogs SET title=?, image=?, content=? WHERE id=?";
            if ($stmt = $conn->prepare($query)) {
                $stmt->bind_param("sssi", $title, $image, $content, $id);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị truy vấn: ' . $conn->error]);
                exit;
            }
        } else {
            $query = "UPDATE blogs SET title=?, content=? WHERE id=?";
            if ($stmt = $conn->prepare($query)) {
                $stmt->bind_param("ssi", $title, $content, $id);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị truy vấn: ' . $conn->error]);
                exit;
            }
        }
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'action' => 'edit',
                'data' => [
                    'id' => $id,
                    'title' => htmlspecialchars($title),
                    'image' => $image,
                    'content' => htmlspecialchars($content)
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật bài viết: ' . $stmt->error]);
        }
        $stmt->close();
    }
    exit;
}

// Xử lý xóa bài viết
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    header('Content-Type: application/json');
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE['id'] ?? '';
    if (!is_numeric($id)) {
        echo json_encode(['success' => false, 'message' => 'ID không hợp lệ!']);
        exit;
    }
    $query = "DELETE FROM blogs WHERE id = ?";
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode([
                'success' => $stmt->affected_rows > 0,
                'action' => 'delete',
                'id' => $id
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa bài viết: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị truy vấn: ' . $conn->error]);
    }
    exit;
}

// Lấy danh sách bài viết
$result = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài viết</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .add-btn {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .add-btn:hover {
            background-color: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }
        th {
            background-color: rgb(225, 44, 27);
            color: white;
            font-size: 15px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s;
        }
        td img {
            border-radius: 6px;
            width: 100px;
            height: auto;
            box-shadow: 1px 1px 5px rgba(0,0,0,0.2);
        }
        th:nth-child(1), td:nth-child(1) { width: 5%; }
        th:nth-child(2), td:nth-child(2) { width: 20%; text-align: left; padding-left: 10px; }
        th:nth-child(3), td:nth-child(3) { width: 15%; }
        th:nth-child(4), td:nth-child(4) { width: 25%; }
        th:nth-child(5), td:nth-child(5) { width: 15%; }
        th:nth-child(6), td:nth-child(6) { width: 20%; }
        .edit-btn, .delete-btn {
            display: inline-block;
            padding: 6px 12px;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            margin: 2px;
        }
        .edit-btn {
            background-color: #ffc107;
            color: black;
        }
        .edit-btn:hover {
            background-color: #e0a800;
            box-shadow: 0 0 5px rgba(255,193,7,0.6);
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c82333;
            box-shadow: 0 0 5px rgba(220,53,69,0.6);
        }
        #overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 99;
        }
       #popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    width: 500px;
    max-width: 90%;
    max-height: 70vh; /* Giới hạn chiều cao tối đa là 70% viewport height */
    overflow-y: auto; /* Thêm thanh cuộn dọc khi nội dung dài */
    z-index: 100;

}
        #popup h3 {
            margin-bottom: 10px;
            text-align: center;
        }
        #popup label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        #popup input, #popup textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        #popup button {
            margin-top: 10px;
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        #popup button:hover {
            background-color: #0056b3;
        }
        #popup button[type="button"] {
            background-color: #dc3545;
        }
        #popup button[type="button"]:hover {
            background-color: #c82333;
        }
        #current-image {
            margin-top: 10px;
            text-align: center;
        }
        #current-image img {
            max-width: 100%;
            height: auto;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>QUẢN LÝ BÀI VIẾT</h2>
    <button class="add-btn" onclick="openPopup()">+ Thêm bài viết</button>

    <table id="blog-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Ảnh</th>
                <th>Nội dung</th>
                <th>Ngày đăng</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr data-id="<?php echo $row['id']; ?>">
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><img src="../images/<?php echo $row['image']; ?>" alt="Ảnh bài viết"></td>
                <td><?php echo substr(htmlspecialchars($row['content']), 0, 80) . '...'; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <button class="edit-btn" onclick="editPost(<?php echo $row['id']; ?>, '<?php echo addslashes(htmlspecialchars($row['title'])); ?>', '<?php echo $row['image']; ?>', '<?php echo addslashes(htmlspecialchars($row['content'])); ?>')">✏️Sửa</button>
                    <button class="delete-btn" onclick="deletePost(<?php echo $row['id']; ?>)">🗑️ Xóa</button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div id="overlay"></div>
    <div id="popup">
        <h3>Thêm/Sửa Bài Viết</h3>
        <form id="blog-form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="blog-id">
            <label>Tiêu đề:</label>
            <input type="text" name="title" id="blog-title" required>
            <label>Ảnh:</label>
            <input type="file" name="image" id="blog-image">
            <div id="current-image"></div>
            <label>Nội dung:</label>
            <textarea name="content" id="blog-content" required rows="10"></textarea>
            <button type="submit" id="save-btn">Lưu</button>
            <button type="button" onclick="closePopup()">Hủy</button>
        </form>
    </div>

    <script>
        function openPopup() {
            $('#overlay').fadeIn();
            $('#popup').fadeIn();
            $('#blog-id').val('');
            $('#blog-title').val('');
            $('#blog-content').val('');
            $('#current-image').html('');
            $('#popup h3').text('Thêm Bài Viết');
        }

        function closePopup() {
            $('#overlay').fadeOut();
            $('#popup').fadeOut();
        }

        function editPost(id, title, image, content) {
            $('#overlay').fadeIn();
            $('#popup').fadeIn();
            $('#blog-id').val(id);
            $('#blog-title').val(title);
            $('#blog-content').val(content);
            $('#popup h3').text('Sửa Bài Viết');
            if (image) {
                $('#current-image').html('<p>Ảnh hiện tại:</p><img src="../images/' + image + '" alt="Ảnh hiện tại">');
            } else {
                $('#current-image').html('');
            }
        }

        function deletePost(id) {
            if (!confirm('Bạn có chắc muốn xóa bài viết này?')) return;
            $.ajax({
                url: '<?php echo $_SERVER['PHP_SELF']; ?>',
                type: 'DELETE',
                data: 'id=' + id,
                success: function(response) {
                    if (response.success) {
                        alert('Xóa bài viết thành công!');
                        $('tr[data-id="' + id + '"]').remove();
                    } else {
                        alert(response.message || 'Lỗi khi xóa bài viết!');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Lỗi: ' + error);
                }
            });
        }

        $(document).ready(function() {
            $('#blog-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                $.ajax({
                    url: '<?php echo $_SERVER['PHP_SELF']; ?>',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            alert(response.action === 'add' ? 'Thêm bài viết thành công!' : 'Cập nhật bài viết thành công!');
                            let data = response.data;
                            let newRow = `
                                <tr data-id="${data.id}">
                                    <td>${data.id}</td>
                                    <td>${data.title}</td>
                                    <td>${data.image ? `<img src="../images/${data.image}" alt="Ảnh bài viết">` : 'Không có ảnh'}</td>
                                    <td>${data.content.substring(0, 80) + '...'}</td>
                                    <td>${data.created_at || new Date().toISOString().slice(0, 19).replace('T', ' ')}</td>
                                    <td>
                                        <button class="edit-btn" onclick="editPost(${data.id}, '${data.title.replace(/'/g, "\\'")}', '${data.image}', '${data.content.replace(/'/g, "\\'")}')">✏️Sửa</button>
                                        <button class="delete-btn" onclick="deletePost(${data.id})">🗑️ Xóa</button>
                                    </td>
                                </tr>
                            `;
                            if (response.action === 'add') {
                                $('#blog-table tbody').prepend(newRow);
                            } else {
                                $(`tr[data-id="${data.id}"]`).replaceWith(newRow);
                            }
                            closePopup();
                        } else {
                            alert(response.message || 'Lỗi khi lưu bài viết!');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Lỗi: ' + error);
                    }
                });
            });
        });
    </script>
</body>
</html>
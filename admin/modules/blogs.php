<?php
session_start();
include '../../config.php'; // Kết nối CSDL
// Kiểm tra xem có yêu cầu xóa bài viết không
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Xóa bài viết khỏi cơ sở dữ liệu
    $query = "DELETE FROM blogs WHERE id = ?";
    
    // Chuẩn bị câu lệnh
    if ($stmt = $conn->prepare($query)) {
        // Liên kết tham số và thực thi câu lệnh
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        // Kiểm tra xem có xóa thành công không
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Xóa bài viết thành công!');</script>";
        } else {
            echo "<script>alert('Không thể xóa bài viết. Vui lòng thử lại.');</script>";
        }

        $stmt->close();
    }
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
        /* Định dạng chung */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f4f4f4;
        }

        /* Tiêu đề */
        h2 {
    text-align: center;
    color: #343a40;
    margin-bottom: 20px;
    font-weight: bold;
}
        /* Nút thêm bài viết */
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
        }

        button:hover {
            background-color: #218838;
        }

        /* Bảng bài viết */
        /* Bảng bài viết */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

/* Header bảng */
th {
    background-color:rgb(225, 44, 27);
    color: white;
    padding: 14px;
    text-align: center;
    font-size: 16px;
}

/* Ô dữ liệu */
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

/* Hàng xen kẽ */
tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Hiệu ứng hover */
tr:hover {
    background-color: #f1f1f1;
    transition: 0.3s;
}

/* Căn chỉnh ảnh */
td img {
    border-radius: 5px;
    width: 100px;
    height: auto;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

/* Điều chỉnh kích thước cột */
th:nth-child(1),
td:nth-child(1) {
    width: 5%;
}

th:nth-child(2),
td:nth-child(2) {
    width: 30%;
    text-align: left;
    padding-left: 10px;
}

th:nth-child(3),
td:nth-child(3) {
    width: 15%;
}

th:nth-child(4),
td:nth-child(4) {
    width: 20%;
}

th:nth-child(5),
td:nth-child(5) {
    width: 20%;
}

/* Định dạng lại nút trong bảng */
td button, td a {
    margin: 2px;
}


        /* Popup */
        #popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
            width: 400px;
            max-width: 90%;
        }

        #popup h3 {
            margin-bottom: 10px;
        }

        #popup label {
            display: block;
            margin-top: 10px;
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
        }

        #popup button:hover {
            background-color: #0056b3;
        }

        /* Nút hủy */
        #popup button[type="button"] {
            background-color: #dc3545;
        }

        #popup button[type="button"]:hover {
            background-color: #c82333;
        }

        /* Ảnh xem trước */
        #preview-img {
            display: block;
            width: 100px;
            margin-top: 10px;
        }
        /* Nút Xóa */
/* Nút Sửa */
.edit-btn {
    background-color: #ffc107;
    color: black;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 5px;
    font-size: 14px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.edit-btn:hover {
    background-color: #e0a800;
    box-shadow: 0px 0px 5px rgba(255, 193, 7, 0.6);
}

/* Nút Xóa */
.delete-btn {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 5px;
    font-size: 14px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.delete-btn:hover {
    background-color: #c82333;
    box-shadow: 0px 0px 5px rgba(220, 53, 69, 0.6);
}

/* Biểu tượng */
.btn-icon {
    margin-right: 5px;
}


    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Quản lý bài viết</h2>
    <button onclick="openPopup()">Thêm bài viết</button>
    <table>
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Ảnh</th>
            <th>Nội dung</th>
            <th>Ngày đăng</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><img src="../images/<?php echo $row['image']; ?>" width="100"></td>
            <td><?php echo substr(htmlspecialchars($row['content']), 0, 100) . '...'; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <button class="edit-btn" onclick="editPost(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['title']); ?>', '<?php echo $row['image']; ?>', '<?php echo htmlspecialchars($row['content']); ?>')">Sửa</button>
                <a href="#" class="delete-btn" onclick="deletePost(<?php echo $row['id']; ?>); return false;">Xóa</a>

            </td>
        </tr>
        <?php } ?>
    </table>

    <div id="popup" style="display: none;">
        <form id="blog-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="blog-id">

            <label>Tiêu đề:</label>
            <input type="text" name="title" id="blog-title" required>
            <span class="error-message" id="title-error"></span>

            <label>Ảnh:</label>
            <input type="file" name="image" id="blog-image">

            <label>Nội dung:</label>
            <textarea name="content" id="blog-content" required></textarea>
            <span class="error-message" id="content-error"></span>

            <button type="submit" id="save-btn">Lưu</button>
            <button type="button" onclick="closePopup()">Hủy</button>
        </form>
    </div>

    <script>
        function openPopup() {
    $('#popup').show();
    $('#blog-id').val('');
    $('#blog-title').val('');
    $('#blog-content').val('');
    $('#title-error').text('');
    $('#content-error').text('');
    $('#blog-form').off('submit').on('submit', function(event) {
        event.preventDefault();
        submitForm('modules/add_blog.php');
    });
}
function deletePost(id) {
    if (!confirm('Bạn có chắc muốn xóa bài viết này?')) return;

    fetch('modules/delete_blog.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Xóa bài viết thành công!');
            reloadCurrentModule(); // Tải lại danh sách mà không tải lại trang
        } else {
            alert(data.message || 'Đã xảy ra lỗi!');
        }
    })
    .catch(error => console.error('Lỗi:', error));
}

function editPost(id, title, image, content) {
    $('#popup').show();
    $('#blog-id').val(id);
    $('#blog-title').val(title);
    $('#blog-content').val(content);
    $('#title-error').text('');
    $('#content-error').text('');
    $('#blog-form').off('submit').on('submit', function(event) {
        event.preventDefault();
        submitForm('modules/edit_blog.php');
    });
}

function closePopup() {
    $('#popup').hide();
}

function submitForm(url) {
    const title = $('#blog-title').val().trim();
    const content = $('#blog-content').val().trim();
    const image = $('#blog-image')[0].files[0];
    let hasError = false;

    if (!/^[a-zA-ZÀ-ỹ0-9\s.,-]+$/.test(title)) {
        $('#title-error').text('Tiêu đề không được chứa ký tự đặc biệt.');
        hasError = true;
    } else {
        $('#title-error').text('');
    }

    if (content.length < 10) {
        $('#content-error').text('Nội dung phải có ít nhất 10 ký tự.');
        hasError = true;
    } else {
        $('#content-error').text('');
    }

    if (hasError) return;

    const formData = new FormData();
    formData.append('id', $('#blog-id').val());
    formData.append('title', title);
    formData.append('content', content);
    if (image) formData.append('image', image);

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thao tác thành công!');
            closePopup();
            reloadCurrentModule(); // Cập nhật danh sách bài viết mà không tải lại trang
        } else {
            alert(data.message || 'Đã xảy ra lỗi!');
        }
    })
    .catch(error => console.error('Lỗi:', error));
}


        function isValidTitle(title) {
            return /^[a-zA-ZÀ-ỹ0-9\s.,-]+$/.test(title.trim());
        }

        function isValidContent(content) {
            return content.trim().length >= 10;
        }

        $(document).ready(function() {
            $('#blog-title').on('input', function() {
                if (!isValidTitle(this.value)) {
                    $('#title-error').text('Tiêu đề không được chứa ký tự đặc biệt!');
                } else {
                    $('#title-error').text('');
                }
            });

            $('#blog-content').on('input', function() {
                if (!isValidContent(this.value)) {
                    $('#content-error').text('Nội dung phải có ít nhất 10 ký tự.');
                } else {
                    $('#content-error').text('');
                }
            });

            $('#blog-form').on('submit', function(e) {
                var title = $('#blog-title').val().trim();
                var content = $('#blog-content').val().trim();
                var valid = true;

                if (!isValidTitle(title)) {
                    $('#title-error').text('Tiêu đề không được chứa ký tự đặc biệt!');
                    valid = false;
                }

                if (!isValidContent(content)) {
                    $('#content-error').text('Nội dung phải có ít nhất 10 ký tự.');
                    valid = false;
                }

                if (!valid) {
                    e.preventDefault();
                }
            });
        });
    </script>
   
</body>
</html>

<?php   
session_start();


include '../../config.php'; // Kết nối CSDL  

// Biến thông báo  
$message = '';  

// Xóa đánh giá  
// Xử lý xóa đánh giá
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']); // Chuyển đổi ID về số nguyên để tránh SQL Injection

    $sql = "DELETE FROM reviews WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "success"; // Trả về thông báo thành công
    } else {
        echo "Lỗi khi xóa đánh giá!";
    }

    $stmt->close();
    $conn->close();
    exit(); // Kết thúc script
}
//Phản hồi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply']) && isset($_POST['review_id'])) {
    $reply = trim($_POST['reply']);
    $review_id = intval($_POST['review_id']);

    if ($reply === '') {
        echo "Vui lòng nhập phản hồi hợp lệ.";
        exit();
    } else {
        $sql = "UPDATE reviews SET reply = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("si", $reply, $review_id);
            if ($stmt->execute()) {
                echo "success"; // Phản hồi thành công
            } else {
                echo "Lỗi cập nhật phản hồi!";
            }
        }
    }
    exit(); // Kết thúc xử lý AJAX
}

// Lấy danh sách đánh giá từ CSDL  
$result = mysqli_query($conn, "SELECT reviews.*, orders.fullname   
                               FROM reviews   
                               JOIN orders ON reviews.order_id = orders.order_id   
                               ORDER BY reviews.created_at DESC");  
?>  


<!DOCTYPE html>  
<html lang="vi">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Quản lý đánh giá</title>  
    <style>  
        body {  
            font-family: Arial, sans-serif;  
            margin: 20px;  
            background-color: #f4f4f4;  
        }  
        h2 {  
            text-align: center;  
            color: #333;  
        }  
        table {  
            width: 100%;  
            border-collapse: collapse;  
            background: #fff;  
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);  
            border-radius: 8px;  
            overflow: hidden;  
        }  
        th, td {  
            padding: 12px;  
            text-align: left;  
            border-bottom: 1px solid #ddd;  
        }  
        th {  
            background: rgb(224, 82, 16);  
            color: white;  
        }  
        tr:hover {  
            background-color: #f1f1f1;  
        }  
        form {  
            display: flex;  
            gap: 5px;  
        }  
        input[type="text"] {  
            padding: 5px;  
            width: 150px;  
            border: 1px solid #ccc;  
            border-radius: 5px;  
        }  
        button {  
            background: #28a745;  
            color: white;  
            border: none;  
            padding: 5px 10px;  
            cursor: pointer;  
            border-radius: 5px;  
        }  
        button:hover {  
            background: #218838;  
        }  
        a {  
            text-decoration: none;  
            color: #dc3545;  
            font-weight: bold;  
        }  
        a:hover {  
            color: #c82333;  
        }  
    </style>  
</head>  
<body>  
    <h2>Quản lý đánh giá</h2>  
    <?php if ($message) : ?>  
            <p class="alert alert-info text-center"><?php echo $message; ?></p>  
        <?php endif; ?>
  
    <table>  
        <tr>  
            <th>ID</th>  
            <th>Đơn hàng</th>  
            <th>Khách hàng</th>  
            <th>Đánh giá</th>  
            <th>Bình luận</th>  
            <th style="width: 150px;">Ngày tạo</th> 
            <th>Phản hồi</th>  
            <th>Hành động</th>  
        </tr>  
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>  
        <tr>  
            <td><?php echo 'ĐG' . $row['id']; ?></td>    
            <td><?php echo 'ĐH' . $row['order_id']; ?></td>  
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>  
            <td><?php echo htmlspecialchars($row['rating']); ?>/5</td>  
            <td><?php echo htmlspecialchars($row['comment']); ?></td>  
            <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
            <td>  
                <?= !empty($row['reply']) ? htmlspecialchars($row['reply']) : 'Chưa phản hồi' ?>  
            </td>  
            <td>  
            <form class="reply-form" method="post">
    <input type="hidden" name="review_id" value="<?= htmlspecialchars($row['id']) ?>">
    <input type="text" name="reply" placeholder="Nhập phản hồi" required>
    <button type="submit">Gửi</button>
</form>
<button class="btn btn-danger btn-sm delete-review" data-id="<?= htmlspecialchars($row['id']) ?>">Xóa</button> 
                    </td>   
        </tr>  
        <?php } ?>  
    </table>  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
     // Xử lý xóa đánh giá bằng AJAX
     $(".delete-review").click(function () {
        if (!confirm("Bạn có chắc chắn muốn xóa đánh giá này?")) return;

        var reviewId = $(this).data("id");

        $.ajax({
            type: "GET",
            url: "modules/reviews.php",
            data: { delete_id: reviewId },
            success: function (response) {
                if (response.trim() === "success") {
                    alert("Đánh giá đã bị xóa!");
                    reloadCurrentModule();
                } else {
                    alert(response);
                }
            },
            error: function () {
                alert("Lỗi khi xóa đánh giá!");
            }
        });
    });

    
    $(document).ready(function () {
        $(".reply-form").submit(function (event) {
            event.preventDefault(); // Ngăn form gửi đi và tải lại trang

            var form = $(this);
            var formData = form.serialize(); // Lấy dữ liệu từ form

            $.ajax({
                type: "POST",
                url: "modules/reviews.php",
                data: formData,
                success: function (response) {
                    if (response.trim() === "success") {
                        alert("Phản hồi đã gửi thành công!");
                        reloadCurrentModule(); // Chỉ load lại module hiện tại
                    } else {
                        alert(response); // Hiển thị lỗi nếu có
                    }
                },
                error: function () {
                    alert("Lỗi khi gửi phản hồi!");
                }
            });
        });
    });
    
</script>


</body>  
</html>  
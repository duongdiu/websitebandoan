<?php
session_start();
include '../../config.php';

// Xóa khuyến mãi
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM promotions WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: promotions.php");
    exit();
}

// Lấy danh sách khuyến mãi
$result = $conn->query("SELECT * FROM promotions ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Khuyến mãi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
       /* Tiêu đề */
h2 {
    text-align: center;
    color: #343a40;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Bảng */
.table {
    border-collapse: collapse;
    width: 100%;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.table thead th {
    background-color: rgb(245, 78, 32);
    color: white;
    text-align: center;
    padding: 12px;
    font-weight: bold;
}

.table tbody tr:hover {
    background-color: #ffe6cc;
}

.table th, .table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.table-bordered th, .table-bordered td {
    border: 1px solid #ddd;
}

/* Nút */
.btn {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn-warning {
    background-color: #ffcc00;
    color: black;
}

.btn-warning:hover {
    background-color: #ff9900;
}

.btn-danger {
    background-color: #ff3300;
    color: white;
}

.btn-danger:hover {
    background-color: #cc0000;
}

/* Modal */
.modal-dialog {
    max-width: 600px;
    margin: auto;
}

.modal-content {
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    animation: fadeIn 0.3s ease-in-out;
}

.modal-header {
    background: rgb(221, 75, 17);
    color: white;
    border-radius: 15px 15px 0 0;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: none;
}

.modal-title-pro {
    font-size: 24px;
    font-weight: 600;
    color: aliceblue;
}

.btn-close-pro {
    font-size: 1rem;
    color: white;
    text-shadow: 0 0 3px rgba(0, 0, 0, 0.5);
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 15px;
    background: transparent;
    border: none;
}

.btn-close-pro:hover {
    opacity: 0.8;
}

.modal-body {
    padding: 20px;
}

/* Form */
.form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 5px;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #ced4da;
    padding: 12px;
    font-size: 16px;
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}



/* Kiểm tra xem có class nào gây lỗi không */
button {
    min-width: auto !important;
}
.btn-close {
    width: auto !important;
    height: auto !important;
    min-width: auto !important;
    padding: 5px !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
}

/* Hiệu ứng xuất hiện */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
</head>
<body>
<div class="container mt-4">
    <h2>Danh sách Khuyến mãi</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPromoModal" style="width: auto;">  
    ➕Thêm Khuyến mãi  
</button>  

    <!-- Modal Thêm Khuyến mãi -->
    <div class="modal fade" id="addPromoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100">Thêm Khuyến Mãi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <div class="modal-body">
                    <form id="addPromoForm">
                        <!-- Thêm phần tử lỗi dưới mỗi trường -->
<div class="mb-3">
    <label for="title" class="form-label">Tiêu đề</label>
    <input type="text" class="form-control" id="title" name="title" required>
    <span class="text-danger" id="titleError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="code" class="form-label">Mã khuyến mãi</label>
    <input type="text" class="form-control" id="code" name="code" required>
    <span class="text-danger" id="codeError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="description" class="form-label">Mô tả</label>
    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    <span class="text-danger" id="descriptionError"></span>
</div>

<div class="mb-3">
    <label for="discount" class="form-label">Giảm giá (%)</label>
    <input type="number" class="form-control" id="discount" name="discount" required>
    <span class="text-danger" id="discountError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="start_date" class="form-label">Ngày bắt đầu</label>
    <input type="date" class="form-control" id="start_date" name="start_date" required>
    <span class="text-danger" id="startDateError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="end_date" class="form-label">Ngày kết thúc</label>
    <input type="date" class="form-control" id="end_date" name="end_date" required>
    <span class="text-danger" id="endDateError"></span> <!-- Phần tử lỗi -->
</div>

                        <button type="submit" class="btn btn-success-pro">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Mã Code</th>
                <th>Mô tả</th>
                <th>Giảm (%)</th>
                <th>Ngày bắt đầu</th>
                <th>Ngày kết thúc</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                <td><?php echo 'KM' . $row['id']; ?></td>  
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['code']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo $row['discount_percent']; ?>%</td>
                    <td><?php echo (new DateTime($row['start_date']))->format('d-m-Y'); ?></td>  
                    <td><?php echo (new DateTime($row['end_date']))->format('d-m-Y'); ?></td>  
                    <td><?php echo $row['status'] ? 'Hoạt động' : 'Ngừng'; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm edit-btn"
                                data-id="<?= $row['id'] ?>"
                                data-title="<?= htmlspecialchars($row['title']) ?>"
                                data-code="<?= htmlspecialchars($row['code']) ?>"
                                data-description="<?= htmlspecialchars($row['description']) ?>"
                                data-discount="<?= $row['discount_percent'] ?>"
                                data-start_date="<?= $row['start_date'] ?>"
                                data-end_date="<?= $row['end_date'] ?>"
                                data-status="<?= $row['status'] ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#editPromoModal">✏ Sửa</button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id'] ?>">🗑 Xóa</button>

</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<!-- Modal Sửa Khuyến mãi -->
<div class="modal fade" id="editPromoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center w-100">Chỉnh sửa Khuyến Mãi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>
            <div class="modal-body">
                <form id="editPromoForm">
                    <input type="hidden" id="edit_id" name="id">
                    <!-- Thêm phần tử lỗi dưới mỗi trường -->
<div class="mb-3">
    <label for="title" class="form-label">Tiêu đề</label>
    <input type="text" class="form-control" id="title" name="title" required>
    <span class="text-danger" id="titleError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="code" class="form-label">Mã khuyến mãi</label>
    <input type="text" class="form-control" id="code" name="code" required>
    <span class="text-danger" id="codeError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="edit_description" class="form-label">Mô tả</label>
    <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
    <span class="text-danger" id="descriptionError"></span>
</div>
<div class="mb-3">
    <label for="discount" class="form-label">Giảm giá (%)</label>
    <input type="number" class="form-control" id="discount" name="discount" required>
    <span class="text-danger" id="discountError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="start_date" class="form-label">Ngày bắt đầu</label>
    <input type="date" class="form-control" id="start_date" name="start_date" required>
    <span class="text-danger" id="startDateError"></span> <!-- Phần tử lỗi -->
</div>
<div class="mb-3">
    <label for="end_date" class="form-label">Ngày kết thúc</label>
    <input type="date" class="form-control" id="end_date" name="end_date" required>
    <span class="text-danger" id="endDateError"></span> <!-- Phần tử lỗi -->
</div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-control" id="edit_status" name="status">
                            <option value="1">Hoạt động</option>
                            <option value="0">Ngừng</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
    // Validate form thêm khuyến mãi
    $('#addPromoForm').submit(function(event) {
        event.preventDefault();

        // Reset các thông báo lỗi cũ
        $('.text-danger').text('');

        // Lấy giá trị từ các trường
        var title = $('#title').val().trim();
        var code = $('#code').val().trim();
        var discount = $('#discount').val().trim();
        var startDate = new Date($('#start_date').val());
        var endDate = new Date($('#end_date').val());

        var isValid = true;

        // Kiểm tra các trường trống và hiển thị lỗi dưới trường nhập
        if (title === "") {
            $('#titleError').text("Vui lòng nhập tiêu đề.");
            isValid = false;
        }

        if (code === "") {
            $('#codeError').text("Vui lòng nhập mã khuyến mãi.");
            isValid = false;
        }

        if (discount === "") {
            $('#discountError').text("Vui lòng nhập giảm giá.");
            isValid = false;
        } else if (isNaN(discount) || discount <= 0) {
            $('#discountError').text("Giảm giá phải là một số dương.");
            isValid = false;
        }

        if (startDate === "Invalid Date") {
            $('#startDateError').text("Vui lòng chọn ngày bắt đầu.");
            isValid = false;
        }

        if (endDate === "Invalid Date") {
            $('#endDateError').text("Vui lòng chọn ngày kết thúc.");
            isValid = false;
        } else if (endDate <= startDate) {
            $('#endDateError').text("Ngày kết thúc phải lớn hơn ngày bắt đầu.");
            isValid = false;
        }

        // Kiểm tra Tiêu đề không chứa ký tự đặc biệt
        var specialCharsRegex = /[!@#$^&*(),.?":{}|<>]/;
        if (specialCharsRegex.test(title)) {
            $('#titleError').text("Tiêu đề không được chứa ký tự đặc biệt.");
            isValid = false;
        }

        // Nếu tất cả hợp lệ, gửi AJAX
        if (isValid) {
            $.ajax({
                url: "modules/add_promotion.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#addPromoModal').modal('hide');
                    $('#addPromoForm')[0].reset();
                    reloadCurrentModule(); // Tải lại danh sách khuyến mãi mà không reload trang
                }
            });
        }
    });

    // Thêm sự kiện input để kiểm tra và hiển thị thông báo lỗi khi người dùng nhập sai
    $('#title').on('input', function() {
        var title = $(this).val().trim();
        if (title === "") {
            $('#titleError').text("Vui lòng nhập tiêu đề.");
        } else if (/[!@#$^&*(),.?":{}|<>]/.test(title)) {
            $('#titleError').text("Tiêu đề không được chứa ký tự đặc biệt.");
        } else {
            $('#titleError').text('');
        }
    });

    $('#code').on('input', function() {
        var code = $(this).val().trim();
        if (code === "") {
            $('#codeError').text("Vui lòng nhập mã khuyến mãi.");
        } else {
            $('#codeError').text('');
        }
    });

    $('#discount').on('input', function() {
        var discount = $(this).val().trim();
        if (discount === "") {
            $('#discountError').text("Vui lòng nhập giảm giá.");
        } else if (isNaN(discount) || discount <= 0) {
            $('#discountError').text("Giảm giá phải là một số dương.");
        } else {
            $('#discountError').text('');
        }
    });

    $('#start_date').on('input', function() {
        var startDate = new Date($(this).val());
        if (startDate === "Invalid Date") {
            $('#startDateError').text("Vui lòng chọn ngày bắt đầu.");
        } else {
            $('#startDateError').text('');
        }
    });

    $('#end_date').on('input', function() {
        var endDate = new Date($(this).val());
        var startDate = new Date($('#start_date').val());
        if (endDate === "Invalid Date") {
            $('#endDateError').text("Vui lòng chọn ngày kết thúc.");
        } else if (endDate <= startDate) {
            $('#endDateError').text("Ngày kết thúc phải lớn hơn ngày bắt đầu.");
        } else {
            $('#endDateError').text('');
        }
    });
});
$(document).ready(function() {
    // Khi nhấn nút "Sửa"
    $('.edit-btn').click(function() {
        var id = $(this).data('id');
        var title = $(this).data('title');
        var code = $(this).data('code');
        var description = $(this).data('description');
        var discount = $(this).data('discount');
        var startDate = $(this).data('start_date');
        var endDate = $(this).data('end_date');
        var status = $(this).data('status');

        // Đặt dữ liệu vào modal sửa
        $('#edit_id').val(id);
        $('#editPromoModal #title').val(title);
        $('#editPromoModal #code').val(code);
        $('#editPromoModal #description').val(description);
        $('#editPromoModal #discount').val(discount);
        $('#editPromoModal #start_date').val(startDate);
        $('#editPromoModal #end_date').val(endDate);
        $('#editPromoModal #edit_status').val(status);
    });

    // Xử lý cập nhật khuyến mãi
    $('#editPromoForm').submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: "modules/edit_promotion.php", // API cập nhật
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                $('#editPromoModal').modal('hide');
                reloadCurrentModule(); // Tải lại danh sách khuyến mãi
            }
        });
    });
});
$(document).on('click', '.delete-btn', function(e) {
    e.preventDefault(); // Ngăn chặn load lại trang

    if (confirm("Bạn có chắc chắn muốn xóa?")) {
        var id = $(this).data('id'); // Lấy ID từ button

        $.ajax({
            url: "modules/delete_promotion.php",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if (response.trim() === "success") {
                    alert("Xóa thành công!");
                    reloadCurrentModule(); // Gọi hàm để reload lại module hiện tại
                } else {
                    alert("Lỗi khi xóa!");
                }
            },
            error: function() {
                alert("Lỗi kết nối!");
            }
        });
    }
});

</script>
<script>
$(document).ready(function() {
    $('#addPromoForm').submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: "modules/add_promotion.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                $('#addPromoModal').modal('hide');
                $('#addPromoForm')[0].reset();
                reloadCurrentModule(); // Tải lại danh sách khuyến mãi mà không reload trang
            }
        });
    });
});
</script>
</body>
</html>

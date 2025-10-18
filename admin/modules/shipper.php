<?php

include '../../config.php';
include '../check_admin.php';
// Lấy danh sách shipper
$shipper_query = "SELECT * FROM shippers";
$shippers = $conn->query($shipper_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Shipper</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style> /* Căn giữa modal và làm nổi bật */
    h2 {
    text-align: center;
    color: #343a40;
    margin-bottom: 20px;
    font-weight: bold;
}
.modal-content {
    border-radius: 12px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}

/* Header của modal */
.modal-header {
    background:rgb(231, 147, 30);
    color: white;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    display: flex;
    justify-content: center;

}


/* Định dạng bảng shipper */
.table {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.table th {
    background:rgb(233, 70, 21);
    color: white;
    text-align: center;
}

.table td {
    text-align: center;
    vertical-align: middle;
}

/* Căn chỉnh button */
.btn {
    border-radius: 8px;
    transition: 0.3s;
}

.btn:hover {
    opacity: 0.8;
}

/* Button close nhỏ gọn */
.btn-close {
    width: auto !important;
    height: auto !important;
    padding: 5px !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
}

/* Căn chỉnh form */
.form-control {
    border-radius: 6px;
    padding: 10px;
    border: 1px solid #ccc;
}

/* Định dạng modal */
.modal-body {
    padding: 20px;
}
</style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">Danh sách Shipper</h2>
        <button class="btn btn-primary mb-3" onclick="openAddModal()">➕ Thêm Shipper</button>
        <table class="table table-bordered" id="shipperTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Số điện thoại</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $shippers->fetch_assoc()) { ?>
                    <tr id="row_<?php echo $row['id']; ?>">
                        <td><?php echo 'SH'. $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['status'] == 'active' ? 'Hoạt động' : 'Ngừng hoạt động'; ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', '<?php echo $row['phone']; ?>', '<?php echo $row['status']; ?>')">✏ Sửa</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteShipper(<?php echo $row['id']; ?>)">🗑 Xóa</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Thêm Shipper -->
    <div class="modal fade" id="addShipperModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100">Thêm Shipper</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addShipperForm">
                        <label>Họ và Tên:</label>
                        <input type="text" id="add_name" class="form-control" required>
                        <label>Số điện thoại:</label>
                        <input type="text" id="add_phone" class="form-control" required>
                        <label>Trạng thái:</label>
                        <select id="add_status" class="form-control">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng hoạt động</option>
                        </select>
                        <br>
                        <button type="submit" class="btn btn-primary">Thêm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Sửa Shipper -->
    <div class="modal fade" id="editShipperModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100">Chỉnh sửa Shipper</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editShipperForm">
                        <input type="hidden" id="edit_shipper_id">
                        <label>Tên:</label>
                        <input type="text" id="edit_name" class="form-control" required>
                        <label>Số điện thoại:</label>
                        <input type="text" id="edit_phone" class="form-control" required>
                        <label>Trạng thái:</label>
                        <select id="edit_status" class="form-control">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng hoạt động</option>
                        </select>
                        <br>
                        <button type="submit" class="btn btn-success">Cập nhật</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            var modal = new bootstrap.Modal(document.getElementById('addShipperModal'));
            modal.show();
        }
        $(document).ready(function () {
    // Hàm kiểm tra tên hợp lệ (cho phép chữ cái có dấu, không có ký tự đặc biệt)
    function isValidName(name) {
        return /^[a-zA-ZÀ-ỹ\s]+$/.test(name.trim());
    }

    // Hàm kiểm tra số điện thoại (chỉ chứa đúng 10 số)
    function isValidPhone(phone) {
        return /^[0-9]{10}$/.test(phone);
    }

    // Kiểm tra khi nhập vào ô "Họ và Tên"
    $("#add_name, #edit_name").on("input", function () {
        let name = $(this).val();
        let errorSpan = $(this).next(".error-message");

        if (!isValidName(name)) {
            if (errorSpan.length === 0) {
                $(this).after('<span class="error-message text-danger">Tên không chứa số hoặc ký tự đặc biệt.</span>');
            }
        } else {
            errorSpan.remove(); // Xóa lỗi nếu hợp lệ
        }
    });

    // Kiểm tra khi nhập vào ô "Số điện thoại"
    $("#add_phone, #edit_phone").on("input", function () {
        let phone = $(this).val();
        let errorSpan = $(this).next(".error-message");

        if (!isValidPhone(phone)) {
            if (errorSpan.length === 0) {
                $(this).after('<span class="error-message text-danger">Số điện thoại phải có đúng 10 chữ số.</span>');
            }
        } else {
            errorSpan.remove(); // Xóa lỗi nếu hợp lệ
        }
    });

    // Xử lý Submit Form Thêm Shipper
    $("#addShipperForm").submit(function (event) {
        if ($(".error-message").length > 0) {
            event.preventDefault(); // Ngăn gửi nếu còn lỗi
        }
    });

    // Xử lý Submit Form Chỉnh sửa Shipper
    $("#editShipperForm").submit(function (event) {
        if ($(".error-message").length > 0) {
            event.preventDefault();
        }
    });
});


        function openEditModal(id, name, phone, status) {
            $("#edit_shipper_id").val(id);
            $("#edit_name").val(name);
            $("#edit_phone").val(phone);
            $("#edit_status").val(status);

            var modal = new bootstrap.Modal(document.getElementById('editShipperModal'));
            modal.show();
        }

        $("#addShipperForm").submit(function (e) {
            e.preventDefault();
            $.post("modules/add_shipper.php", {
                name: $("#add_name").val(),
                phone: $("#add_phone").val(),
                status: $("#add_status").val()
            },function (data) {
        $("#addShipperModal").modal("hide");

        // Gọi hàm reload lại module hiện tại
        reloadCurrentModule();
            });
        });

        $("#editShipperForm").submit(function (e) {
            e.preventDefault();
            $.post("modules/edit_shipper.php", {
                shipper_id: $("#edit_shipper_id").val(),
                name: $("#edit_name").val(),
                phone: $("#edit_phone").val(),
                status: $("#edit_status").val()
            }, function (data) {
        $("#editShipperModal").modal("hide");

        // Gọi hàm reload lại module hiện tại
        reloadCurrentModule();
            });
        });

        function deleteShipper(id) {
            if (confirm("Bạn có chắc muốn xóa shipper này?")) {
                $.post("delete_shipper.php", { shipper_id: id }, function () {
                    $("#row_" + id).remove();
                });
            }
        }
        
    </script>
</body>
</html>

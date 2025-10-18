<?php

include '../../config.php';
include '../check_admin.php';
// XÓA nhân viên (xóa cả staff và users)
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Lấy user_id trước
    $stmt = $conn->prepare("SELECT user_id FROM staff WHERE staff_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    if ($user_id) {
        // Xóa staff trước
        $stmtDel = $conn->prepare("DELETE FROM staff WHERE staff_id = ?");
        $stmtDel->bind_param("i", $id);
        $stmtDel->execute();

        // Xóa user liên kết
        $stmtUser = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmtUser->bind_param("i", $user_id);
        $stmtUser->execute();
    }

    header("Location: staff.php");
    exit();
}

// LẤY danh sách nhân viên
$sql = "
SELECT s.staff_id, s.full_name, s.phone, s.address, s.hire_date, s.status AS staff_status,
       u.email, u.status AS user_status
FROM staff AS s
JOIN users AS u ON s.user_id = u.user_id
ORDER BY s.staff_id DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý nhân viên</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        h2 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .container-box {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            padding: 20px;
        }
        .table thead th {
            background-color: #e1671a;
            color: white;
            text-align: center;
        }
        .table tbody tr:hover {
            background-color: #ffe6cc;
        }
        .table td, .table th {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container-box">
    <h2>DANH SÁCH NHÂN VIÊN</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addStaffModal">➕ Thêm nhân viên</button>

    <!-- BẢNG DANH SÁCH NHÂN VIÊN -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Ngày vào</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['staff_id'] ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= date("d-m-Y", strtotime($row['hire_date'])) ?></td>
                <td>
                    <?= $row['staff_status'] === 'active' ? '<span class="badge bg-success">Hoạt động</span>' : '<span class="badge bg-secondary">Ngừng</span>' ?>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm edit-btn"
                        data-id="<?= $row['staff_id'] ?>"
                        data-name="<?= htmlspecialchars($row['full_name']) ?>"
                        data-email="<?= htmlspecialchars($row['email']) ?>"
                        data-phone="<?= htmlspecialchars($row['phone']) ?>"
                        data-address="<?= htmlspecialchars($row['address']) ?>"
                        data-status="<?= $row['staff_status'] ?>"
                        data-hire="<?= $row['hire_date'] ?>"
                        data-bs-toggle="modal"
                        data-bs-target="#editStaffModal">✏ Sửa</button>
                    <a href="?delete_id=<?= $row['staff_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa nhân viên này?')">🗑 Xóa</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL THÊM NHÂN VIÊN -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm nhân viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addStaffForm">
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" class="form-control" name="address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" name="hire_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL SỬA NHÂN VIÊN -->
<div class="modal fade" id="editStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Sửa nhân viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editStaffForm">
                    <input type="hidden" name="staff_id" id="edit_staff_id">
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="full_name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Không sửa)</label>
                        <input type="email" class="form-control" id="edit_email" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="phone" id="edit_phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" class="form-control" name="address" id="edit_address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" name="hire_date" id="edit_hire">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status" id="edit_status">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    // Gán dữ liệu vào form edit
    $('.edit-btn').click(function () {
        $('#edit_staff_id').val($(this).data('id'));
        $('#edit_name').val($(this).data('name'));
        $('#edit_email').val($(this).data('email'));
        $('#edit_phone').val($(this).data('phone'));
        $('#edit_address').val($(this).data('address'));
        $('#edit_hire').val($(this).data('hire'));
        $('#edit_status').val($(this).data('status'));
    });

    // Submit form thêm
    $('#addStaffForm').submit(function (e) {
        e.preventDefault();
        $.post('modules/add_staff.php', $(this).serialize(), function (data) {
            alert(data);
            location.reload();
        });
    });

    // Submit form sửa
    $('#editStaffForm').submit(function (e) {
        e.preventDefault();
        $.post('modules/edit_staff.php', $(this).serialize(), function (data) {
            alert(data);
            location.reload();
        });
    });
});
</script>
</body>
</html>

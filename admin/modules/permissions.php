<?php 

include '../../config.php'; // kết nối CSDL
include '../check_admin.php';

// Lấy danh sách nhân viên (users)
$staff_query = "SELECT u.user_id, s.full_name
                FROM users u
                JOIN staff s ON u.user_id = s.user_id";
$staff_result = $conn->query($staff_query);

// Lấy danh sách quyền
$permissions_query = "SELECT * FROM permissions";
$permissions_result = $conn->query($permissions_query);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phân quyền nhân viên</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            color: #333;
        }
        label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }
        select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 25px;
            font-size: 15px;
            outline: none;
            transition: all .3s;
        }
        select:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0,123,255,0.4);
        }
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }
        .checkbox-item {
            background: #fafafa;
            border: 1px solid #e0e0e0;
            padding: 15px 18px;
            border-radius: 12px;
            transition: all .2s;
        }
        .checkbox-item:hover {
            background: #f1f7ff;
            border-color: #007bff;
            transform: translateY(-2px);
        }
        .checkbox-item input {
            margin-right: 10px;
        }
        .checkbox-item label strong {
            font-size: 15px;
            color: #222;
        }
        .checkbox-item label small {
            color: #666;
            font-size: 13px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: all .3s;
        }
        .btn:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        .btn:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Phân quyền cho nhân viên</h2>

    <!-- Chọn nhân viên -->
    <label for="staffSelect">Chọn nhân viên:</label>
    <select id="staffSelect">
        <option value="">-- Chọn nhân viên --</option>
        <?php while ($staff = $staff_result->fetch_assoc()) { ?>
            <option value="<?= $staff['user_id'] ?>"><?= $staff['full_name'] ?></option>
        <?php } ?>
    </select>

    <!-- Danh sách quyền -->
    <div class="checkbox-group" id="permissionsList">
        <?php while ($perm = $permissions_result->fetch_assoc()) { ?>
            <div class="checkbox-item">
                <input type="checkbox" class="permissionCheckbox" value="<?= $perm['permission_id'] ?>" id="perm_<?= $perm['permission_id'] ?>">
                <label for="perm_<?= $perm['permission_id'] ?>">
                    <strong><?= $perm['display_name'] ?></strong><br>
                    <small><?= $perm['description'] ?></small>
                </label>
            </div>
        <?php } ?>
    </div>

    <!-- Nút lưu -->
    <div style="text-align:center;">
        <button class="btn" id="saveBtn">💾 Lưu phân quyền</button>
    </div>
</div>

<script>
$(document).ready(function() {
    // Khi chọn nhân viên -> load quyền đã được gán
    $('#staffSelect').change(function() {
        let userId = $(this).val();
        $('.permissionCheckbox').prop('checked', false); // reset checkbox

        if (userId !== '') {
            $.get('modules/get_user_permissions.php', { user_id: userId }, function(data) {
                let permissions = JSON.parse(data);
                permissions.forEach(function(permId) {
                    $('#perm_' + permId).prop('checked', true);
                });
            });
        }
    });

    // Lưu quyền
    $('#saveBtn').click(function() {
        let userId = $('#staffSelect').val();
        if (userId === '') {
            alert('⚠️ Vui lòng chọn nhân viên!');
            return;
        }

        let selectedPermissions = [];
        $('.permissionCheckbox:checked').each(function() {
            selectedPermissions.push($(this).val());
        });

        $.post('modules/save_permissions.php', { user_id: userId, permissions: selectedPermissions }, function(response) {
            alert(response);
        });
    });
});
</script>
</body>
</html>

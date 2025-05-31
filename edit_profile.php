<?php
session_start();
include 'config.php';


// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra nếu người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Bạn phải đăng nhập!']);
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT name, email, phone, address, gender, dob FROM users WHERE user_id = ? AND role = 'customer'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    // Cập nhật thông tin
    $update_sql = "UPDATE users SET name=?, phone=?, address=?, gender=?, dob=? WHERE user_id=? AND role='customer'";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssssi", $name, $phone, $address, $gender, $dob, $user_id);

    if ($update_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Cập nhật thành công!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi cập nhật!']);
    }
    exit();
}
include 'header.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Chỉnh sửa thông tin</title>
    <style>
   /* Thiết lập chung */
/* Container chính */
.container {
    max-width: 600px;
    margin: 20px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

/* Tiêu đề */
h2 {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #333;
}

/* Nhãn */
label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
    color: #444;
}

/* Ô nhập liệu và dropdown */
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: border 0.3s;
}

input:focus, select:focus {
    border-color: #28a745;
    outline: none;
}

/* Căn chỉnh các trường theo hàng */
.form-group {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.form-group .form-field {
    flex: 1;
    min-width: 250px;
}

/* Nút cập nhật */
.btn-save {
    background: #28a745;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-save:hover {
    background: #218838;
}

/* Form đổi mật khẩu */
.password-section {
    margin-top: 30px;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background: #f9f9f9;
}
.error-message {
    color: red;
    font-size: 14px;
    margin-top: 5px;
    display: block;
}
.error {
    border-color: red !important;
}
.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-size: 16px;
    text-align: center;
}

.alert.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
    </style>
</head>
<body>

<div class="container">
    <h2>Thông Tin Cá Nhân</h2>
    <div id="alert-message"></div>
    <form id="profile-form" method="POST">
        <div class="form-group">
            <div class="form-field">
                <label for="name">Tên:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-field">
                <label for="phone">Số điện thoại:</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <div class="form-field">
            <label for="dob">Ngày sinh:</label>
            <input type="date" id="dob" name="dob" value="<?= $user['dob']; ?>">
            </div>
            <div class="form-field">
                <label for="gender">Giới tính:</label>
                <select id="gender" name="gender">
                    <option value="Nam" <?= ($user['gender'] == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                    <option value="Nữ" <?= ($user['gender'] == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                    <option value="Khác" <?= ($user['gender'] == 'Khác') ? 'selected' : ''; ?>>Khác</option>
                </select>
            </div>
        </div>

        <label for="address">Địa chỉ:</label>
                <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address']); ?>" required>

        <button type="submit" class="btn-save">Cập nhật</button>
    </form>
    
    <div class="password-section">
        <h2>Đổi Mật Khẩu</h2>
        <form id="password-form" action="change_password.php" method="POST">
            <label for="old_password">Mật khẩu cũ:</label>
            <input type="password" id="old_password" name="old_password" required>

            <label for="new_password">Mật khẩu mới:</label>
            <input type="password" id="new_password" name="new_password" required>

            <label for="confirm_password">Xác nhận mật khẩu mới:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit" class="btn-save">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    function validateName(name) {
        return /^[a-zA-ZÀ-ỹ\s]+$/.test(name.trim());
    }

    function validatePhone(phone) {
        return /^[0-9]{10,11}$/.test(phone);
    }

    function validateAddress(address) {
        return address.trim().length > 0;
    }

    function validateDOB(dob) {
        let dobDate = new Date(dob);
        let today = new Date();
        return dob && dobDate < today;
    }

    function validatePassword(password) {
        return password.length >= 8;
    }

    function showError(input, message) {
        let error = input.nextElementSibling;
        if (!error || !error.classList.contains("error-message")) {
            error = document.createElement("span");
            error.classList.add("error-message");
            input.parentNode.appendChild(error);
        }
        error.textContent = message;
        input.classList.add("error");
    }

    function clearError(input) {
        let error = input.nextElementSibling;
        if (error && error.classList.contains("error-message")) {
            error.remove();
        }
        input.classList.remove("error");
    }

    // Xử lý submit form cập nhật thông tin người dùng
    document.querySelector("#profile-form")?.addEventListener("submit", function (event) {
        event.preventDefault(); // Ngừng gửi form theo cách mặc định

        let isValid = true;
        let name = document.querySelector("#name");
        let phone = document.querySelector("#phone");
        let address = document.querySelector("#address");
        let dob = document.querySelector("#dob");

        // Kiểm tra từng trường
        if (!validateName(name.value)) {
            showError(name, "Họ và tên chỉ được chứa chữ cái!");
            isValid = false;
        } else {
            clearError(name);
        }

        if (!validatePhone(phone.value)) {
            showError(phone, "Số điện thoại không hợp lệ!");
            isValid = false;
        } else {
            clearError(phone);
        }

        if (!validateAddress(address.value)) {
            showError(address, "Địa chỉ không được để trống!");
            isValid = false;
        } else {
            clearError(address);
        }

        if (!validateDOB(dob.value)) {
            showError(dob, "Ngày sinh không hợp lệ!");
            isValid = false;
        } else {
            clearError(dob);
        }

        if (isValid) {
            // Gửi dữ liệu form qua AJAX nếu hợp lệ
            let formData = new FormData(document.querySelector("#profile-form"));

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "edit_profile.php", true);

            // Xử lý phản hồi từ server
            xhr.onload = function() {
    console.log(xhr.responseText); // Kiểm tra dữ liệu trả về từ server
    if (xhr.status === 200) {
        let response = JSON.parse(xhr.responseText);
        let alertDiv = document.createElement("div");
        alertDiv.classList.add("alert");
        if (response.success) {
            alertDiv.classList.add("success");
            alertDiv.textContent = response.message;
        } else {
            alertDiv.classList.add("error");
            alertDiv.textContent = response.message;
        }
        document.querySelector(".container").prepend(alertDiv);

        setTimeout(function () {
            alertDiv.style.transition = "opacity 0.5s";
            alertDiv.style.opacity = "0";
            setTimeout(() => alertDiv.remove(), 500);
        }, 3000);
    } else {
        let alertDiv = document.createElement("div");
        alertDiv.classList.add("alert", "error");
        alertDiv.textContent = "Có lỗi xảy ra, vui lòng thử lại!";
        document.querySelector(".container").prepend(alertDiv);

        setTimeout(function () {
            alertDiv.style.transition = "opacity 0.5s";
            alertDiv.style.opacity = "0";
            setTimeout(() => alertDiv.remove(), 500);
        }, 3000);
    }
};
            // Gửi request
            xhr.send(formData);
        }
    });

    // Xử lý submit form đổi mật khẩu
    document.querySelector("#password-form")?.addEventListener("submit", function (event) {
        event.preventDefault(); // Ngừng gửi form theo cách mặc định

        let isValid = true;

        let oldPassword = document.querySelector("#old_password");
        let newPassword = document.querySelector("#new_password");
        let confirmPassword = document.querySelector("#confirm_password");

        if (!validatePassword(newPassword.value)) {
            showError(newPassword, "Mật khẩu phải có ít nhất 8 ký tự!");
            isValid = false;
        } else {
            clearError(newPassword);
        }

        if (confirmPassword.value !== newPassword.value) {
            showError(confirmPassword, "Mật khẩu xác nhận không khớp!");
            isValid = false;
        } else {
            clearError(confirmPassword);
        }

        if (isValid) {
            // Gửi dữ liệu form qua AJAX nếu hợp lệ
            let formData = new FormData(document.querySelector("#password-form"));

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "change_password.php", true);

            // Xử lý phản hồi từ server
            xhr.onload = function() {
                if (xhr.status === 200) {
                    let response = JSON.parse(xhr.responseText);
                    // Hiển thị thông báo thành công hoặc lỗi
                    let alertDiv = document.createElement("div");
                    alertDiv.classList.add("alert");
                    if (response.success) {
                        alertDiv.classList.add("success");
                        alertDiv.textContent = response.message;
                    } else {
                        alertDiv.classList.add("error");
                        alertDiv.textContent = response.message;
                    }
                    document.querySelector(".container").prepend(alertDiv);

                    // Ẩn thông báo sau 3 giây
                    setTimeout(function () {
                        alertDiv.style.transition = "opacity 0.5s";
                        alertDiv.style.opacity = "0";
                        setTimeout(() => alertDiv.remove(), 500);
                    }, 3000);
                } else {
                    // Xử lý khi có lỗi trong việc gửi request
                    let alertDiv = document.createElement("div");
                    alertDiv.classList.add("alert", "error");
                    alertDiv.textContent = "Có lỗi xảy ra, vui lòng thử lại!";
                    document.querySelector(".container").prepend(alertDiv);

                    // Ẩn thông báo sau 3 giây
                    setTimeout(function () {
                        alertDiv.style.transition = "opacity 0.5s";
                        alertDiv.style.opacity = "0";
                        setTimeout(() => alertDiv.remove(), 500);
                    }, 3000);
                }
            };

            // Gửi request
            xhr.send(formData);
        }
    });
});
</script>


</body>
</html>

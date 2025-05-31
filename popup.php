<div id="loginPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('loginPopup')">&times;</span>
        <h2>Đăng Nhập</h2>
        <?php if (isset($_SESSION['login_error'])): ?>
    <p style="color: red; text-align:center; font-weight:bold;">
        <?php echo $_SESSION['login_error']; ?>
    </p>
    <?php unset($_SESSION['login_error']); ?>
<?php endif; ?>

        <form id="login-form" action="login.php" method="POST">
            <label for="login-email">Email</label>
            <input type="email" id="login-email" name="email" placeholder="Nhập email của bạn" required>

            <label for="login-password">Mật khẩu</label>
            <input type="password" id="login-password" name="password" placeholder="Nhập mật khẩu" required>

            <button type="submit">Đăng nhập</button>
        </form>
        <p>Chưa có tài khoản? <a href="#" onclick="switchPopup('registerPopup')">Đăng ký ngay</a></p>
    </div>
</div>

<!-- Popup Đăng Ký -->
<div id="registerPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('registerPopup')">&times;</span>
        <h2>Đăng Ký</h2>
        <form action="register.php" method="POST" class="register-form">
            <div class="form-column">
                <label>Họ và tên:</label>
                <input type="text" name="name" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Mật khẩu:</label>
                <input type="password" name="password" required>

                <label>Số điện thoại:</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-column">
                <label>Địa chỉ:</label>
                <input type="text" name="address" required>

                <label>Ngày sinh:</label>
                <input type="date" name="dob" required>

                <label>Giới tính:</label>
                <select name="gender">
                    <option value="male">Nam</option>
                    <option value="female">Nữ</option>
                    <option value="other">Khác</option>
                </select>
            </div>
            <button type="submit">Đăng ký</button>
        </form>
        <p>Đã có tài khoản? <a href="#" onclick="switchPopup('loginPopup')">Đăng nhập ngay</a></p>
    </div>
</div>
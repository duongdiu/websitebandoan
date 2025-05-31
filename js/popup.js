document.addEventListener("DOMContentLoaded", function () {
    // Hàm mở popup
    function openPopup(id) {
        document.querySelectorAll('.popup').forEach(popup => popup.style.display = "none");
        let popup = document.getElementById(id);
        if (popup) popup.style.display = "flex";
    }

    // Hàm đóng popup
    function closePopup(id) {
        let popup = document.getElementById(id);
        if (popup) popup.style.display = "none";
    }

    // Kiểm tra định dạng nhập
    function validateName(name) {
        const regex = /^[a-zA-ZÀ-ỹ\s]+$/;
        return regex.test(name.trim());
    }

    function validateEmail(email) {
        const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        return regex.test(email);
    }

    function validatePhone(phone) {
        const regex = /^[0-9]{10,11}$/;
        return regex.test(phone);
    }

    function validatePassword(password) {
        return password.length >= 8;
    }

    // Hiển thị lỗi ngay dưới ô nhập
    function showError(input, message) {
        let errorContainer = input.nextElementSibling;
        if (!errorContainer || !errorContainer.classList.contains("error-message")) {
            errorContainer = document.createElement("span");
            errorContainer.classList.add("error-message");
            input.parentNode.insertBefore(errorContainer, input.nextSibling);
        }
        errorContainer.textContent = message;
        input.classList.add("error");
    }

    // Xóa lỗi khi nhập đúng
    function clearError(input) {
        let errorContainer = input.nextElementSibling;
        if (errorContainer && errorContainer.classList.contains("error-message")) {
            errorContainer.textContent = "";
        }
        input.classList.remove("error");
    }

    // Gán sự kiện kiểm tra từng ô nhập
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', function () {
            let value = this.value.trim();

            if (this.name === "name" && !validateName(value)) {
                showError(this, "Họ và tên chỉ được chứa chữ cái!");
            } else if (this.name === "email" && !validateEmail(value)) {
                showError(this, "Email không hợp lệ!");
            } else if (this.name === "phone" && !validatePhone(value)) {
                showError(this, "Số điện thoại không hợp lệ!");
            } else if (this.name === "password" && !validatePassword(value)) {
                showError(this, "Mật khẩu phải có ít nhất 8 ký tự!");
            } else if (this.name === "confirmPassword") {
                let password = document.querySelector('input[name="password"]').value;
                if (value !== password) {
                    showError(this, "Mật khẩu xác nhận không khớp!");
                } else {
                    clearError(this);
                }
            } else {
                clearError(this);
            }
        });
    });

    // Kiểm tra form đăng nhập
    document.querySelector("#login-form")?.addEventListener("submit", function (event) {
        event.preventDefault();
        let email = document.querySelector("#login-email");
        let password = document.querySelector("#login-password");

        if (validateEmail(email.value) && validatePassword(password.value)) {
            this.submit();
        } else {
            showError(email, "Email không hợp lệ!");
            showError(password, "Mật khẩu phải có ít nhất 8 ký tự!");
        }
    });

    // Kiểm tra form đăng ký
    document.querySelector("#register-form")?.addEventListener("submit", function (event) {
        event.preventDefault();
        let name = document.querySelector('input[name="name"]');
        let email = document.querySelector('input[name="email"]');
        let phone = document.querySelector('input[name="phone"]');
        let password = document.querySelector('input[name="password"]');
        let confirmPassword = document.querySelector('input[name="confirmPassword"]');

        if (
            validateName(name.value) &&
            validateEmail(email.value) &&
            validatePhone(phone.value) &&
            validatePassword(password.value) &&
            password.value === confirmPassword.value
        ) {
            this.submit();
        } else {
            showError(name, "Họ và tên chỉ được chứa chữ cái!");
            showError(email, "Email không hợp lệ!");
            showError(phone, "Số điện thoại không hợp lệ!");
            showError(password, "Mật khẩu phải có ít nhất 8 ký tự!");
            showError(confirmPassword, "Mật khẩu xác nhận không khớp!");
        }
    });
});

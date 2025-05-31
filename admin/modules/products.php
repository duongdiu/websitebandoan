<?php
include '../../config.php'; // Kết nối CSDL
?>
<script>
// Hàm hiển thị thông báo lỗi
function showError(inputElement, message) {
    let errorElement = inputElement.nextElementSibling;
    if (!errorElement || !errorElement.classList.contains('error-message')) {
        errorElement = document.createElement('span');
        errorElement.classList.add('error-message');
        inputElement.parentNode.appendChild(errorElement);
    }
    errorElement.textContent = message;
    inputElement.classList.add('error');
}

// Hàm xóa thông báo lỗi
function clearError(inputElement) {
    let errorElement = inputElement.nextElementSibling;
    if (errorElement && errorElement.classList.contains('error-message')) {
        errorElement.textContent = '';
    }
    inputElement.classList.remove('error');
}

// Validation form Thêm Món ăn
$("#add_name, #add_desc, #add_price, #add_category, #add_image").on('input', function() {
    var inputElement = $(this)[0];
    clearError(inputElement); // Clear any previous error

    // Kiểm tra từng trường hợp
    if ($(this).attr('id') === 'add_name') {
        var name = $(this).val().trim();
        if (name === "") {
            showError(inputElement, "Vui lòng nhập tên món.");
        } else {
            var specialCharRegex = /[^a-zA-Z0-9\s]/;  // Chỉ cho phép chữ cái, số và khoảng trắng
            if (specialCharRegex.test(name)) {
                showError(inputElement, "Tên món không thể chứa ký tự đặc biệt.");
            }
        }
    }

    if ($(this).attr('id') === 'add_desc') {
        var description = $(this).val().trim();
        if (description === "") {
            showError(inputElement, "Vui lòng nhập mô tả.");
        }
    }

    if ($(this).attr('id') === 'add_price') {
        var price = $(this).val().trim();
        if (price === "") {
            showError(inputElement, "Vui lòng nhập giá món ăn.");
        } else if (isNaN(price) || price <= 0) {
            showError(inputElement, "Giá món ăn phải là một số dương.");
        }
    }

    if ($(this).attr('id') === 'add_category') {
        var category = $(this).val();
        if (category === "") {
            showError(inputElement, "Vui lòng chọn danh mục.");
        }
    }

    if ($(this).attr('id') === 'add_image') {
        var image = $(this).val();
        if (image === "") {
            showError(inputElement, "Vui lòng chọn ảnh món ăn.");
        } else {
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif|\.webp)$/i;
            if (!allowedExtensions.exec(image)) {
                showError(inputElement, "Vui lòng chọn ảnh với định dạng .jpg, .jpeg, .png, .gif, .webp.");
            }
        }
    }
});

// Validation form Sửa Món ăn
$("#edit_name, #edit_desc, #edit_price, #edit_category, #edit_image").on('input', function() {
    var inputElement = $(this)[0];
    clearError(inputElement); // Clear any previous error

    // Kiểm tra từng trường hợp
    if ($(this).attr('id') === 'edit_name') {
        var name = $(this).val().trim();
        if (name === "") {
            showError(inputElement, "Vui lòng nhập tên món.");
        } else {
            var specialCharRegex = /[^a-zA-Z0-9\s]/;  // Chỉ cho phép chữ cái, số và khoảng trắng
            if (specialCharRegex.test(name)) {
                showError(inputElement, "Tên món không thể chứa ký tự đặc biệt.");
            }
        }
    }

    if ($(this).attr('id') === 'edit_desc') {
        var description = $(this).val().trim();
        if (description === "") {
            showError(inputElement, "Vui lòng nhập mô tả.");
        }
    }

    if ($(this).attr('id') === 'edit_price') {
        var price = $(this).val().trim();
        if (price === "") {
            showError(inputElement, "Vui lòng nhập giá món ăn.");
        } else if (isNaN(price) || price <= 0) {
            showError(inputElement, "Giá món ăn phải là một số dương.");
        }
    }

    if ($(this).attr('id') === 'edit_category') {
        var category = $(this).val();
        if (category === "") {
            showError(inputElement, "Vui lòng chọn danh mục.");
        }
    }

    if ($(this).attr('id') === 'edit_image') {
        var image = $(this).val();
        if (image !== "") {
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif|\.webp)$/i;
            if (!allowedExtensions.exec(image)) {
                showError(inputElement, "Vui lòng chọn ảnh với định dạng .jpg, .jpeg, .png, .gif, .webp.");
            }
        }
    }
});

// Thêm sự kiện submit để kiểm tra lại lần cuối
$("#addForm").submit(function(event) {
    event.preventDefault();

    // Kiểm tra lỗi trước khi gửi form
    let valid = true;
    $('#add_name, #add_desc, #add_price, #add_category, #add_image').each(function() {
        if ($(this).val().trim() === "") {
            valid = false;
        }
    });

    if (!valid) {
        alert("Vui lòng điền đầy đủ thông tin.");
        return;
    }

    // Submit form nếu không có lỗi
    var formData = new FormData(this);
    $.ajax({
        url: "modules/add_food.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(response) {
            if (response.status === "success") {
                alert("Thêm món ăn thành công!");
                reloadCurrentModule();
                $("#addForm")[0].reset();
                closeModal('addModal');
            } else {
                alert("Lỗi: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            alert("Lỗi khi gửi yêu cầu đến server!");
        }
    });
});

</script>



<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Món ăn</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css"> <!-- CSS tùy chỉnh -->
</head>
<body>

<div class="container mt-4">
<h2 class="text-center text-dark fw-bold">Quản lý Món ăn</h2>
    <button class="btn btn-success mb-3" onclick="openAddModal()">➕ Thêm Món</button>

    <?php
    // Lấy danh sách danh mục
    $category_query = "SELECT * FROM categories";
    $category_result = mysqli_query($conn, $category_query);

    while ($category = mysqli_fetch_assoc($category_result)) {
        $category_id = $category['category_id'];
        $category_name = $category['category_name'];

        echo "<div class='category-section mt-5'>";
        echo "<h3 class='category-title'>$category_name</h3>";

        // Lấy danh sách món ăn thuộc danh mục này
        $food_query = "SELECT * FROM foods WHERE category_id = $category_id";
        $food_result = mysqli_query($conn, $food_query);

        // Kiểm tra nếu danh mục không có món ăn
        if (mysqli_num_rows($food_result) == 0) {
            echo "<p class='text-muted'>Chưa có món nào trong danh mục này.</p>";
        } else {
            echo "<div class='row'>"; // Grid layout

            while ($row = mysqli_fetch_assoc($food_result)) {
                echo "<div class='col-md-4 col-sm-6 mb-4'>";
                echo "<div class='card food-card' data-id='{$row['food_id']}'>";

                echo "<img src='../images/{$row['image']}' class='card-img-top' alt='{$row['name']}'>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>{$row['name']}</h5>";
                echo "<p class='card-text text-muted'>{$row['description']}</p>";
                echo "<p class='card-price'><strong>{$row['price']} VND</strong></p>";
                echo "<div class='d-flex justify-content-between'>";
                echo "<button class='btn btn-primary btn-sm' onclick=\"openEditModal('{$row['food_code']}', '{$row['name']}', '{$row['description']}', {$row['price']}, {$row['category_id']}, '{$row['image']}')\">✏️ Sửa</button>";
                echo "<a href='#' onclick='deleteFood(\"{$row['food_code']}\")' class='btn btn-danger btn-sm'>🗑️ Xóa</a>";
                echo "</div>"; 
                echo "</div>"; // card-body
                echo "</div>"; // card
                echo "</div>"; // col
            }

            echo "</div>"; // row
        }

        echo "</div>"; // category-section
    }
    ?>

</div>
<!-- Modal Thêm Món -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addModal')">&times;</span>
        <h2>Thêm Món ăn</h2>
        <form id="addForm" action="modules/add_food.php" method="POST" enctype="multipart/form-data">
            <label>Mã món:</label>
            <input type="text" id="add_food_code" name="food_code" placeholder="Tự động gợi ý nếu bỏ trống">
            
            <label>Tên món:</label>
            <input type="text" id="add_name" name="name" required>
            <span id="add_name_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Mô tả:</label>
            <input type="text" id="add_desc" name="description" required>
            <span id="add_desc_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Giá:</label>
            <input type="number" id="add_price" name="price" required>
            <span id="add_price_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Danh mục:</label>
            <select id="add_category" name="category_id" required onchange="suggestFoodCode()">
                <option value="">Chọn danh mục</option>
                <?php
                include '../../config.php';
                $category_query = "SELECT * FROM categories";
                $category_result = mysqli_query($conn, $category_query);
                while ($category = mysqli_fetch_assoc($category_result)) {
                    echo "<option value='{$category['category_id']}' data-slug='{$category['category_slug']}'>
                            {$category['category_name']}
                          </option>";
                }
                ?>
            </select>
            <span id="add_category_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Ảnh món ăn:</label>
            <input type="file" id="add_image" name="image" accept="image/*" required>
            <span id="add_image_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <button type="submit">Thêm</button>
        </form>
    </div>
</div>
<script>
function suggestFoodCode() {
    var categorySelect = document.getElementById("add_category");
    var selectedOption = categorySelect.options[categorySelect.selectedIndex];
    var foodCodeInput = document.getElementById("add_food_code");

    if (selectedOption.value !== "") {
        var categorySlug = selectedOption.getAttribute("data-slug").toUpperCase();
        var categoryCode = categorySlug.replace(/[^A-Z]/g, '').substring(0, 2); // Lấy 2 ký tự đầu của slug
        var xhr = new XMLHttpRequest();
        
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var count = parseInt(xhr.responseText) + 1;
                var suggestedFoodCode = categoryCode + String(count).padStart(2, '0'); // VD: GA01, NU02

                // Chỉ gợi ý nếu ô nhập mã còn trống
                if (foodCodeInput.value.trim() === "") {
                    foodCodeInput.value = suggestedFoodCode;
                }
            }
        };

        xhr.open("GET", "modules/get_food_count.php?category_id=" + selectedOption.value, true);
        xhr.send();
    }
}
</script>

<!-- Modal Sửa Món -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editModal')">&times;</span>
        <h2>Chỉnh sửa Món ăn</h2>
        <form id="editForm" enctype="multipart/form-data">
            <input type="hidden" id="edit_food_code" name="food_code"> <!-- Thay id bằng food_code -->

            <label>Tên món:</label>
            <input type="text" id="edit_name" name="name" required>
            <span id="edit_name_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Mô tả:</label>
            <input type="text" id="edit_desc" name="description" required>
            <span id="edit_desc_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Giá:</label>
            <input type="number" id="edit_price" name="price" required>
            <span id="edit_price_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Danh mục:</label>
            <select id="edit_category" name="category_id" required>
                <?php
                $category_query = "SELECT * FROM categories";
                $category_result = mysqli_query($conn, $category_query);
                while ($category = mysqli_fetch_assoc($category_result)) {
                    echo "<option value='{$category['category_id']}'>{$category['category_name']}</option>";
                }
                ?>
            </select>
            <span id="edit_category_error" class="error-message"></span> <!-- Thông báo lỗi -->

            <label>Ảnh:</label>
            <div style="display: flex; align-items: center; gap: 10px;">
    <input type="file" id="edit_image" name="image">
    <span id="current_image_name" style="font-style: italic; color: gray;"></span>
</div>

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function openAddModal() {
        document.getElementById("addModal").style.display = "block";
    }


    function closeModal(modalId) {
        document.getElementById(modalId).style.display = "none";
    }

    $("#addForm").submit(function(event) {
    event.preventDefault();

    var formData = new FormData(this); // Sử dụng FormData để gửi cả file ảnh

    $("#addForm").submit(function(event) {
    event.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "modules/add_food.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json", // ✅ Yêu cầu server trả về JSON, tránh lỗi parse
        success: function(response) {
            console.log("Server Response:", response); // ✅ Debug phản hồi từ server

            if (response.status === "success") {
                alert("Thêm món ăn thành công!");
                reloadCurrentModule(); 
                $("#addForm")[0].reset();
                closeModal('addModal');
            } else {
                alert("Lỗi: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("Lỗi AJAX:", xhr.responseText || status, error);
            alert("Lỗi khi gửi yêu cầu đến server!\nChi tiết: " + xhr.responseText);
        }
    });
});
    })



function openEditModal(food_code, name, desc, price, category, image) {
        document.getElementById("edit_food_code").value = food_code;
        document.getElementById("edit_name").value = name;
        document.getElementById("edit_desc").value = desc;
        document.getElementById("edit_price").value = price;
        document.getElementById("edit_category").value = category;
        document.getElementById("current_image_name").textContent = image || "Chưa có ảnh";
        document.getElementById("editModal").style.display = "block";
    }

    $("#editForm").submit(function(event) {
        event.preventDefault();

        var formData = new FormData(this); // Dùng FormData để gửi cả file ảnh

        $.ajax({
            url: "modules/edit_food.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                var jsonResponse;
                try {
                    jsonResponse = JSON.parse(response);
                } catch (e) {
                    alert("Lỗi phản hồi từ server!");
                    return;
                }

                if (jsonResponse.status === "success") {
                    alert("Cập nhật thành công!");
                    reloadCurrentModule(); 

                    // Lấy dữ liệu mới từ phản hồi
                    let food_code = jsonResponse.food_code;
                    let name = jsonResponse.name;
                    let description = jsonResponse.description;
                    let price = jsonResponse.price;
                    let category = jsonResponse.category_id;
                    let image = jsonResponse.image; // Đường dẫn ảnh mới

                    // Cập nhật thông tin trên giao diện
                    let foodCard = $(`.food-card[data-id='${food_code}']`);
                    foodCard.find(".card-title").text(name);
                    foodCard.find(".card-text").text(description);
                    foodCard.find(".card-price").html(`<strong>${price} VND</strong>`);
                    foodCard.find("img").attr("src", "images/" + image); 

                    // Cập nhật nút sửa với thông tin mới
                    foodCard.find(".btn-primary").attr("onclick", `openEditModal('${food_code}', '${name}', '${description}', ${price}, ${category}, '${image}')`);

                    closeModal('editModal');
                } else {
                    alert("Lỗi: " + jsonResponse.message);
                }
            }
        });
    });

    function deleteFood(food_code) {
    console.log("Xóa món ăn có mã:", food_code); // Debug

    if (confirm("Bạn có chắc chắn muốn xóa món này?")) {
        $.ajax({
            url: "modules/delete_food.php",
            type: "POST",
            data: { food_code: food_code },
            dataType: "json", // ⚡ Thêm dòng này để parse JSON tự động
            success: function(response) {
                console.log("Phản hồi từ server:", response); // Debug

                if (response.status === "success") {
                    alert("✅ Xóa món ăn thành công!");
                    reloadCurrentModule(); 
                    $(`.food-card[data-id='${food_code}']`).remove();
                } else {
                    alert(`❌ Lỗi: ${response.message}`);
                }
            },
            error: function(xhr, status, error) {
                console.log("Lỗi AJAX:", xhr.responseText); // Debug lỗi chi tiết
                alert("Lỗi kết nối server: " + error);
            }
        });
    }
}



   

</script>

</body>
</html>

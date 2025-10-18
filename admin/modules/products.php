
<?php
include '../../config.php'; // Kết nối CSDL
?>
<?php
include '../check_admin.php';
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
$("#add_name, #add_desc, #add_price, #add_category, #add_image, #add_quantity").on('input', function() {
 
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
    if ($(this).attr('id') === 'add_quantity') {
    var quantity = $(this).val().trim();
    if (quantity === "") {
        showError(inputElement, "Vui lòng nhập số lượng.");
    } else if (isNaN(quantity) || quantity < 0) {
        showError(inputElement, "Số lượng phải là số nguyên >= 0.");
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
$("#edit_name, #edit_desc, #edit_price, #edit_category, #edit_image, #edit_quantity").on('input', function() {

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
    if ($(this).attr('id') === 'edit_quantity') {
    var quantity = $(this).val().trim();
    if (quantity === "") {
        showError(inputElement, "Vui lòng nhập số lượng.");
    } else if (isNaN(quantity) || quantity < 0) {
        showError(inputElement, "Số lượng phải là số nguyên >= 0.");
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

$("#editForm").submit(function(event) {
    event.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "modules/edit_food.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(res) {
            if (res.status === "success") {
                alert("Cập nhật món ăn thành công!");
                reloadCurrentModule();
                closeModal('editModal');
            } else {
                alert("Lỗi: " + res.message);
            }
        },
        error: function(xhr) {
            alert("Lỗi khi gửi yêu cầu!");
            console.log(xhr.responseText);
        }
    });
});

</script>



<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUẢN LÝ MÓN ĂN</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css"> <!-- CSS tùy chỉnh -->
</head>
<body>

<div class="container mt-4">
<h2 class="text-center text-dark fw-bold">QUẢN LÝ MÓN ĂN</h2>
    <button class="btn btn-success mb-3" onclick="openAddModal()">➕ Thêm Món</button>
    <button class="btn btn-warning mb-3" onclick="openUpdateListModal()">📋 Cập nhật danh sách số lượng</button>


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
                echo "<p class='card-stock'>Số lượng: <strong>{$row['so_luong']}</strong></p>";
                echo "<div class='d-flex justify-content-between'>";
               echo "<button class='btn btn-primary btn-sm' 
    onclick=\"openEditModal(
        '" . htmlspecialchars($row['food_code'], ENT_QUOTES) . "', 
        '" . htmlspecialchars($row['name'], ENT_QUOTES) . "', 
        '" . htmlspecialchars($row['description'], ENT_QUOTES) . "', 
        " . ($row['price'] ?? 0) . ", 
        " . ($row['category_id'] ?? 0) . ", 
        '" . htmlspecialchars($row['image'] ?? '', ENT_QUOTES) . "', 
        " . ($row['so_luong'] ?? 0) . ", 
        '" . htmlspecialchars($row['nguyen_lieu'] ?? '', ENT_QUOTES) . "', 
        " . ($row['calories'] ?? 0) . ", 
        " . ($row['protein'] ?? 0) . ", 
        " . ($row['fat'] ?? 0) . ", 
        " . ($row['carbs'] ?? 0) . ", 
        " . ($row['fiber'] ?? 0) . ", 
        '" . htmlspecialchars($row['vitamins'] ?? '', ENT_QUOTES) . "'
    )\">✏️ Sửa</button>";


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
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2>➕ Thêm Món ăn</h2>
        <span class="modal-close" onclick="closeModal('addModal')">&times;</span>
      </div>

      <form id="addForm" action="modules/add_food.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Mã món:</label>
            <input type="text" id="add_food_code" name="food_code" placeholder="Tự động gợi ý nếu bỏ trống">
          </div>

          <div class="form-group">
            <label>Tên món:</label>
            <input type="text" id="add_name" name="name" required>
            <span id="add_name_error" class="error-message"></span>
          </div>

          <div class="form-group">
            <label>Mô tả:</label>
            <textarea id="add_desc" name="description" rows="2" required></textarea>
            <span id="add_desc_error" class="error-message"></span>
          </div>

          <div class="form-row">
            <div class="form-group half">
              <label>Giá:</label>
              <input type="number" id="add_price" name="price" required>
              <span id="add_price_error" class="error-message"></span>
            </div>
            <div class="form-group half">
              <label>Số lượng:</label>
              <input type="number" id="add_so_luong" name="so_luong" min="0" required>
              <span id="add_so_luong_error" class="error-message"></span>
            </div>
          </div>

          <div class="form-group">
            <label>Danh mục:</label>
            <select id="add_category" name="category_id" required onchange="suggestFoodCode()">
              <option value="">Chọn danh mục</option>
              <?php
                include '../../config.php';
                $category_query = "SELECT * FROM categories";
                $category_result = mysqli_query($conn, $category_query);
                while ($category = mysqli_fetch_assoc($category_result)) {
                    echo "<option value='{$category['category_id']}' data-slug='{$category['category_slug']}'>{$category['category_name']}</option>";
                }
              ?>
            </select>
            <span id="add_category_error" class="error-message"></span>
          </div>
          <div class="form-group">
  <label>Nguyên liệu:</label>
  <textarea id="add_nguyen_lieu" name="nguyen_lieu" rows="2"></textarea>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Calories:</label>
    <input type="number" id="add_calories" name="calories" min="0">
  </div>
  <div class="form-group half">
    <label>Protein (g):</label>
    <input type="number" id="add_protein" name="protein" min="0">
  </div>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Fat (g):</label>
    <input type="number" id="add_fat" name="fat" min="0">
  </div>
  <div class="form-group half">
    <label>Carbs (g):</label>
    <input type="number" id="add_carbs" name="carbs" min="0">
  </div>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Fiber (g):</label>
    <input type="number" id="add_fiber" name="fiber" min="0">
  </div>
  <div class="form-group half">
    <label>Vitamins:</label>
    <input type="text" id="add_vitamins" name="vitamins" placeholder="VD: A, B1, C">
  </div>
</div>



          <div class="form-group">
            <label>Ảnh món ăn:</label>
            <input type="file" id="add_image" name="image" accept="image/*" required>
            <span id="add_image_error" class="error-message"></span>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Hủy</button>
          <button type="submit" class="btn btn-primary">Thêm món</button>
        </div>
      </form>
    </div>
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
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2>✏️ Chỉnh sửa Món ăn</h2>
        <span class="modal-close" onclick="closeModal('editModal')">&times;</span>
      </div>

      <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" id="edit_food_code" name="food_code">

        <div class="modal-body">
          <div class="form-group">
            <label>Tên món:</label>
            <input type="text" id="edit_name" name="name" required>
            <span id="edit_name_error" class="error-message"></span>
          </div>

          <div class="form-group">
            <label>Mô tả:</label>
            <textarea id="edit_desc" name="description" rows="2" required></textarea>
            <span id="edit_desc_error" class="error-message"></span>
          </div>

          <div class="form-row">
            <div class="form-group half">
              <label>Giá:</label>
              <input type="number" id="edit_price" name="price" required>
              <span id="edit_price_error" class="error-message"></span>
            </div>
            <div class="form-group half">
              <label>Số lượng:</label>
              <input type="number" id="edit_so_luong" name="so_luong" min="0" required>
              <span id="edit_so_luong_error" class="error-message"></span>
            </div>
          </div>
          <div class="form-group">
  <label>Nguyên liệu:</label>
  <textarea id="edit_nguyen_lieu" name="nguyen_lieu" rows="2"></textarea>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Calories:</label>
    <input type="number" id="edit_calories" name="calories" min="0">
  </div>
  <div class="form-group half">
    <label>Protein (g):</label>
    <input type="number" id="edit_protein" name="protein" min="0">
  </div>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Fat (g):</label>
    <input type="number" id="edit_fat" name="fat" min="0">
  </div>
  <div class="form-group half">
    <label>Carbs (g):</label>
    <input type="number" id="edit_carbs" name="carbs" min="0">
  </div>
</div>

<div class="form-row">
  <div class="form-group half">
    <label>Fiber (g):</label>
    <input type="number" id="edit_fiber" name="fiber" min="0">
  </div>
  <div class="form-group half">
    <label>Vitamins:</label>
    <input type="text" id="edit_vitamins" name="vitamins">
  </div>
</div>


          <div class="form-group">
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
            <span id="edit_category_error" class="error-message"></span>
          </div>

          <div class="form-group">
            <label>Ảnh hiện tại:</label>
            <div style="display: flex; align-items: center; gap: 10px;">
              <input type="file" id="edit_image" name="image">
              <span id="current_image_name" style="font-style: italic; color: gray;"></span>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Hủy</button>
          <button type="submit" class="btn btn-primary">Cập nhật</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Cập nhật số lượng -->
<div id="updateListModal" class="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2>📋 Cập nhật số lượng dự kiến hôm nay</h2>
        <span class="modal-close" onclick="closeModal('updateListModal')">&times;</span>
      </div>

      <form id="updateListForm" method="POST" action="modules/update_quantities.php">
        <div class="modal-body">
          <!-- Ô tìm kiếm -->
          <input type="text" id="searchFoodList" class="search-input" placeholder="🔍 Tìm kiếm món ăn...">

          <div class="table-container">
            <table class="custom-table">
              <thead>
                <tr>
                  <th>Tên món</th>
                  <th>Số lượng dự kiến</th>
                </tr>
              </thead>
              <tbody id="foodTableBodyList">
                <?php
                  $all_foods = mysqli_query($conn, "SELECT food_id, name, so_luong FROM foods ORDER BY name ASC");
                  while ($food = mysqli_fetch_assoc($all_foods)) {
                      echo "<tr>";
                      echo "<td>{$food['name']}</td>";
                      echo "<td>
                              <input type='number' 
                                     name='so_luong[{$food['food_id']}]' 
                                     value='{$food['so_luong']}' 
                                     min='0'>
                            </td>";
                      echo "</tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn cancel" onclick="closeModal('updateListModal')">Hủy</button>
          <button type="submit" class="btn save">💾 Lưu cập nhật</button>
        </div>
      </form>
    </div>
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



function openEditModal(food_code, name, desc, price, category, image, so_luong, nguyen_lieu, calories, protein, fat, carbs, fiber, vitamins) { 
    document.getElementById("edit_food_code").value = food_code;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_desc").value = desc;
    document.getElementById("edit_price").value = price;
    document.getElementById("edit_category").value = category;
    document.getElementById("current_image_name").textContent = image || "Chưa có ảnh";
    document.getElementById("edit_so_luong").value = so_luong;

    // Gán dữ liệu cho các input mới
    document.getElementById("edit_nguyen_lieu").value = nguyen_lieu || "";
    document.getElementById("edit_calories").value = calories || 0;
    document.getElementById("edit_protein").value = protein || 0;
    document.getElementById("edit_fat").value = fat || 0;
    document.getElementById("edit_carbs").value = carbs || 0;
    document.getElementById("edit_fiber").value = fiber || 0;
    document.getElementById("edit_vitamins").value = vitamins || "";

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

                let food_code   = jsonResponse.food_code;
                let name        = jsonResponse.name;
                let description = jsonResponse.description;
                let price       = jsonResponse.price;
                let category    = jsonResponse.category_id;
                let image       = jsonResponse.image;
                let so_luong    = jsonResponse.so_luong;

                // ✅ thêm các trường dinh dưỡng
                let nguyen_lieu = jsonResponse.nguyen_lieu || "";
                let calories    = jsonResponse.calories || 0;
                let protein     = jsonResponse.protein || 0;
                let fat         = jsonResponse.fat || 0;
                let carbs       = jsonResponse.carbs || 0;
                let fiber       = jsonResponse.fiber || 0;
                let vitamins    = jsonResponse.vitamins || "";

                // Cập nhật card hiển thị
                let foodCard = $(`.food-card[data-id='${food_code}']`);
                foodCard.find(".card-title").text(name);
                foodCard.find(".card-text").text(description);
                foodCard.find(".card-price").html(`<strong>${price} VND</strong>`);
                foodCard.find(".card-stock").html(`Số lượng: <strong>${so_luong}</strong>`);
                foodCard.find("img").attr("src", "images/" + image); 

                // Cập nhật nút sửa với đầy đủ tham số
                foodCard.find(".btn-primary").attr("onclick", 
                    `openEditModal(
                        '${food_code}', 
                        '${name}', 
                        '${description}', 
                        ${price}, 
                        ${category}, 
                        '${image}', 
                        ${so_luong}, 
                        '${nguyen_lieu}', 
                        ${calories}, 
                        ${protein}, 
                        ${fat}, 
                        ${carbs}, 
                        ${fiber}, 
                        '${vitamins}'
                    )`
                );

                closeModal('editModal');
            } else {
                alert("Lỗi: " + jsonResponse.message);
            }
        },
        error: function() {
            alert("Lỗi khi gửi yêu cầu đến server!");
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
<script>
function openUpdateListModal() {
  document.getElementById("updateListModal").style.display = "block";
}

function closeModal(modalId) {
  document.getElementById(modalId).style.display = "none";
}
$("#updateListForm").submit(function(event) {
    event.preventDefault();

    $.ajax({
        url: "modules/update_quantities.php",
        type: "POST",
        data: $(this).serialize(), // Gửi toàn bộ dữ liệu số lượng
        success: function(response) {
            var jsonResponse;
            try {
                jsonResponse = JSON.parse(response);
            } catch (e) {
                alert("Phản hồi từ server không hợp lệ!");
                return;
            }

            if (jsonResponse.status === "success") {
                alert("✅ Cập nhật số lượng thành công!");
                // Cập nhật lại số lượng trên giao diện
                jsonResponse.updated.forEach(function(item) {
                    let card = $(`.food-card[data-id='${item.food_code}']`);
                    card.find(".card-stock").html(`Số lượng: <strong>${item.so_luong}</strong>`);
                });

                closeModal('updateListModal');
            } else {
                alert("❌ Lỗi: " + jsonResponse.message);
            }
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:", xhr.responseText);
            alert("Lỗi khi kết nối server!");
        }
    });
});
</script>
<style>

/* Nền mờ */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);

  /* căn giữa modal bằng flexbox */

  align-items: center;
  justify-content: center;
}

/* Khung chung */
.modal-dialog {
  width: 90%;              /* chiếm 90% màn hình */
  max-width: 1200px;       /* tối đa 1200px */
  max-height: 90%;         /* không vượt quá chiều cao màn hình */
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  animation: fadeIn 0.3s ease;
}

/* Nội dung chính */
.modal-content {
  background-color: #fff;
  margin: auto;
  padding: 20px;
  border-radius: 12px;
    overflow-y: auto;
  width: 70%;   /* to ra */
  max-width: 1200px; /* giới hạn */
  box-shadow: 0 0 20px rgba(0,0,0,0.3);
  box-sizing: border-box;
}

/* Header */
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: linear-gradient(45deg, #ff9800, #ffc107);
  color: #fff;
  padding: 15px 20px;
}
.modal-header h2 {
  margin: 0;
  font-size: 20px;
}
.modal-close {
  font-size: 24px;
  cursor: pointer;
  font-weight: bold;
  color: #fff;
}

/* Body */
.modal-body {
  width: 100%;  /* cho full khung */
  min-height: 100px;
  overflow-y: auto;
}

/* Footer */
.modal-footer {
  display: flex;
  justify-content: flex-end;
  align-items: center;   /* căn giữa dọc */
  gap: 10px;             /* khoảng cách giữa các nút */
  flex-wrap: nowrap;  
}

/* ==== FORM MODAL (Thêm / Sửa) ==== */
.form-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
}
.form-row {
  display: flex;
  gap: 12px;
}
.form-row .half { flex: 1; }
input, select, textarea {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 15px;
}
textarea { resize: vertical; }
.error-message {
  color: red;
  font-size: 12px;
  margin-top: 4px;
}

/* ==== TABLE MODAL (Cập nhật danh sách) ==== */
.search-input {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
}
.table-container {
  max-height: 400px;
  overflow-y: auto;
}
.custom-table {
  width: 100%;
  border-collapse: collapse;
}
.custom-table th, .custom-table td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: left;
}
.custom-table th {
  background: #ffecb3;
  position: sticky;
  top: 0;
  z-index: 2;
}
.custom-table tr:hover {
  background: #f1f1f1;
}
.custom-table input {
  width: 100%;
  padding: 6px;
  border: 1px solid #ccc;
  border-radius: 6px;
  text-align: center;
}

/* ==== Buttons ==== */
.btn {
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.2s;
}
.btn-primary {
  background: linear-gradient(135deg, #00bcd4, #2196f3);
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #0288d1, #1976d2);
}

/* Nút phụ */
.btn-secondary {
  background: linear-gradient(135deg, #eac240ff, #f4ea5fff);
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
.btn-secondary:hover {
  background: linear-gradient(135deg, #f5f522ff, #d4c32bff);
}
.btn.cancel { background: #e0e0e0; }
.btn.save { background: #ff9800; color: #fff; }
.btn.save:hover { background: #f57c00; }

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-20px);}
  to {opacity: 1; transform: translateY(0);}
}

</style>

<!-- JS -->
<script>
function openModal(id) {
  document.getElementById(id).style.display = "block";
}
function closeModal(id) {
  document.getElementById(id).style.display = "none";
}

// Tìm kiếm món
document.getElementById("searchFoodList").addEventListener("keyup", function() {
  let filter = this.value.toLowerCase();
  document.querySelectorAll("#foodTableBodyList tr").forEach(function(row) {
    let text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
});
</script>




</body>
</html>

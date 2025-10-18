<?php

include '../../config.php';
include '../check_admin.php';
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
.container-box {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            padding: 20px;
            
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
    background-color:#e1671a;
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
<div class="container-box">
    <h2>DANH SÁCH KHUYẾN MÃI</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPromoModal" style="width: auto;">  
    ➕Thêm Khuyến mãi  
</button>  

   <div class="modal fade" id="addPromoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center w-100">Thêm Khuyến Mãi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addPromoForm">
                    <div class="mb-3">
                        <label for="add_title" class="form-label">Tiêu đề</label>
                        <input type="text" class="form-control" id="add_title" name="title" required>
                        <span class="text-danger" id="add_titleError"></span>
                    </div>

                    <div class="mb-3">
                        <label for="add_code" class="form-label">Mã khuyến mãi</label>
                        <input type="text" class="form-control" id="add_code" name="code" required>
                        <span class="text-danger" id="add_codeError"></span>
                    </div>

                    <div class="mb-3">
                        <label for="add_description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="add_description" name="description" rows="3"></textarea>
                        <span class="text-danger" id="add_descriptionError"></span>
                    </div>
                    <div class="mb-3">
  <label for="add_image" class="form-label">Ảnh khuyến mãi</label>
  <input type="file" class="form-control" id="add_image" name="image" accept="image/*">
  <small class="text-muted">Chọn ảnh đại diện cho khuyến mãi (jpg, png, webp...)</small>
</div>

                    <div class="mb-3">
                        <label for="add_discount" class="form-label">Giảm giá (%)</label>
                        <input type="number" class="form-control" id="add_discount" name="discount" required>
                        <span class="text-danger" id="add_discountError"></span>
                    </div>

                    <!-- Chọn loại khuyến mãi -->
                    <div class="mb-3">
                        <label for="add_apply_type" class="form-label">Loại khuyến mãi</label>
                        <select class="form-select" id="add_apply_type" name="apply_type" required>
                            <option value="order" selected>Theo đơn hàng</option>
                            <option value="food">Theo món</option>
                        </select>
                    </div>

                    <!-- Nhập giá trị đơn tối thiểu (chỉ hiện khi theo đơn) -->
                    <div class="mb-3" id="minOrderDiv">
                        <label for="add_min_order" class="form-label">Giá trị đơn hàng tối thiểu</label>
                        <input type="number" class="form-control" id="add_min_order" name="min_order_amount" min="0" value="0">
                        <span class="text-danger" id="add_minOrderError"></span>
                    </div>

                    <!-- Chọn món áp dụng (chỉ hiện khi theo món) -->
                    <div class="mb-3 d-none" id="foodSelectDiv">
                        <label for="food_ids" class="form-label">Chọn món áp dụng</label>
                        <select class="form-select" id="food_ids" name="food_ids[]" multiple>
                            <?php
                            $foods = $conn->query("SELECT food_id, name FROM foods ORDER BY name");
                            while($food = $foods->fetch_assoc()):
                            ?>
                                <option value="<?= $food['food_id']; ?>"><?= htmlspecialchars($food['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                        <small class="text-muted">Giữ Ctrl để chọn nhiều món</small>
                    </div>

                    <div class="mb-3">
                        <label for="add_start_date" class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" id="add_start_date" name="start_date" required>
                        <span class="text-danger" id="add_startDateError"></span>
                    </div>

                    <div class="mb-3">
                        <label for="add_end_date" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" id="add_end_date" name="end_date" required>
                        <span class="text-danger" id="add_endDateError"></span>
                    </div>

                    <button type="submit" class="btn btn-success-pro">Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Ẩn/Hiện phần nhập liệu tùy theo loại khuyến mãi
    $('#add_apply_type').change(function(){
        if($(this).val() === 'food'){
            $('#foodSelectDiv').removeClass('d-none');
            $('#minOrderDiv').addClass('d-none');
        } else {
            $('#foodSelectDiv').addClass('d-none');
            $('#minOrderDiv').removeClass('d-none');
        }
    });
});
</script>
    <table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Mã Code</th>
            <th>Mô tả</th>
            <th>Giảm (%)</th>
            <th>Loại KM</th>
            <th>Đơn tối thiểu / Món áp dụng</th>
            <th>Ngày bắt đầu</th>
            <th>Ngày kết thúc</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <!-- Mã khuyến mãi -->
                <td><?php echo 'KM' . $row['id']; ?></td>  

                <!-- Tiêu đề -->
                <td><?php echo htmlspecialchars($row['title']); ?></td>

                <!-- Mã code -->
                <td><?php echo htmlspecialchars($row['code']); ?></td>

                <!-- Mô tả -->
                <td><?php echo htmlspecialchars($row['description']); ?></td>

                <!-- % giảm giá -->
                <td><?php echo $row['discount_percent']; ?>%</td>

                <!-- Loại khuyến mãi -->
                <td>
                    <?php 
                        echo ($row['apply_type'] === 'order') ? 'Theo đơn hàng' : 'Theo món';
                    ?>
                </td>

                <!-- Nếu là đơn hàng -> hiện min_order_amount -->
                <!-- Nếu là món -> hiện danh sách món -->
                <td>
                    <?php if ($row['apply_type'] === 'order'): ?>
                        <?php echo number_format($row['min_order_amount'], 0, ',', '.'); ?> ₫
                    <?php else: ?>
                        <?php
                            // Lấy danh sách món từ promotion_foods
                            $promo_id = $row['id'];
                            $food_sql = "SELECT f.name 
                                         FROM promotion_foods pf 
                                         JOIN foods f ON pf.food_id = f.food_id 
                                         WHERE pf.promotion_id = $promo_id";
                            $food_result = $conn->query($food_sql);

                            if ($food_result && $food_result->num_rows > 0) {
                                $names = [];
                                while ($food = $food_result->fetch_assoc()) {
                                    $food_names[] = htmlspecialchars($food['name']);
                                }
                                echo implode(', ', $food_names);
                            } else {
                                echo "<em>Chưa có món nào</em>";
                            }
                        ?>
                    <?php endif; ?>
                </td>

               <!-- Ngày bắt đầu --> 
<td style="white-space:nowrap; text-align:center;">
    <?php echo (new DateTime($row['start_date']))->format('d-m-Y'); ?>
</td>  

<!-- Ngày kết thúc -->
<td style="white-space:nowrap; text-align:center;">
    <?php echo (new DateTime($row['end_date']))->format('d-m-Y'); ?>
</td>  
                <!-- Trạng thái -->
                <td><?php echo $row['status'] ? 'Hoạt động' : 'Ngừng'; ?></td>
<?php
// Lấy danh sách food_id áp dụng khuyến mãi
$foods = [];
$sqlFoods = "SELECT food_id FROM promotion_foods WHERE promotion_id = " . intval($row['id']);
$resFoods = $conn->query($sqlFoods);
if ($resFoods) {
    while ($f = $resFoods->fetch_assoc()) {
        $foods[] = (int)$f['food_id'];
    }
}
$data_food_ids = htmlspecialchars(implode(',', $foods), ENT_QUOTES, 'UTF-8');
?>

<td>
    <button class="btn btn-warning btn-sm edit-btn"
        data-id="<?= $row['id'] ?>"
        data-title="<?= htmlspecialchars($row['title']) ?>"
        data-code="<?= htmlspecialchars($row['code']) ?>"
        data-description="<?= htmlspecialchars($row['description']) ?>"
        data-discount="<?= $row['discount_percent'] ?>"
        data-apply_type="<?= $row['apply_type'] ?>"
        data-min_order="<?= $row['min_order_amount'] ?>"
        data-start_date="<?= $row['start_date'] ?>"
        data-end_date="<?= $row['end_date'] ?>"
        data-status="<?= $row['status'] ?>"
        data-food_ids="<?= $data_food_ids ?>"
        data-bs-toggle="modal"
        data-bs-target="#editPromoModal">
        ✏ Sửa
    </button>

    <button class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id'] ?>">
        🗑 Xóa
    </button>
</td>


    

            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="modal fade" id="editPromoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center w-100">Sửa Khuyến Mãi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPromoForm">
                    <!-- Hidden ID -->
                    <input type="hidden" id="edit_id" name="id">

                    <!-- Tiêu đề -->
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Tiêu đề</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                        <span class="text-danger" id="edit_titleError"></span>
                    </div>

                    <!-- Mã khuyến mãi -->
                    <div class="mb-3">
                        <label for="edit_code" class="form-label">Mã khuyến mãi</label>
                        <input type="text" class="form-control" id="edit_code" name="code" required>
                        <span class="text-danger" id="edit_codeError"></span>
                    </div>

                    <!-- Mô tả -->
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        <span class="text-danger" id="edit_descriptionError"></span>
                    </div>
                    <div class="mb-3">
  <label for="edit_image" class="form-label">Ảnh khuyến mãi</label>
  <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
  <div id="currentImagePreview" class="mt-2"></div>
</div>


                    <!-- Giảm giá -->
                    <div class="mb-3">
                        <label for="edit_discount" class="form-label">Giảm giá (%)</label>
                        <input type="number" class="form-control" id="edit_discount" name="discount" required>
                        <span class="text-danger" id="edit_discountError"></span>
                    </div>

                    <!-- Loại khuyến mãi -->
                    <div class="mb-3">
                        <label for="edit_apply_type" class="form-label">Loại khuyến mãi</label>
                        <select class="form-select" id="edit_apply_type" name="apply_type" required>
                            <option value="order">Theo đơn hàng</option>
                            <option value="food">Theo món</option>
                        </select>
                    </div>

                    <!-- Đơn tối thiểu (ẩn nếu là theo món) -->
                    <div class="mb-3" id="edit_min_order_container">
                        <label for="edit_min_order" class="form-label">Giá trị đơn hàng tối thiểu</label>
                        <input type="number" class="form-control" id="edit_min_order" name="min_order_amount" min="0" value="0">
                        <span class="text-danger" id="edit_minOrderError"></span>
                    </div>

                    <!-- Chọn món ăn (ẩn nếu là theo đơn) -->
                    <div class="mb-3 d-none" id="edit_food_container">
                        <label for="edit_food_ids" class="form-label">Chọn món áp dụng</label>
                        <select class="form-select" id="edit_food_ids" name="food_ids[]" multiple>
                            <?php
                            $foods = $conn->query("SELECT food_id, name FROM foods ORDER BY name");
                            while($food = $foods->fetch_assoc()):
                            ?>
                                <option value="<?= $food['food_id']; ?>">
                                    <?= htmlspecialchars($food['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <small class="text-muted">Giữ Ctrl để chọn nhiều món</small>
                    </div>

                    <!-- Ngày bắt đầu -->
                    <div class="mb-3">
                        <label for="edit_start_date" class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" id="edit_start_date" name="start_date" required>
                        <span class="text-danger" id="edit_startDateError"></span>
                    </div>

                    <!-- Ngày kết thúc -->
                    <div class="mb-3">
                        <label for="edit_end_date" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" id="edit_end_date" name="end_date" required>
                        <span class="text-danger" id="edit_endDateError"></span>
                    </div>

                    <!-- Trạng thái -->
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Trạng thái</label>
                        <select class="form-select" id="edit_status" name="status">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng hoạt động</option>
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

    // ================= HELPER: ẨN MODAL ĐÚNG CÁCH =================
    function hideModalById(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (el.contains(document.activeElement)) document.activeElement.blur();
        const modal = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
        modal.hide();

        // Xử lý thêm: xoá backdrop nếu còn sót
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', 'auto');
    }

    // ================= FORM THÊM KHUYẾN MÃI =================
    $('#addPromoForm').submit(function (event) {
        event.preventDefault();
        $('.text-danger').text('');
        let isValid = true;

        let title = $('#add_title').val().trim();
        let code = $('#add_code').val().trim();
        let discount = $('#add_discount').val().trim();
        let minOrder = $('#add_min_order').val().trim();
        let startDate = new Date($('#add_start_date').val());
        let endDate = new Date($('#add_end_date').val());

        // --- VALIDATION ---
        if (title === "") {
            $('#add_titleError').text("Vui lòng nhập tiêu đề.");
            isValid = false;
        } else if (/[!@#$^&*(),.?":{}|<>]/.test(title)) {
            $('#add_titleError').text("Tiêu đề không được chứa ký tự đặc biệt.");
            isValid = false;
        }

        if (code === "") {
            $('#add_codeError').text("Vui lòng nhập mã khuyến mãi.");
            isValid = false;
        }

        if (discount === "" || isNaN(discount) || discount <= 0) {
            $('#add_discountError').text("Giảm giá phải là số dương.");
            isValid = false;
        }

        if (minOrder === "" || isNaN(minOrder) || minOrder < 0) {
            $('#add_minOrderError').text("Đơn tối thiểu phải >= 0.");
            isValid = false;
        }

        if (isNaN(startDate.getTime())) {
            $('#add_startDateError').text("Vui lòng chọn ngày bắt đầu.");
            isValid = false;
        }

        if (isNaN(endDate.getTime())) {
            $('#add_endDateError').text("Vui lòng chọn ngày kết thúc.");
            isValid = false;
        } else if (endDate <= startDate) {
            $('#add_endDateError').text("Ngày kết thúc phải lớn hơn ngày bắt đầu.");
            isValid = false;
        }

        // --- GỬI FORM ---
        if (isValid) {
            const formData = new FormData(this);

            $.ajax({
                url: "modules/add_promotion.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    console.log("Add response:", res);
                    hideModalById('addPromoModal');
                    $('#addPromoForm')[0].reset();
                    reloadCurrentModule();
                },
                error: function (xhr) {
                    alert("Lỗi khi thêm khuyến mãi: " + xhr.responseText);
                }
            });
        }
    });

    // ================= FORM SỬA (MỞ MODAL) =================
    $(document).on('click', '.edit-btn', function () {
        // Gán các giá trị
        $('#edit_id').val($(this).data('id'));
        $('#edit_title').val($(this).data('title'));
        $('#edit_code').val($(this).data('code'));
        $('#edit_description').val($(this).data('description'));
        $('#edit_discount').val($(this).data('discount'));
        $('#edit_min_order').val($(this).data('min_order'));
        $('#edit_start_date').val($(this).data('start_date'));
        $('#edit_end_date').val($(this).data('end_date'));
        $('#edit_status').val($(this).data('status'));

        const applyType = $(this).data('apply_type');
        $('#edit_apply_type').val(applyType);

        // Ẩn/Hiện field
        if (applyType === 'food') {
            $('#edit_food_container').removeClass('d-none');
            $('#edit_min_order_container').addClass('d-none');
        } else {
            $('#edit_food_container').addClass('d-none');
            $('#edit_min_order_container').removeClass('d-none');
        }

        // Xử lý chọn món ăn đã lưu
        const foodIds = $(this).data('food_ids');
        $('#edit_food_ids option').prop('selected', false);
        if (foodIds) {
            const selectedFoods = foodIds.toString().split(',');
            selectedFoods.forEach(fid => {
                $('#edit_food_ids option[value="' + fid + '"]').prop('selected', true);
            });
        }

        // Hiển thị ảnh hiện tại (nếu có)
        const img = $(this).data('image');
        if (img) {
            $('#currentImagePreview').html(`<img src="../images/${img}" alt="Ảnh hiện tại" width="100" class="rounded mt-2 border">`);
        } else {
            $('#currentImagePreview').html(`<em>Chưa có ảnh</em>`);
        }
    });

    // ================= FORM SỬA (SUBMIT) =================
    $('#editPromoForm').submit(function (event) {
        event.preventDefault();
        $('.text-danger').text('');
        let isValid = true;

        const applyType = $('#edit_apply_type').val();
        if (applyType === 'order') {
            const minOrder = $('#edit_min_order').val().trim();
            if (minOrder === "" || isNaN(minOrder) || minOrder < 0) {
                $('#edit_minOrderError').text("Đơn tối thiểu phải >= 0.");
                isValid = false;
            }
        }

        if (isValid) {
            const formData = new FormData(this);

            $.ajax({
                url: "modules/edit_promotion.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    console.log("Edit response:", res);
                    hideModalById('editPromoModal');
                    reloadCurrentModule();
                },
                error: function (xhr) {
                    alert("Lỗi khi sửa khuyến mãi: " + xhr.responseText);
                }
            });
        }
    });

    // ================= XÓA KHUYẾN MÃI =================
    $(document).on('click', '.delete-btn', function (e) {
        e.preventDefault();
        if (confirm("Bạn có chắc chắn muốn xóa?")) {
            $.post("modules/delete_promotion.php", { id: $(this).data('id') })
                .done(function (res) {
                    if (res.trim() === "success") {
                        alert("Xóa thành công!");
                        reloadCurrentModule();
                    } else {
                        alert("Lỗi khi xóa!");
                    }
                })
                .fail(function () {
                    alert("Lỗi kết nối!");
                });
        }
    });

});
</script>

</body>
</html>
   


<?php   

require_once '../../config.php'; // Kết nối database
include '../check_admin.php';
// ====== CẤU HÌNH PHÂN TRANG ======
$limit = 5;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// ====== LẤY DỮ LIỆU TÌM KIẾM VÀ LỌC ======
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$membership = isset($_POST['membership']) ? trim($_POST['membership']) : '';

// ====== ĐẾM TỔNG DỮ LIỆU ======
$count_sql = "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'";
if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $count_sql .= " AND (name LIKE '%$search_safe%' OR email LIKE '%$search_safe%' OR phone LIKE '%$search_safe%')";
}
if (!empty($membership)) {
    $membership_safe = mysqli_real_escape_string($conn, $membership);
    $count_sql .= " AND membership = '$membership_safe'";
}

$count_result = mysqli_query($conn, $count_sql);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $limit);

// ====== TRUY VẤN LẤY DỮ LIỆU ======
$sql = "SELECT * FROM users WHERE role = 'customer'";
if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search_safe%' OR email LIKE '%$search_safe%' OR phone LIKE '%$search_safe%')";
}
if (!empty($membership)) {
    $sql .= " AND membership = '$membership_safe'";
}
$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container-custom {
            margin-top: 30px;
        }
        h2 {
            font-weight: bold;
            color: #333;
        }
        .customer-table {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
            border: 1px solid #120401ff;
        }
        .customer-table thead th {
            background-color: #e1671a;
            color: #fff;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            font-size: 15px;
        }
        .customer-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .customer-table tbody tr:hover {
            background-color: #e9f5ff;
            transition: 0.3s;
        }
        .customer-table td {
            
            vertical-align: middle;
            padding: 10px;
        }
        .status-button {
            padding: 4px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s ease-in-out;
        }
        .status-button.active {
            background-color: #28a745;
            color: #fff;
        }
        .status-button.inactive {
            background-color: #dc3545;
            color: #fff;
        }
        .pagination .page-link {
            color: #d04419;
            border-radius: 5px;
        }
        .pagination .active .page-link {
            background-color: #d04419;
            border-color: #d04419;
            color: #fff;
        }
        .modal-header-custom {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: #d04419;
            color: #fff;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            padding: 12px 16px;
        }
        .modal-title-custom {
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            flex: 1;
            margin: 0;
        }
        .btn-close-custom {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            width: 26px;
            height: 26px;
            background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath d='M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") center/16px auto no-repeat;
            border: none;
            cursor: pointer;
            opacity: 0.9;
        }
        .btn-close-custom:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
<div class="container container-custom">
    <h2 class="text-center mb-4">QUẢN LÝ KHÁCH HÀNG</h2>

    <div class="container-custom">
        <div class="row mb-3">
            <!-- Form tìm kiếm -->
            <div class="col-md-6">
                <form id="searchCustomerForm" class="d-flex">
                    <input type="text" name="search" id="searchInput" 
                           class="form-control me-2"
                           placeholder="🔍 Tìm theo tên, email hoặc SĐT...">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </form>
            </div>
            <!-- Form lọc -->
            <div class="col-md-6">
                <form id="filterCustomerForm" class="d-flex">
                    <select name="membership" class="form-select me-2">
                        <option value="">-- Thành viên --</option>
                        <option value="Thường">Thường</option>
                        <option value="Bạc">Bạc</option>
                        <option value="Vàng">Vàng</option>
                        <option value="Kim cương">Kim cương</option>
                    </select>
                    <button type="submit" class="btn btn-secondary">Lọc</button>
                </form>
            </div>
        </div>

        <!-- Bảng khách hàng -->
        <div id="customerList">
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered table-hover align-middle text-center customer-table">
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Họ và Tên</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Giới tính</th>
                            <th>Ngày sinh</th>
                            <th>Địa chỉ</th>
                            <th>Thành viên</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo "KH" . $row['user_id']; ?></td>
                                <td>
                                    <a href="javascript:void(0);" 
                                       class="text-primary text-decoration-none view-detail fw-bold" 
                                       data-id="<?php echo $row['user_id']; ?>">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td>
                                    <?php 
                                        echo ($row['gender'] == 'male') ? 'Nam' : 
                                             (($row['gender'] == 'female') ? 'Nữ' : 'Khác'); 
                                    ?>
                                </td>
                                <td><?php echo !empty($row['dob']) ? date('d-m-Y', strtotime($row['dob'])) : ''; ?></td>
                                <td><?php echo htmlspecialchars($row['address']); ?></td>
                                <td>
                                    <?php 
                                        echo ($row['membership'] == 'vip') ? '<span class="badge bg-warning text-dark">VIP</span>' :
                                             (($row['membership'] == 'premium') ? '<span class="badge bg-success">Premium</span>' : '<span class="badge bg-secondary">Thường</span>'); 
                                    ?>
                                </td>
                                <td>
                                    <button class="status-button <?php echo ($row['status'] == 'active') ? 'active' : 'inactive'; ?>" 
                                        data-user-id="<?php echo $row['user_id']; ?>">
                                        <?php echo ($row['status'] == 'active') ? 'Hoạt động' : 'Vô hiệu hóa'; ?>
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm view-detail" data-id="<?php echo $row['user_id']; ?>">
                                        <i class="bi bi-eye"></i> Xem
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted">Không có dữ liệu</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link customer-page" href="#" data-page="<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Modal xem chi tiết -->
<div class="modal fade" id="customerDetailModalUnique" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header-custom">
                <h5 class="modal-title-custom">Chi tiết khách hàng</h5>
                
            </div>
            <div class="modal-body" id="customerDetailContentUnique">
                <p class="text-center text-muted">Đang tải dữ liệu...</p>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    // Toggle trạng thái
    $(document).on("click", ".status-button", function () {
        var button = $(this);
        var userId = button.data("user-id");

        $.post("modules/toggle_status.php", { user_id: userId }, function (response) {
            if (response === "active") {
                button.removeClass("inactive").addClass("active").text("Hoạt động");
            } else {
                button.removeClass("active").addClass("inactive").text("Vô hiệu hóa");
            }
        });
    });

    // Xem chi tiết khách hàng
    $(document).on("click", ".view-detail", function () {
        var userId = $(this).data("id");

        $.get("modules/view_customer.php", { id: userId }, function (response) {
            $("#customerDetailContentUnique").html(response);
            var myModal = new bootstrap.Modal(document.getElementById('customerDetailModalUnique'));
            myModal.show();
        });
    });

    // ====== Tìm kiếm khách hàng ======
    $('#searchCustomerForm').submit(function(event) {
        event.preventDefault();
        $.post("modules/customers.php", $(this).serialize())
        .done(function(res) {
            $('#customerList').html($(res).find('#customerList').html());
        })
        .fail(function(xhr) {
            alert("Lỗi tìm kiếm: " + xhr.responseText);
        });
    });

    // ====== Lọc khách hàng ======
    $('#filterCustomerForm').submit(function(event) {
        event.preventDefault();
        $.post("modules/customers.php", $(this).serialize())
        .done(function(res) {
            $('#customerList').html($(res).find('#customerList').html());
        })
        .fail(function(xhr) {
            alert("Lỗi lọc: " + xhr.responseText);
        });
    });

    // ====== Phân trang giữ trạng thái ======
    $(document).on('click', '.customer-page', function(e) {
        e.preventDefault();
        var page = $(this).data('page');
        var searchData = $('#searchCustomerForm').serialize();
        var filterData = $('#filterCustomerForm').serialize();
        var formData = searchData + '&' + filterData + '&page=' + page;

        $.post("modules/customers.php", formData)
        .done(function(res) {
            $('#customerList').html($(res).find('#customerList').html());
        })
        .fail(function(xhr) {
            alert("Lỗi phân trang: " + xhr.responseText);
        });
    });
});
</script>
</body>
</html>

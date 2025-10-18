<?php
session_start();

if (isset($_POST['voucher_id']) && isset($_POST['discount_percent'])) {
    $_SESSION['selected_voucher'] = [
        'id' => $_POST['voucher_id'],
        'discount_percent' => $_POST['discount_percent']
    ];
    echo "Voucher đã lưu thành công.";
} else {
    echo "Dữ liệu không hợp lệ.";
}

<?php
include '../../config.php';

if ($_POST) {
    $id = $_POST['shipper_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];

    $conn->query("UPDATE shippers SET name='$name', phone='$phone', status='$status' WHERE id='$id'");

    echo "<tr id='row_$id'>
        <td>$id</td>
        <td>$name</td>
        <td>$phone</td>
        <td>" . ($status == 'active' ? 'Hoạt động' : 'Ngừng hoạt động') . "</td>
        <td>
            <button class='btn btn-warning btn-sm' onclick='openEditModal($id, \"$name\", \"$phone\", \"$status\")'>✏ Sửa</button>
            <button class='btn btn-danger btn-sm' onclick='deleteShipper($id)'>🗑 Xóa</button>
        </td>
    </tr>";
}
?>

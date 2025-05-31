<?php
include '../../config.php';

if ($_POST) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];

    $conn->query("INSERT INTO shippers (name, phone, status) VALUES ('$name', '$phone', '$status')");
    $id = $conn->insert_id;

}
?>

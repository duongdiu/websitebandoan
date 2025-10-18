<?php
session_start();
include '../config.php';

if (!isset($_SESSION['admin_id'])) {
    exit("Unauthorized");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ids = $_POST['ids'] ?? [];
    if (!empty($ids)) {
        $ids = array_map('intval', $ids);
        $ids_str = implode(",", $ids);

        $sql = "UPDATE admin_notifications SET is_read = 1 WHERE id IN ($ids_str)";
        $conn->query($sql);
    }
}
?>

<?php
require_once '../../config.php';

if (isset($_GET['id'])) {
    $staff_id = intval($_GET['id']);

    $sql = "DELETE FROM staff WHERE staff_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();

    header("Location: staff.php");
    exit;
}
?>

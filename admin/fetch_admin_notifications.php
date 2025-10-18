<?php
session_start();
include '../config.php';

// ✅ Chỉ cho admin hoặc staff mới xem
if (!isset($_SESSION['admin_id'])) {
    echo json_encode([]);
    exit();
}

$sql = "SELECT id, order_id, message, created_at 
        FROM admin_notifications 
        WHERE is_read = 0 
        ORDER BY created_at DESC 
        LIMIT 10";
$result = $conn->query($sql);

$notis = [];
while ($row = $result->fetch_assoc()) {
    $notis[] = $row;
}

echo json_encode($notis);
?>

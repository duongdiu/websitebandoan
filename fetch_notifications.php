<?php
session_start();
include 'config.php';
header("Content-Type: application/json; charset=UTF-8");


$user_id = $_SESSION['user_id'] ?? 0;

$sql = "SELECT id, message, created_at 
        FROM notifications 
        WHERE user_id = ? AND is_read = 0
        ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$notis = [];
while ($row = $res->fetch_assoc()) {
    $notis[] = $row;
}

echo json_encode($notis);

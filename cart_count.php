<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['cart_count' => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];

$cart_count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($cart_count_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_count_result = $stmt->get_result()->fetch_assoc();
$cart_count = $cart_count_result['total_items'] ?? 0;

echo json_encode(['cart_count' => $cart_count]);
?>

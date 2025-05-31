<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

if (isset($_POST['food_id'], $_POST['quantity'])) {
    $food_id = intval($_POST['food_id']);
    $quantity = intval($_POST['quantity']);
    $user_id = $_SESSION['user_id'];

    if ($quantity < 1) $quantity = 1;

    $query = "UPDATE cart SET quantity = ? WHERE user_id = ? AND food_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iii", $quantity, $user_id, $food_id);
    $stmt->execute();
}
?>

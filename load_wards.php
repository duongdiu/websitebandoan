<?php
include 'config.php'; // Kết nối database

if (!isset($_GET['district'])) {
    echo json_encode([]);
    exit();
}
$district = $_GET['district'];

// Lấy danh sách phường/xã dựa vào district
$stmt = $conn->prepare("SELECT name FROM wards WHERE district_name = ?");
$stmt->bind_param("s", $district);
$stmt->execute();
$result = $stmt->get_result();

$wards = [];
while ($row = $result->fetch_assoc()) {
    $wards[] = $row['name'];
}
echo json_encode($wards);
?>
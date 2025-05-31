<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "food_ordering");
if ($conn->connect_error) {
    die(json_encode(["error" => "Kết nối thất bại"]));
}

if (isset($_GET['query'])) {
    $searchTerm = "%" . $_GET['query'] . "%";
    $sql = "SELECT food_id, name, price, image FROM foods WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $foods = [];
    while ($row = $result->fetch_assoc()) {
        $foods[] = $row;
    }

    echo json_encode($foods, JSON_UNESCAPED_UNICODE);
    $stmt->close();
}

$conn->close();
?>

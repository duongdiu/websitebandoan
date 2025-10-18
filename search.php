<?php 
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli("localhost", "root", "", "food_ordering");
if ($conn->connect_error) {
    die(json_encode(["error" => "Kết nối thất bại"]));
}

// Bảo đảm MySQL trả về tiếng Việt có dấu
mysqli_set_charset($conn, "utf8mb4");

if (isset($_GET['query'])) {
    $searchTerm = "%" . $_GET['query'] . "%";
    $sql = "SELECT food_id, name, price, image FROM foods WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $foods = [];
    while ($row = $result->fetch_assoc()) {
        // Đảm bảo có đủ các key
        $foods[] = [
            "food_id" => (int)$row["food_id"],
            "name"    => $row["name"],
            "price"   => (int)$row["price"],
            "image"   => $row["image"]
        ];
    }

    echo json_encode($foods, JSON_UNESCAPED_UNICODE);
    $stmt->close();
}

$conn->close();
?>

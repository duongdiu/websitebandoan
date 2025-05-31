<?php
// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "food_ordering");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
include 'header.php';


// Lấy danh sách khuyến mãi
$sql = "SELECT * FROM promotions WHERE status = 'active' AND end_date >= CURDATE()";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khuyến Mãi 🎉</title>
    <link rel="stylesheet" href="style.css">
    <style>
body {
    font-family: Arial, sans-serif;
    text-align: center;
    background-color: #f8f8f8;
    margin: 0;
    padding: 0;
}

#promotions {
    padding: 30px 15px;
}

h2 {
    font-size: 28px;
    color: #e74c3c;
    font-weight: bold;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
}

.promotion-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    max-width: 1000px;
    margin: auto;
}

.promotion-item {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    width: 320px;
    text-align: center;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.promotion-item:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
}

.promotion-item h3 {
    margin: 10px 0;
    font-size: 20px;
    color: #e74c3c;
    font-weight: bold;
}

.promotion-item p {
    font-size: 16px;
    color: #333;
    margin: 10px 0;
}

.promotion-item span {
    font-size: 18px;
    font-weight: bold;
    color: #27ae60;
    display: block;
    margin: 10px 0;
}

.promotion-item img {
    width: 100%;
    border-radius: 8px;
    margin-bottom: 10px;
}

</style>

</head>
<body>
    <section id="promotions">
        <h2>🎉 Ưu Đãi Hôm Nay 🎉</h2>
        <div class="promotion-list">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="promotion-item">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <span>🔥 Giảm <?php echo $row['discount_percent']; ?>%!</span>
                    <p>⏳ Hạn: <?php echo $row['end_date']; ?></p>
                </div>
            <?php } ?>
        </div>
    </section>
</body>
</html>
<?php $conn->close(); ?>
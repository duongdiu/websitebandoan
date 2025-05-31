<?php include 'header.php'; ?>  

<?php  
$loggedIn = isset($_SESSION['user_id']); // Kiểm tra người dùng đã đăng nhập chưa  
?>  
<?php include 'popup.php'; ?>  
<script src="js/popup.js"></script>  
<?php  
// Kết nối CSDL  
$conn = new mysqli("localhost", "root", "", "food_ordering");  
if ($conn->connect_error) {  
    die("Kết nối thất bại: " . $conn->connect_error);  
}  

// Kiểm tra nếu có tham số tìm kiếm  
if (isset($_GET['query'])) {  
    $searchTerm = "%" . $_GET['query'] . "%";  

    // Truy vấn tìm kiếm món ăn  
    $sql = "SELECT * FROM foods WHERE name LIKE ?";  
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("s", $searchTerm);  
    $stmt->execute();  
    $result = $stmt->get_result();  

    echo "<h2 style='text-align: center;'>Kết quả tìm kiếm cho: " . htmlspecialchars($_GET['query']) . "</h2>";  
    echo "<div class='menu-container'>";  
    echo "<div class='menu-category'>";  
    echo "<div class='menu-items'>";  

    if ($result->num_rows > 0) {  
        while ($row = $result->fetch_assoc()) {  
            echo "<div class='menu-item'>";  
            echo "<img src='images/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'>";  
            echo "<h4>" . htmlspecialchars($row['name']) . "</h4>";  
            echo "<p class='price'>Giá: " . number_format($row['price'], 0, ',', '.') . " VNĐ</p>";  
            echo "<a href='#' class='order-btn'>ĐẶT MÓN</a>";  
            echo "</div>";  
        }  
    } else {  
        echo "<p>Không tìm thấy món ăn phù hợp.</p>";  
    }  

    echo "</div></div></div>";  
    $stmt->close();  
} else {  
    // Nếu không có tìm kiếm, hiển thị toàn bộ thực đơn  
    $sql_categories = "SELECT * FROM categories";  
    $result_categories = $conn->query($sql_categories);  
}  
?>  
<!DOCTYPE html>  
<html lang="vi">  

<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Thực đơn</title>  
    <link rel="stylesheet" href="style.css">  
    <style>  
        body {  
            font-family: Arial, sans-serif;  
            background-color: #f4f4f9;  
        }  

        .menu-container {  
            display: flex;  
            flex-wrap: wrap;  
            gap: 20px;  
            justify-content: center;  
        }  

        .menu-category {  
            width: 100%;  
        }  

        .menu-items {  
            display: grid;  
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));  
            gap: 20px;  
            justify-content: center;  
        }  

        .menu-item {  
            background: white;  
            border-radius: 10px;  
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);  
            text-align: center;  
            padding: 15px;  
            transition: transform 0.3s ease-in-out;  
        }  

        .menu-item:hover {  
            transform: scale(1.05);  
        }  

        .menu-item img {  
            width: 100%;  
            height: 180px;  
            object-fit: cover;  
            border-radius: 10px;  
        }  

        .menu-buttons {  
            display: flex;  
            justify-content: space-between;  
            align-items: center;  
        }  

        .order-btn,  
        .cart-btn {  
            background-color: #b71c1c;  
            color: white;  
            border: none;  
            padding: 8px 12px;  
            border-radius: 5px;  
            cursor: pointer;  
            transition: 0.3s;  
        }  

        .order-btn:hover,  
        .cart-btn:hover {  
            background-color: #8e0000;  
        }  

        .cart-btn {  
            background-color: white;  
            color: #b71c1c;  
            border: 1px solid #b71c1c;  
        }  

        /* Ẩn popup mặc định */  
        .popup {  
            display: none;  
            position: fixed;  
            top: 0;  
            left: 0;  
            width: 100%;  
            height: 100%;  
            background-color: rgba(0, 0, 0, 0.5);  
            z-index: 1000;  
        }  

        .popup-content {  
            position: absolute;  
            top: 50%;  
            left: 50%;  
            transform: translate(-50%, -50%);  
            background: white;  
            padding: 20px;  
            border-radius: 10px;  
            text-align: center;  
        }  

        .close {  
            position: absolute;  
            top: 10px;  
            right: 10px;  
            font-size: 20px;  
            cursor: pointer;  
        }  
        .price {
    font-size: 20px;  /* Tăng kích thước chữ */
    font-weight: bold; /* Chữ đậm */
    color: #d65a50;  /* Màu chữ đỏ như ảnh */
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2); /* Hiệu ứng nổi nhẹ */
    font-family: Arial, sans-serif; /* Font chữ đẹp hơn */
}
    </style>  
</head>  

<body>  
    <h1 style="text-align: center;">Thực Đơn Của Chúng Tôi</h1>   
<div class="menu-container">  
    <?php while ($category = $result_categories->fetch_assoc()) : ?>  
        <div class="menu-category">  
            <h2><?php echo htmlspecialchars($category['category_name']); ?></h2>  
            <div class="menu-items">  
                <?php  
                $category_id = $category['category_id'];  
                $sql_foods = "SELECT * FROM foods WHERE category_id = ?";  
                $stmt = $conn->prepare($sql_foods);  
                $stmt->bind_param("i", $category_id);  
                $stmt->execute();  
                $result_foods = $stmt->get_result();  

                if ($result_foods->num_rows > 0) :  
                    while ($food = $result_foods->fetch_assoc()) : ?>  
                        <!-- GẮN ID VÀO ĐÂY: id="food-..." -->
                        <div class="menu-item" id="food-<?php echo $food['food_id']; ?>">  
                            <img src="images/<?php echo htmlspecialchars($food['image']); ?>" alt="<?php echo htmlspecialchars($food['name']); ?>">  
                            <h4><?php echo htmlspecialchars($food['name']); ?></h4>  
                            <p><?php echo htmlspecialchars($food['description']); ?></p>  
                            <p class="price">Giá: <?php echo number_format($food['price'], 0, ',', '.'); ?> VNĐ</p>  

                            <div class="menu-buttons">  
                                <?php if ($loggedIn) : ?>  
                                    <a href="checkout.php?id=<?php echo $food['food_id']; ?>" class="order-btn">ĐẶT MÓN</a>  
                                    <button class="cart-btn" onclick="openQuantityPopup(<?php echo $food['food_id']; ?>, '<?php echo htmlspecialchars($food['name']); ?>', <?php echo $food['price']; ?>)">+ 🛒</button>  
                                <?php else : ?>  
                                    <button class="order-btn" onclick="requireLogin()">ĐẶT MÓN</button>  
                                    <button class="cart-btn" onclick="requireLogin()">+ 🛒</button>  
                                <?php endif; ?>  
                            </div>  
                        </div>  
                    <?php endwhile; ?>  
                <?php else : ?>  
                    <p>Chưa có món nào trong danh mục này.</p>  
                <?php endif;  
                $stmt->close();  
                ?>  
            </div>  
        </div>  
    <?php endwhile; ?>  
</div>  

<!-- THÊM SCRIPT Ở CUỐI FILE -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const foodId = urlParams.get("food_id");

    if (foodId) {
        const target = document.getElementById(`food-${foodId}`);
        if (target) {
            target.scrollIntoView({ behavior: "smooth", block: "center" });
            target.style.backgroundColor = "#ffffcc"; // Highlight tạm
            setTimeout(() => target.style.backgroundColor = "", 2000);
        }
    }
});
</script>

    <!-- Popup chọn số lượng -->  
    <div id="quantityPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('quantityPopup')">&times;</span>
        <h2>Số lượng</h2>
        <div class="quantity-selector">
            <button onclick="changeQuantity(-1)">-</button>
            <input type="number" id="quantityInput" value="1" min="1">
            <button onclick="changeQuantity(1)">+</button>
        </div>
        <button id="confirmAddToCart">Thêm vào giỏ hàng</button>
    </div>
</div>
    <div id="quantityPopup" class="popup">  
        <div class="popup-content">  
            <span class="close" onclick="closePopup('quantityPopup')">&times;</span>  
            <h2>Chọn số lượng</h2>  
            <p id="selectedFoodName"></p>  
            <div>  
                <button onclick="changeQuantity(-1)">-</button>  
                <input type="number" id="quantityInput" value="1" min="1">  
                <button onclick="changeQuantity(1)">+</button>  
            </div>  
            <button id="confirmAddToCart">Thêm vào giỏ hàng</button>  
        </div>  
    </div>  

    <!-- Popup cảnh báo đăng nhập -->  
    <div id="loginPopup" class="popup">  
        <div class="popup-content">  
            <span class="close" onclick="closePopup('loginPopup')">&times;</span>  
            <h2>Thông báo</h2>  
            <p>Bạn cần đăng nhập để sử dụng tính năng này.</p>  
            <button onclick="window.location.href='login.php'">Đăng nhập ngay</button>  
        </div>  
    </div>  

    <script>  
        var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;  
        var selectedFood = {}; // Lưu thông tin món ăn đang chọn  

        function changeQuantity(amount) {  
            let quantityInput = document.getElementById("quantityInput");  
            let newQuantity = parseInt(quantityInput.value) + amount;  
            if (newQuantity < 1) newQuantity = 1;  
            quantityInput.value = newQuantity;  
        }  

        document.getElementById("confirmAddToCart").addEventListener("click", function() {  
            let quantity = document.getElementById("quantityInput").value;  
            addToCart(selectedFood.foodId, selectedFood.foodName, selectedFood.price, quantity);  
            closePopup('quantityPopup');  
        });  

        function addToCart(foodId, foodName, price, quantity) {  
            let formData = new FormData();  
            formData.append("food_id", foodId);  
            formData.append("quantity", quantity);  

            fetch("cart.php", {  
                    method: "POST",  
                    body: formData  
                })  
                .then(response => response.text())  
                .then(data => {  
                    let trimmedData = data.trim().toLowerCase();  
                    console.log("📥 Phản hồi từ server:", trimmedData);  

                    if (trimmedData === "success") {  
                        alert(`✔ Đã thêm ${quantity} ${foodName} vào giỏ hàng!`);  
                        updateCartCount();  
                    } else {  
                        alert(`⚠ Lỗi khi thêm vào giỏ hàng: ${trimmedData}`);  
                    }  
                })  
                .catch(error => {  
                    console.error("🚨 Lỗi:", error);  
                    alert("❌ Lỗi hệ thống, vui lòng thử lại!");  
                });  
        }  

        function requireLogin() {  
            openPopup('loginPopup');  
        }  

        function updateCartCount() {  
            fetch("cart_count.php")  
                .then(response => response.text())  
                .then(count => {  
                    document.getElementById("cart-count").innerText = count;  
                })  
                .catch(error => console.error("Lỗi cập nhật giỏ hàng:", error));  
        }  

        function openPopup(id) {  
            document.getElementById(id).style.display = "block";  
        }  

        function closePopup(id) {  
            document.getElementById(id).style.display = "none";  
        }  

        // CHỈ GIỮ LẠI MỘT ĐỊNH NGHĨA HÀM NÀY  
        function openQuantityPopup(foodId, foodName, price) {  
            if (!isLoggedIn) {  
                requireLogin();  
                return;  
            }  

            selectedFood = {  
                foodId,  
                foodName,  
                price  
            };  
            document.getElementById("selectedFoodName").innerText = foodName;  
            document.getElementById("quantityInput").value = 1;  
            openPopup('quantityPopup');  
        }  
    </script>  
</body>  

</html>  
<?php $conn->close(); ?>  
<?php


if (isset($_SESSION['success_message'])) {
    echo "<div style='color: green; font-weight: bold;'>" . $_SESSION['success_message'] . "</div>";
    unset($_SESSION['success_message']); // chỉ hiển thị 1 lần
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLAVOR TOWN
    </title>
    <link rel="stylesheet" href="style.css">
    <!-- Thêm Swiper.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Thêm Swiper.js JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


</head>
<body>
     <!-- <div id="chat-toggle">
    <img src="images/chatgpt.png" alt="Chat Icon">
  </div>
  <!-- Hộp Chat 
  <div id="chat-container" class="hidden">
    <div id="chat-header">Chat AI 🤖</div>
    <div id="chat-box"></div>
    <div id="chat-input-container">
      <input type="text" id="chat-input" placeholder="Nhập tin nhắn...">
      <button onclick="sendMessage()">Gửi</button>
    </div>
  </div> -->
<?php include 'header.php'; 
     include 'config.php';
     ?>
     <?php include 'popup.php'; 
    ?>
     <script src="js/popup.js"></script>

     <div class="swiper mySwiper">
    <div class="swiper-wrapper">
        <div class="swiper-slide">
            <img src="images/banner2.webp" alt="Khuyến mãi lớn">
        </div>
        <div class="swiper-slide">
            <img src="images/banner1.webp" alt="Món ăn ngon">
        </div>
        <div class="swiper-slide">
            <img src="images/banner3.webp" alt="Giao hàng tận nơi">
        </div>
    </div>
    
    <!-- Nút điều hướng -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>

    <!-- Chấm tròn điều hướng -->
    <div class="swiper-pagination"></div>
</div>
<script src="js/popup.js"></script>

      <!-- Tiện ích nổi bật -->
    <div class="features">
        <div class="feature-item">
            <img src="images/fast.jpg" alt="Giao hàng nhanh">
            <h4>GIAO HÀNG NHANH</h4>
            <p>Cho tất cả đơn hàng</p>
        </div>
        <div class="feature-item">
            <img src="images/safe.jpg" alt="Sản phẩm an toàn">
            <h4>SẢN PHẨM AN TOÀN</h4>
            <p>Cam kết chất lượng</p>
        </div>
        <div class="feature-item">
            <img src="images/support.png" alt="Hỗ trợ 24/7">
            <h4>HỖ TRỢ 24/7</h4>
            <p>Tất cả ngày trong tuần</p>
        </div>
        <div class="feature-item">
            <img src="images/refund.jpg" alt="Hoàn lại tiền">
            <h4>HOÀN LẠI TIỀN</h4>
            <p>Nếu không hài lòng</p>
        </div>
    </div>

    <section class="menu-section">
    <h2>Các món best seller</h2>
    <div class="menu-items">
        <?php
        $loggedIn = isset($_SESSION['user_id']); // Kiểm tra đăng nhập
        $sql = "SELECT food_id, name, image, price FROM foods ORDER BY created_at DESC LIMIT 4";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="menu-item">';
                echo '<img src="images/' . $row["image"] . '" alt="' . $row["name"] . '">';
                echo '<h4>' . $row["name"] . '</h4>';
                echo '<p class="price">' . number_format($row["price"], 0, ',', '.') . ' VND</p>';
                echo '<div class="menu-buttons">';

                if ($loggedIn) {
                    echo '<a href="checkout.php?id=' . htmlspecialchars($row["food_id"]) . '" class="order-btn">ĐẶT MÓN</a>';
                    echo '<button class="cart-btn" onclick="addToCart(' . $row["food_id"] . ', \'' . $row["name"] . '\', ' . $row["price"] . ')">+ 🛒</button>';
                } else {
                    echo '<button class="order-btn" onclick="requireLogin()">ĐẶT MÓN</button>';
                    echo '<button class="cart-btn" onclick="requireLogin()">+ 🛒</button>';
                }
                echo '</div>'; // Đóng div menu-buttons
                echo '</div>'; // Đóng div menu-item
            }
        } else {
            echo '<p>Chưa có món ăn nào!</p>';
        }
        
        ?>
    </div>
    <div id="quantityPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('quantityPopup')">&times;</span>
        <h2>Chọn số lượng</h2>
        <p id="selectedFoodName"></p>
        <div class="quantity-selector">
            <button onclick="changeQuantity(-1)">-</button>
            <input type="number" id="quantityInput" value="1" min="1">
            <button onclick="changeQuantity(1)">+</button>
        </div>

        <button id="confirmAddToCart">Thêm vào giỏ hàng</button>
    </div>
</div>
    <a href="menu.php" class="view-more">Xem thêm</a>
</section>
    <!-- Popup đăng nhập -->
<div id="loginPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('loginPopup')">&times;</span>
        <h2>Thông báo</h2>
        <p>Bạn cần đăng nhập để sử dụng tính năng này.</p>
        <button onclick="window.location.href='login.php'">Đăng nhập ngay</button>
    </div>
</div>



    </nav>
    <button id="scrollTopBtn">⬆</button>
    
    <script>
        
        document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search");
    const resultsBox = document.getElementById("searchResults");

    searchInput.addEventListener("input", function () {
        let query = this.value.trim();
        if (query.length === 0) {
            resultsBox.innerHTML = "";
            resultsBox.style.display = "none";
            return;
        }

        fetch(`search.php?query=${query}`)
            .then(response => response.json())
            .then(data => {
                console.log("Dữ liệu trả về:", data); // Debug kiểm tra

                if (data.length > 0) {
                    resultsBox.innerHTML = data
                        .map(item => `<li onclick="selectItem('${item.food_id}', '${item.name}')">${item.name}</li>`)
                        .join("");
                    resultsBox.style.display = "block";
                } else {
                    resultsBox.innerHTML = "<li>Không tìm thấy món ăn</li>";
                    resultsBox.style.display = "block";
                }
            })
            .catch(error => console.error("Lỗi:", error));
    });

    window.selectItem = function (id, name) {
        searchInput.value = name;
        resultsBox.style.display = "none";
        window.location.href = `menu.php?category=${name}`; // Chuyển đến trang menu
    };

    document.addEventListener("click", function (event) {
        if (!searchInput.contains(event.target) && !resultsBox.contains(event.target)) {
            resultsBox.style.display = "none";
        }
    });
});
    </script>
    <!-- Reviews Section -->
<section id="reviews" class="reviews">  
    <h2>Đánh Giá</h2>  
    <div class="review-items">  
        <?php  
        // Kết nối CSDL  
        $conn = new mysqli("localhost", "root", "", "food_ordering");  

        // Kiểm tra kết nối  
        if ($conn->connect_error) {  
            die("Kết nối thất bại: " . $conn->connect_error);  
        }  

        // Truy vấn danh sách đánh giá (lấy cả số sao)  
        $sql = "SELECT users.name, reviews.rating, reviews.comment, reviews.reply   
                FROM reviews   
                JOIN users ON reviews.user_id = users.user_id   
                ORDER BY reviews.created_at DESC   
                LIMIT 5"; // Lấy 5 đánh giá mới nhất  
        $result = $conn->query($sql);  

        if ($result && $result->num_rows > 0) {  
            while ($row = $result->fetch_assoc()) {  
                echo "<div class='review-item'>";  
                echo "<h4>" . htmlspecialchars($row['name']) . "</h4>";  
            
                // Hiển thị số sao  
                echo "<p class='stars'>";  
                for ($i = 1; $i <= 5; $i++) {  
                    echo ($i <= $row['rating']) ? "⭐" : "☆";  
                }  
                echo "</p>";  
            
                // Hiển thị nhận xét  
                echo "<p>" . htmlspecialchars($row['comment']) . "</p>";  
            
                // Hiển thị phản hồi của admin nếu có  
                if (!empty($row['reply'])) {  
                    echo "<div class='admin-reply'>";  
                    echo "<strong>Cửa hàng:</strong> " . htmlspecialchars($row['reply']);  
                    echo "</div>";  
                } else {  
                    echo "<div class='admin-reply'>";  
                    echo "<strong>Cửa hàng:</strong> Chúng tôi rất cảm ơn bạn đã để lại đánh giá!";  
                    echo "</div>";  
                }  
            
                echo "</div>";  
            }  
        } else {  
            echo "<p>Chưa có đánh giá nào.</p>";  
        }  

        // Đóng kết nối  
        $conn->close();  
        ?>  
    </div>  
</section>  

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-links">
            <a href="#">Chính sách bảo mật</a>
            <a href="#">Điều khoản sử dụng</a>
            <a href="#">Liên hệ</a>
        </div>
        <p>&copy; 2025 FLAVOR TOWN. Tất cả các quyền được bảo lưu.</p>
    </footer>

    
<script>
    var swiper = new Swiper(".mySwiper", {
        loop: true, // Chạy vô hạn
        autoplay: {
            delay: 3000, // Tự động chuyển slide sau 3s
            disableOnInteraction: false, // Không dừng khi người dùng tương tác
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>





<script>
    var isLoggedIn = <?php echo $loggedIn ? 'true' : 'false'; ?>;
    var selectedFoodId, selectedFoodName, selectedPrice;

    function selectQuantityForOrder(foodId, foodName) {
        if (!isLoggedIn) {
            openPopup('loginPopup');
            return;
        }

        selectedFoodId = foodId;
        selectedFoodName = foodName;

        document.getElementById("quantityInput").value = 1;
        document.getElementById("selectedFoodName").innerText = "Món: " + foodName;
        openPopup('quantityPopup');

        // Gán sự kiện cho nút xác nhận đặt món
        document.getElementById("confirmOrder").onclick = function() {
            let quantity = document.getElementById("quantityInput").value;
            window.location.href = "checkout.php?id=" + selectedFoodId + "&quantity=" + quantity;
        };
    }

    function addToCart(foodId, foodName, price) {
        if (!isLoggedIn) {
            openPopup('loginPopup');
            return;
        }

        selectedFoodId = foodId;
        selectedFoodName = foodName;
        selectedPrice = price;

        document.getElementById("quantityInput").value = 1;
        document.getElementById("selectedFoodName").innerText = "Món: " + foodName;
        openPopup('quantityPopup');

        // Gán sự kiện cho nút thêm vào giỏ hàng
        document.getElementById("confirmAddToCart").onclick = function() {
            let quantity = document.getElementById("quantityInput").value;

            fetch("add_to_cart.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `food_id=${selectedFoodId}&quantity=${quantity}`
            })
            .then(response => response.text())
            .then(data => {
                alert(data); // Hiển thị phản hồi từ server
                closePopup('quantityPopup');
            })
            .catch(error => console.error("Lỗi:", error));
        };
    }

    function changeQuantity(amount) {
        let input = document.getElementById("quantityInput");
        let newValue = Math.max(1, parseInt(input.value) + amount);
        input.value = newValue;
    }

    function openPopup(id) {
        document.getElementById(id).style.display = "block";
    }

    function closePopup(id) {
        document.getElementById(id).style.display = "none";
    }

    function requireLogin() {
        openPopup('loginPopup'); // Mở popup đăng nhập thay vì chuyển hướng trang
    }
</script>
<?php if (isset($_SESSION['show_login_popup']) && $_SESSION['show_login_popup']): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        openPopup('loginPopup');
    });
</script>
<?php unset($_SESSION['show_login_popup']); endif; ?>

</body>
</html>


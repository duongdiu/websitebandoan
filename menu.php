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
function renderStars($rating, $showNumber = true, $reviewCount = null) {  
    $rounded = round($rating); // làm tròn sao để tô màu
    $html = '<div class="stars">';

    // Vẽ 5 ngôi sao
    for ($i = 1; $i <= 5; $i++) {
        $html .= ($i <= $rounded) 
            ? '<i class="fas fa-star active"></i>' 
            : '<i class="fas fa-star"></i>';
    }

    // Hiển thị số điểm trung bình và số lượt đánh giá
    if ($showNumber) {
        // số điểm trung bình (dù chưa có đánh giá vẫn hiện 5.0 vì query mặc định 5)
        $html .= '<span class="rating-number"> ' . number_format($rating, 1) . '</span>';
        
        // số lượt đánh giá (nếu null thì = 0)
        $count = ($reviewCount !== null) ? (int)$reviewCount : 0;
        $html .= '<span class="review-count"> (' . $count . ' đánh giá)</span>';
    }

    $html .= '</div>';
    return $html;
}



?>  
<!-- Start Easy AI Chat -->
<script
  src="https://widget.easyaichat.app/dist/widget/main.js" defer
  onload="window.EasyAIChat.init({handle:'dgdiufood'})">
</script>
<!-- End Easy AI Chat -->

<!DOCTYPE html>  
<html lang="vi">  

<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Thực đơn</title>  
    <!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

 
   <style>
/* ====== RESET CƠ BẢN ====== */
/* ====== RESET CƠ BẢN ====== */
.menu-container, 
.menu-container * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body, button, input, a {
    font-family: 'Roboto', Arial, sans-serif;
}

body {
    background-color: #fafafa;
    color: #333;
    line-height: 1.6;
}

/* ====== CONTAINER MENU ====== */
.menu-container {
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

/* ====== DANH MỤC ====== */
.menu-category {
    width: 100%;
}

.menu-category h2 {
    font-size: 26px;
    font-weight: bold;
    color: #d32f2f;
    text-align: center;
    margin-bottom: 20px;
    position: relative;
}

.menu-category h2::after {
    content: "";
    width: 60px;
    height: 3px;
    background: #d32f2f;
    display: block;
    margin: 10px auto 0;
    border-radius: 3px;
}

/* ====== DANH SÁCH MÓN ====== */
.menu-items {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

/* ====== MÓN ĂN ====== */
.menu-item {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    text-align: center;
    padding: 12px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s ease-in-out;
    position: relative;
    overflow: hidden;
    min-height: 320px;
}

.menu-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

/* ====== BEST SELLER BANNER ====== */
.best-seller-banner {
    position: absolute;
    top: 8px;
    left: 8px;
    background: linear-gradient(135deg, #ff6f00, #ff3d00);
    color: #fff;
    padding: 4px 8px;
    font-size: 12px;
    font-weight: bold;
    border-radius: 6px;
    z-index: 10;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
}

/* ====== ẢNH MÓN ====== */
.menu-item img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
}

.menu-item:hover img {
    transform: scale(1.04);
}

/* ====== TÊN & MÔ TẢ ====== */
.menu-item h4 {
    font-size: 18px;
    font-weight: 600;
    color: #222;
    margin-bottom: 4px;
}

.menu-item p {
    font-size: 14px;
    color: #666;
    margin: 6px 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;   /* chỉ hiển thị 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    min-height: 40px;        /* giữ chiều cao đồng đều */
}

/* ====== GIÁ ====== */
.price {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin: 8px 0;
    font-size: 16px;
    min-height: 24px; /* Giữ cố định chiều cao để các card đều nhau */
}

.price .original-price {
    text-decoration: line-through;
    color: gray;
}

.price .discounted-price {
    color: red;
    font-weight: bold;
}

.price .discount-percent {
    background-color: #d32f2f;
    font-size: 13px;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid #d32f2f;
    color: #fff;
    animation: blinkDiscount 1s infinite;
}

/* Hiệu ứng nhấp nháy */
@keyframes blinkDiscount {
    0%   { opacity: 1; }
    50%  { opacity: 0.4; }
    100% { opacity: 1; }
}

.price .final-price {
    font-weight: bold;
    color: black;
}


/* ====== SỐ LƯỢNG CÒN ====== */
.quantity {
    font-size: 13px;
    color: #555;
    margin-bottom: 10px;
}

/* ====== NÚT ====== */
.menu-buttons {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin-top: auto;
}

.order-btn,
.cart-btn {
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s ease;
    flex: 1;
}

.order-btn {
    background: linear-gradient(135deg, #d32f2f, #b71c1c);
    color: white;
    border: none;
}

.order-btn:hover {
    background: linear-gradient(135deg, #b71c1c, #8e0000);
}

.cart-btn {
    background-color: white;
    color: #d32f2f;
    border: 1px solid #d32f2f;
}

.cart-btn:hover {
    background: #d32f2f;
    color: white;
}
/* --- Overlay của popup --- */
/* Overlay (nền mờ) dùng chung cho tất cả popup */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

/* Hộp popup */
.popup-box {
    background: #fff;
    padding: 20px 25px;
    width: 320px;
    max-width: 90%;
    border-radius: 12px;
    position: relative;
    text-align: center;
    animation: popupFadeIn 0.25s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

/* Nút đóng */
.popup-box .close {
    position: absolute;
    top: 8px;
    right: 12px;
    font-size: 24px;
    color: #888;
    cursor: pointer;
    transition: color 0.2s ease;
}
.popup-box .close:hover {
    color: #000;
}

/* Tiêu đề */
.popup-box h2 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #333;
}

/* Tên món */
.popup-box .food-name {
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 16px;
    color: #444;
}

/* Khung điều khiển số lượng */
.popup-box .quantity-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
    gap: 8px;
}

/* Input số lượng */
.popup-box .quantity-controls input {
    width: 60px;
    height: 40px;
    text-align: center;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

/* Nút +/- */
.popup-box .quantity-controls button {
    width: 40px;
    height: 40px;
    font-size: 20px;
    font-weight: bold;
    color: #333;
    background: #f5f5f5;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.popup-box .quantity-controls button:hover {
    background: #eaeaea;
}

/* Nút hành động (Thêm vào giỏ hàng / Đặt ngay) */
.popup-box button#confirmAddToCart,
.popup-box button#confirmOrder {
    width: 100%;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    background: #f15a24;
    color: #fff;
    transition: background 0.2s ease;
}
.popup-box button#confirmAddToCart:hover,
.popup-box button#confirmOrder:hover {
    background: #d94d1f;
}

/* Hiệu ứng mở popup */
@keyframes popupFadeIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* --- Ô input số lượng --- */
#quantityInput {
    width: 60px;
    height: 40px;
    text-align: center;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

/* --- Nút xác nhận --- */
#confirmAddToCart {
    width: 100%;
    padding: 12px 0;
    background: #ff5722;
    color: white;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s ease;
}

#confirmAddToCart:hover {
    background: #e64a19;
}



/* ====== RESPONSIVE ====== */
@media (max-width: 768px) {
    .menu-category h2 {
        font-size: 22px;
    }

    .menu-item img {
        height: 140px;
    }

    .menu-item h4 {
        font-size: 16px;
    }

    .price {
        font-size: 14px;
    }

    .menu-buttons {
        flex-direction: column;
        gap: 6px;
    }
}

@media (max-width: 480px) {
    .menu-container {
        padding: 15px;
    }

    .menu-item img {
        height: 130px;
    }

    .menu-item h4 {
        font-size: 15px;
    }

    .order-btn,
    .cart-btn {
        width: 100%;
        padding: 10px;
        font-size: 14px;
    }
}
.menu-item .rating {
    display: flex;
    justify-content: center;  /* căn giữa theo chiều ngang */
    align-items: center;
    gap: 4px;
    margin: 6px 0;
}
.stars {
    display: flex;
    align-items: center;
    font-size: 18px; /* kích thước sao */
    gap: 4px;
    margin: 4px 0;
}

.stars i {
    color: #ccc; /* sao mặc định xám */
    transition: color 0.2s;
}

.stars i.active {
    color: #FFD700; /* sao vàng */
}

.stars .rating-number {
    margin-left: 6px;
    font-weight: bold;
    color: #333;
    font-size: 14px;
}

.stars .review-count {
    margin-left: 4px;
    color: #777;
    font-size: 13px;
}

.menu-item h4 {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    margin: 8px 0;
    white-space: nowrap;       /* Không cho xuống dòng */
    overflow: hidden;          /* Ẩn phần chữ thừa */
    text-overflow: ellipsis;   /* Hiện dấu "..." nếu quá dài */
    max-width: 100%;           /* Giữ trong khung .menu-item */
}
#scrollTopBtn {
    display: none; /* ẩn mặc định */
    position: fixed;
    bottom: 40px;
    right: 40px;
    z-index: 1000;
    background-color: #007bff;
    color: #fff;
    border: none;
    outline: none;
    padding: 10px 15px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

#scrollTopBtn:hover {
    background-color: #0056b3;
    transform: scale(1.1);
}
/* ===== FOOTER GỌN NHẸ ===== */
.footer {
  background: #1f1f1f;
  color: #f1f1f1;
  padding: 5px 0 1px;

  font-family: "Inter", "Segoe UI", Arial, sans-serif;
  text-align: center;
}

/* container canh giữa */
.footer-container {
  max-width: 800px;
  margin: 0 auto;
}

/* Tiêu đề */
.footer h4 {
  color: #ff7b00;
  font-size: 18px;
  margin-bottom: 12px;
  font-weight: 700;
  text-transform: uppercase;
}

/* Danh sách liên hệ */
.contact-info {
  list-style: none;
  padding: 0;
  margin: 0 0 12px;
  font-size: 14px;
  line-height: 1.8;
}

.contact-info li {
  color: #ccc;
}

.contact-info i {
  color: #ff7b00;
  margin-right: 8px;
}

.social-icons {
  margin-top: 10px;
  display: flex;
  justify-content: center;
  gap: 12px; /* khoảng cách đều giữa các icon */
}

.social-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #ff7b00;
  color: #fff;
  font-size: 16px;
  transition: all 0.3s ease;
}

.social-icons a:hover {
  background: #fff;
  color: #ff7b00;
  transform: translateY(-3px);
}

/* Bản quyền */
.footer-bottom {
  margin-top: 16px;
  padding-top: 10px;
  border-top: 1px solid #333;
}

.footer-bottom p {
  color: #aaa;
  font-size: 13px;
  margin: 0;
}

/* Responsive */
@media (max-width: 600px) {
  .footer {
    padding: 25px 10px;
  }
  .contact-info li {
    font-size: 13px;
  }
}


</style>

</head>  

<body>  
   
<div class="menu-container">    
    <?php while ($category = $result_categories->fetch_assoc()) : ?>  
        <div class="menu-category" id="category-<?php echo $category['category_id']; ?>">
            <h2><?php echo htmlspecialchars($category['category_name']); ?></h2>
            <div class="menu-items">

                <?php  
                $category_id = $category['category_id'];

                $sql_foods = "
    SELECT 
        f.food_id, 
        f.name, 
        f.image, 
        f.price,
        f.so_luong,
        f.description,
        p.discount_percent,
        COALESCE(AVG(r.rating), 5) AS avg_rating,
        COUNT(r.id) AS review_count,
        COALESCE(SUM(oi.quantity), 0) AS total_ordered
    FROM foods AS f
    LEFT JOIN promotion_foods AS pf 
        ON f.food_id = pf.food_id
    LEFT JOIN promotions AS p 
        ON pf.promotion_id = p.id 
        AND p.status = 'active'
        AND CURDATE() BETWEEN p.start_date AND p.end_date
    LEFT JOIN reviews AS r 
        ON f.food_id = r.food_id
    LEFT JOIN order_items AS oi 
        ON f.food_id = oi.food_id
    LEFT JOIN orders AS o 
        ON oi.order_id = o.order_id 
        AND o.order_status = 'completed'
    WHERE f.category_id = ?
    GROUP BY f.food_id, f.name, f.image, f.price, f.so_luong, f.description, p.discount_percent
    ORDER BY f.created_at DESC
";

                $stmt = $conn->prepare($sql_foods);
                $stmt->bind_param("i", $category_id);
                $stmt->execute();
                $result_foods = $stmt->get_result();

                if ($result_foods->num_rows > 0) :
                    while ($food = $result_foods->fetch_assoc()) :

                        // Tính giá sau khi giảm
                        $originalPrice = $food["price"];
                        $discountPercent = $food["discount_percent"];
                        $finalPrice = $originalPrice;

                        if (!empty($discountPercent) && $discountPercent > 0) {
                            $finalPrice = $originalPrice - ($originalPrice * $discountPercent / 100);
                        }
                ?>  

                        <div class="menu-item" id="food-<?php echo $food['food_id']; ?>">  
                            <a href="food_detail.php?id=<?php echo $food['food_id']; ?>">
        <img src="images/<?php echo htmlspecialchars($food['image']); ?>" 
             alt="<?php echo htmlspecialchars($food['name']); ?>">
    </a>
                            <?php if (!empty($food['total_ordered']) && $food['total_ordered'] >= 10): ?>
                                <div class="best-seller-banner">🔥 Best Seller</div>
                            <?php endif; ?>

                            <h4 title="<?php echo htmlspecialchars($food['name']); ?>">
        <a href="food_detail.php?id=<?php echo $food['food_id']; ?>" style="text-decoration:none; color:inherit;">
            <?php echo htmlspecialchars($food['name']); ?>
        </a>
    </h4>

    
</h4> 
                            <p><?php echo htmlspecialchars($food['description'] ?? ''); ?></p>  
<div class="rating">
                <?php echo renderStars($food["avg_rating"], true, $food["review_count"]); ?>
            </div>
<!-- Hiển thị giá và khuyến mãi -->
<p class="price">
    <?php if (!empty($discountPercent) && $discountPercent > 0) : ?>
        <span class="original-price" style="text-decoration: line-through; color: gray; margin-right: 6px;">
            <?php echo number_format($originalPrice, 0, ',', '.'); ?> VND
        </span>
        <span class="discounted-price" style="color: red; font-weight: bold; margin-right: 6px;">
            <?php echo number_format($finalPrice, 0, ',', '.'); ?> VND
        </span>
        <span class="discount-percent" style="color: white;">
            (-<?php echo $discountPercent; ?>%)
        </span>
    <?php else : ?>
        <span class="final-price" style="font-weight: bold; color: black;">
            <?php echo number_format($originalPrice, 0, ',', '.'); ?> VND
        </span>
    <?php endif; ?>
</p>

                            <!-- Hiển thị số lượng còn -->
                            <p class="quantity">
                                Số lượng còn: <strong><?php echo (int)$food['so_luong']; ?></strong>
                            </p>

                            <!-- Nút đặt món và thêm vào giỏ -->
                            <div class="menu-buttons"> 
    <?php if ($food['so_luong'] > 0) : ?>
        <button class="order-btn" 
            onclick="selectQuantityForOrder(
                <?php echo $food['food_id']; ?>,
                '<?php echo htmlspecialchars($food['name']); ?>'
            )">ĐẶT MÓN</button>

        <button class="cart-btn" 
            onclick="openQuantityPopup(
                <?php echo $food['food_id']; ?>,
                '<?php echo htmlspecialchars($food['name']); ?>',
                <?php echo $finalPrice; ?>
            )">+ 🛒</button>
    <?php else : ?>
        <button class="order-btn" disabled style="background-color: #ccc;">HẾT HÀNG</button>
    <?php endif; ?>
</div>


                        </div>

                <?php 
                    endwhile;
                else : 
                    echo '<p>Chưa có món nào trong danh mục này.</p>';
                endif;

                $stmt->close();
                ?>  
            </div>  
        </div>  
    <?php endwhile; ?>  
</div>  
<button id="scrollTopBtn" title="Lên đầu trang">⬆</button>
   <!-- ===== FOOTER ===== -->
<footer class="footer"> 
  <div class="footer-container">

    <div class="footer-column">
      <h4>Liên hệ</h4>
      <ul class="contact-info">
        <li><i class="fa fa-map-marker"></i> 59 Mai Dịch, Hà Nội</li>
        <li><i class="fa fa-phone"></i> 0336 697 915</li>
        <li><i class="fa fa-envelope"></i> support@tiemanvat.vn</li>
      </ul>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 <strong>Tiệm Ăn Vặt</strong>. Tất cả các quyền được bảo lưu.</p>
  </div>
</footer>

<script>
// Lấy nút
const scrollTopBtn = document.getElementById("scrollTopBtn");

// Hiển thị nút khi cuộn xuống cuối trang
window.onscroll = function() {
    if (window.scrollY > 300) { // xuất hiện khi cuộn xuống 300px
        scrollTopBtn.style.display = "block";
    } else {
        scrollTopBtn.style.display = "none";
    }
};

// Khi click, scroll lên đầu trang mượt
scrollTopBtn.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get("category_id");

    if (categoryId) {
        const target = document.getElementById(`category-${categoryId}`);
        if (target) {
            target.scrollIntoView({ behavior: "smooth", block: "start" });
            target.style.backgroundColor = "#ffffcc"; // Highlight tạm
            setTimeout(() => target.style.backgroundColor = "", 2000);
        }
    }
});
</script>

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
<div id="quantityPopup" class="popup-overlay popup-quantity">
  <div class="popup-box">
    <span class="close" onclick="closePopup('quantityPopup')">&times;</span>
    <h2>Chọn số lượng</h2>
    <p class="food-name" id="selectedFoodName">Tên món ăn</p>

    <div class="quantity-controls">
      <button onclick="changeQuantity(-1)">-</button>
      <input type="number" id="quantityInput" value="1" min="1">
      <button onclick="changeQuantity(1)">+</button>
    </div>

    <button id="confirmAddToCart">Thêm vào giỏ hàng</button>
  </div>
</div>

<!-- Popup đặt ngay -->
<div id="orderPopup" class="popup-overlay popup-order">
  <div class="popup-box">
    <span class="close" onclick="closePopup('orderPopup')">&times;</span>
    <h2>Chọn số lượng</h2>
    <p class="food-name" id="selectedFoodNameOrder">Tên món ăn</p>

    <div class="quantity-controls">
      <button onclick="changeQuantityOrder(-1)">-</button>
      <input type="number" id="quantityInputOrder" value="1" min="1">
      <button onclick="changeQuantityOrder(1)">+</button>
    </div>

    <button id="confirmOrder">Đặt ngay</button>
  </div>
</div>

<!-- Popup cảnh báo đăng nhập -->
<div id="loginPopup" class="popup-overlay popup-login">
  <div class="popup-box">
    <span class="close" onclick="closePopup('loginWarning')">&times;</span>
    <h2>Thông báo</h2>
    <p>Bạn cần đăng nhập để sử dụng tính năng này.</p>
    <button onclick="openPopup('loginPopup')">Đăng nhập ngay</button>
  </div>
</div>

    <script>  
        var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;  
        var selectedFood = {}; // Lưu thông tin món ăn đang chọn  
        function selectQuantityForOrder(foodId, foodName) {
    if (!isLoggedIn) {
        openPopup('loginPopup');
        return;
    }

    selectedFoodId = foodId;
    selectedFoodName = foodName;

    document.getElementById("quantityInputOrder").value = 1;
    document.getElementById("selectedFoodNameOrder").innerText = "Món: " + foodName;
    openPopup('orderPopup');

    document.getElementById("confirmOrder").onclick = function() {
        let quantity = document.getElementById("quantityInputOrder").value;
        window.location.href = "checkout.php?id=" + selectedFoodId + "&quantity=" + quantity;
    };
}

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
  document.getElementById(id).style.display = "flex"; // quan trọng: phải là flex
}
function closePopup(id) {
  document.getElementById(id).style.display = "none";
}

        // CHỈ GIỮ LẠI MỘT ĐỊNH NGHĨA HÀM NÀY  
        function openQuantityPopup(foodId, foodName, price) {
    selectedFood = { foodId, foodName, price };
    document.getElementById("selectedFoodName").innerText = foodName;
    document.getElementById("quantityInput").value = 1;
    openPopup('quantityPopup');
}


    </script>  
</body>  

</html>  
<?php $conn->close(); ?>  
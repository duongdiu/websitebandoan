<?php


if (isset($_SESSION['success_message'])) {
    echo "<div style='color: green; font-weight: bold;'>" . $_SESSION['success_message'] . "</div>";
    unset($_SESSION['success_message']); // chỉ hiển thị 1 lần
}

?>

<?php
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
<!-- Font Awesome cho icon sao -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIỆM ĂN VẶT
    </title>
    <link rel="stylesheet" href="style.css">
    <!-- Thêm Swiper.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Thêm Swiper.js JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


</head>
<body>
<?php include 'header.php'; 
     include 'config.php';
     ?>
     <?php include 'popup.php'; 
    ?>
   <?php include 'chat_widget.php'; 
    ?>
   

    
     <script src="js/popup.js"></script>

    <div class="swiper mySwiper">  
  <div class="swiper-wrapper">
    <div class="swiper-slide">
      <a href="promotions.php">
        <img src="images/slide2.png" alt="Khuyến mãi lớn">
      </a>
    </div>
    <div class="swiper-slide">
      <a href="blog_detail.php?id=3">
        <img src="images/slide1.png" alt="Món ăn ngon">
      </a>
    </div>
    <div class="swiper-slide">
      <a href="blog_detail.php?id=2">
        <img src="images/blog2.png" alt="Bí quyết làm hamburger">
      </a>
    </div>
  </div>
</div>

    
    <!-- Nút điều hướng -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>

    <!-- Chấm tròn điều hướng -->
    <div class="swiper-pagination"></div>
</div>

<style>
/* chỉnh chiều cao swiper */
/* ==== Swiper Container ==== */
.swiper.mySwiper { 
    width: 1200px;
    height: 400px !important;
    z-index: 1;
    border-radius: 14px;
    overflow: hidden;  /* tránh ảnh tràn khung */
}

/* ==== Slide Ảnh ==== */
.swiper.mySwiper .swiper-slide img {
    width: 1200px;        /* luôn full theo khung cha */
    height: 100%;
    object-fit: contain;   /* ảnh lấp đầy khung, không méo */
    border-radius: 14px;
}

/* ==== Pagination (chấm tròn) ==== */
.swiper-pagination {
  bottom: 140px !important;   /* dịch lên trên so với đáy, chỉnh số px tùy ý */
  /* Hoặc có thể dùng top nếu muốn đặt sát phía trên */
  /* top: 10px; */
}

.swiper-pagination-bullet {
  background: #ddd;
  opacity: 1;
  transition: all 0.3s;
}

.swiper-pagination-bullet-active {
  background: #ff5722;   /* màu nổi bật khi active */
  transform: scale(1.2);
}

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


/* ====== CONTAINER MENU ====== */
.menu-container {
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    gap: 60px; /* khoảng cách giữa các danh mục */
    max-width: 1200px;
    margin: 0 auto;
}

/* ====== DANH MỤC ====== */
.menu-category {
    width: 100%;
    padding-bottom: 30px;
    border-bottom: 2px solid #f3f3f3; /* ngăn cách danh mục */
}

.menu-category:last-child {
    border-bottom: none; /* bỏ border ở danh mục cuối */
}

.menu-category h2 {
    font-size: 28px;
    font-weight: bold;
    color: #d32f2f;
    text-align: center;
    margin-bottom: 30px;
    position: relative;
}

.menu-category h2::after {
    content: "";
    width: 80px;
    height: 4px;
    background: #d32f2f;
    display: block;
    margin: 12px auto 0;
    border-radius: 4px;
}
.menu-items {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
    align-items: stretch;
}
/* Card món ăn */
.menu-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
    text-align: center;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;   /* canh từ trên xuống */
    transition: all 0.3s ease-in-out;
    position: relative;
    overflow: hidden;
    height: 100%;
}

/* Ảnh món ăn cố định tỉ lệ */
.menu-item img {
    width: 100%;
    height: 180px;          /* cố định chiều cao */
    object-fit: cover;      /* ảnh fill khung, cắt thừa */
    border-radius: 10px;
}

/* Tên món ăn */
.menu-item h4 {
    font-size: 16px;
    font-weight: bold;
    margin: 12px 0 6px;
    min-height: 20px;       /* giữ chỗ đều */
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Số lượng còn lại */
.quantity {
    font-size: 13px;
    color: #555;
    margin: 4px 0 8px;
    min-height: 18px; /* đảm bảo dòng này không đẩy lệch */
}

/* Giá */
.price {
    margin-top: auto; /* ép giá và nút xuống cuối */
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}


/* Nút đặt món */
.menu-item .order-btn {
    margin-top: 12px;
    padding: 10px 16px;
    background: #a93226;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}
.menu-item .order-btn:hover {
    background: #922b21;
}


/* ====== GIÁ ====== */
.price {
    margin-top: auto; /* đẩy xuống cuối card */
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

/* Giá gốc gạch ngang */
.price .original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}

/* Giá sau khi giảm */
.price .discounted-price {
    color: #d32f2f;
    font-size: 16px;
    font-weight: bold;
}

/* Discount % kiểu banner nhấp nháy */
.price .discount-percent {
    background: linear-gradient(135deg, #ff1744, #d50000);
    font-size: 13px;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 12px;
    color: #fff;
    animation: blinkDiscount 1s infinite;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

/* Hiệu ứng nhấp nháy */
@keyframes blinkDiscount {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}

/* ====== SỐ LƯỢNG CÒN ====== */
.quantity {
    font-size: 13px;
    color: #555;
    margin-bottom: 10px;
}


/* Hiệu ứng mở popup */
@keyframes popupFadeIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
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
/* Overlay popup (áp dụng cho cả quantity & order) */
#quantityPopup,
#orderPopup {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}

/* Khung chính */
#quantityPopup .popup-content,
#orderPopup .popup-content {
    background: #fff;
    padding: 20px 25px;
    width: 320px;
    max-width: 90%;
    border-radius: 12px;
    position: relative;
    text-align: center;
    animation: qtyFadeIn 0.25s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

/* Hiệu ứng mở */
@keyframes qtyFadeIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* Nút đóng */
#quantityPopup .close,
#orderPopup .close {
    position: absolute;
    top: 8px; right: 12px;
    font-size: 24px;
    color: #888;
    cursor: pointer;
    transition: color 0.2s ease;
}
#quantityPopup .close:hover,
#orderPopup .close:hover { color: #000; }

/* Tiêu đề popup */
#quantityPopup h2,
#orderPopup h2 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #333;
}

/* Tên món ăn */
#quantityPopup p,
#orderPopup p {
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 16px;
    color: #444;
}

/* Cụm controls (- 1 +) */
#quantityPopup .quantity-controls,
#orderPopup .quantity-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
    gap: 8px;
}

#quantityPopup .quantity-controls button,
#orderPopup .quantity-controls button {
    width: 40px; height: 40px;
    font-size: 20px;
    font-weight: bold;
    color: #333;
    background: #f5f5f5;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}
#quantityPopup .quantity-controls button:hover,
#orderPopup .quantity-controls button:hover { background: #eaeaea; }

/* Input số lượng */
#quantityPopup .quantity-controls input,
#orderPopup .quantity-controls input {
    width: 60px; height: 40px;
    text-align: center;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

/* Nút xác nhận (thêm giỏ hàng / đặt ngay) */
#confirmAddToCart,
#confirmOrder {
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
#confirmAddToCart:hover,
#confirmOrder:hover { background: #e64a19; }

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
/* 🌟 TIỆN ÍCH NỔI BẬT */
.features {
  display: flex;
  justify-content: space-between;
  align-items: stretch; /* ✅ giúp các item có chiều cao bằng nhau */
  flex-wrap: wrap;
  gap: 20px;
  padding: 30px 60px;
  background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
  border-radius: 16px;
  margin-top: 30px;
}

/* từng khối */
.features .feature-item {
  flex: 1;
  min-width: 200px;
  background: #fff;
  text-align: center;
  border-radius: 12px;
  padding: 20px 15px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
  display: flex;
  flex-direction: column;       /* ✅ sắp xếp icon - text theo cột */
  justify-content: space-between; /* ✅ căn đều theo chiều dọc */
}

/* hover nhẹ */
.features .feature-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

/* icon */
.features .feature-item img {
  width: 60px;
  height: 60px;
  object-fit: contain;
  margin: 0 auto 12px;
  transition: transform 0.3s ease;
}
.features .feature-item:hover img {
  transform: scale(1.08);
}

/* tiêu đề */
.features .feature-item h4 {
  color: #d32f2f;
  margin-bottom: 6px;
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 0.3px;
}

/* mô tả */
.features .feature-item p {
  color: #555;
  font-size: 14px;
  line-height: 1.4;
  margin: 0 auto;
  flex-grow: 1; /* ✅ giúp giữ cân đối chiều cao các đoạn mô tả */
}

/* responsive */
@media (max-width: 768px) {
  .features {
    flex-direction: column;
    padding: 20px;
  }
  .features .feature-item {
    width: 100%;
  }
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

   <div class="menu-container">

    <!-- ===== BEST SELLER ===== -->
    <section class="menu-category">
        <h2>Các món Best Seller</h2>
        <div class="menu-items">
            <?php
            $loggedIn = isset($_SESSION['user_id']); 

         $sql_best_seller = "
    SELECT 
        f.food_id, 
        f.name, 
        f.image, 
        f.price,
        f.so_luong,
        p.discount_percent,
        COALESCE(AVG(r.rating), 5) AS avg_rating, -- Điểm trung bình đánh giá
        COUNT(DISTINCT r.id) AS review_count,     -- Đếm số review duy nhất của món ăn
        COALESCE(SUM(oi.quantity), 0) AS total_sold -- Tổng số lượng bán ra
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
    GROUP BY 
        f.food_id, f.name, f.image, f.price, f.so_luong, p.discount_percent
    ORDER BY total_sold DESC
    LIMIT 4
";



            $result_best = $conn->query($sql_best_seller);

            if ($result_best && $result_best->num_rows > 0) {
                while ($row = $result_best->fetch_assoc()) {
                    $originalPrice = $row["price"];
                    $discountPercent = $row["discount_percent"];
                    $finalPrice = $originalPrice;

                    if (!empty($discountPercent) && $discountPercent > 0) {
                        $finalPrice = $originalPrice - ($originalPrice * $discountPercent / 100);
                    }

                    echo '<div class="menu-item">';
                    echo '<span class="best-seller-banner">Best Seller</span>';
                   echo '<img src="images/' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
echo '<h4 title="' . htmlspecialchars($row["name"]) . '">';
echo '<a href="food_detail.php?id=' . urlencode($row["food_id"]) . '" style="text-decoration:none; color:inherit;">';
echo htmlspecialchars($row["name"]);
echo '</a>';
echo '</h4>';

                    echo renderStars($row["avg_rating"], true, $row["review_count"]);


                    if (!empty($discountPercent) && $discountPercent > 0) {
                        echo '<p class="price">';
                        echo '<span class="original-price">' . number_format($originalPrice, 0, ',', '.') . ' VND</span> ';
                        echo '<span class="discounted-price">' . number_format($finalPrice, 0, ',', '.') . ' VND</span>';
                        echo '<span class="discount-percent">-' . $discountPercent . '%</span>';
                        echo '</p>';
                    } else {
                        echo '<p class="price">' . number_format($originalPrice, 0, ',', '.') . ' VND</p>';
                    }
                    echo '<p class="quantity">Còn lại: ' . (int)$row["so_luong"] . ' phần</p>';


echo '<div class="menu-buttons">'; 
if ($loggedIn) {
    echo '<button class="order-btn" onclick="selectQuantityForOrder(' 
        . $row["food_id"] . ', \'' . htmlspecialchars($row["name"]) . '\')">ĐẶT MÓN</button>';
    echo '<button class="cart-btn" onclick="addToCart(' 
        . $row["food_id"] . ', \'' . htmlspecialchars($row["name"]) . '\', ' . $finalPrice . ')">+ 🛒</button>';
} else {
    echo '<button class="order-btn" onclick="requireLogin()">ĐẶT MÓN</button>';
    echo '<button class="cart-btn" onclick="requireLogin()">+ 🛒</button>';
}
echo '</div>'; 

                    echo '</div>'; 
                }
            } else {
                echo '<p>Chưa có dữ liệu best seller!</p>';
            }
            ?>
        </div>
    </section>

    <!-- ===== DANH MỤC ===== -->
    <?php
    $sql_categories = "SELECT category_id, category_name FROM categories ORDER BY category_name ASC";
    $result_categories = $conn->query($sql_categories);

    if ($result_categories && $result_categories->num_rows > 0) {
        while ($cat = $result_categories->fetch_assoc()) {
            echo '<section class="menu-category">';
            echo '<h2>' . htmlspecialchars($cat["category_name"]) . '</h2>';
            echo '<div class="menu-items">';

            $sql_foods = "
    SELECT 
        f.food_id,
        f.name,
        f.image,
        f.price,
        f.so_luong,
        p.discount_percent,
        COALESCE(AVG(r.rating), 5) AS avg_rating,
        COUNT(r.id) AS review_count
    FROM foods AS f
    LEFT JOIN promotion_foods AS pf 
        ON f.food_id = pf.food_id
    LEFT JOIN promotions AS p 
        ON pf.promotion_id = p.id
        AND p.status = 'active'
        AND CURDATE() BETWEEN p.start_date AND p.end_date
    LEFT JOIN reviews AS r 
        ON f.food_id = r.food_id
    WHERE f.category_id = {$cat['category_id']}
    GROUP BY f.food_id, f.name, f.image, f.price, f.so_luong, p.discount_percent
    ORDER BY f.created_at DESC
    LIMIT 4
";


            $result_foods = $conn->query($sql_foods);

            if ($result_foods && $result_foods->num_rows > 0) {
                while ($row = $result_foods->fetch_assoc()) {
                    $originalPrice = $row["price"];
                    $discountPercent = $row["discount_percent"];
                    $finalPrice = $originalPrice;

                    if (!empty($discountPercent) && $discountPercent > 0) {
                        $finalPrice = $originalPrice - ($originalPrice * $discountPercent / 100);
                    }

                    echo '<div class="menu-item">';
                    echo '<img src="images/' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
echo '<h4 title="' . htmlspecialchars($row["name"]) . '">';
echo '<a href="food_detail.php?id=' . urlencode($row["food_id"]) . '" style="text-decoration:none; color:inherit;">';
echo htmlspecialchars($row["name"]);
echo '</a>';
echo '</h4>';
                    echo renderStars($row["avg_rating"], true, $row["review_count"]);




                    if (!empty($discountPercent) && $discountPercent > 0) {
                        echo '<p class="price">';
                        echo '<span class="original-price">' . number_format($originalPrice, 0, ',', '.') . ' VND</span> ';
                        echo '<span class="discounted-price">' . number_format($finalPrice, 0, ',', '.') . ' VND</span>';
                        echo '<span class="discount-percent">-' . $discountPercent . '%</span>';
                        echo '</p>';
                    } else {
                        echo '<p class="price">' . number_format($originalPrice, 0, ',', '.') . ' VND</p>';
                    }
                    echo '<p class="quantity">Còn lại: ' . (int)$row["so_luong"] . ' phần</p>';

                    echo '<div class="menu-buttons">';
                    if ($loggedIn) {
                       echo '<button class="order-btn" onclick="selectQuantityForOrder(' 
     . $row["food_id"] . ', \'' . htmlspecialchars($row["name"]) . '\')">ĐẶT MÓN</button>';

                        echo '<button class="cart-btn" onclick="addToCart(' . $row["food_id"] . ', \'' . htmlspecialchars($row["name"]) . '\', ' . $finalPrice . ')">+ 🛒</button>';
                    } else {
                        echo '<button class="order-btn" onclick="requireLogin()">ĐẶT MÓN</button>';
                        echo '<button class="cart-btn" onclick="requireLogin()">+ 🛒</button>';
                    }
                    echo '</div>';
                    echo '</div>'; 
                }
            } else {
                echo '<p>Chưa có món ăn trong danh mục này.</p>';
            }

            echo '</div>'; 
            echo '</section>';
        }
    } else {
        echo '<p>Chưa có danh mục nào!</p>';
    }
    ?>
<!-- Popup thêm vào giỏ -->
<div id="quantityPopup" class="popup"> 
  <div class="popup-content">
    <span class="close" onclick="closePopup('quantityPopup')">&times;</span>
    <h2>Chọn số lượng</h2>
    <p id="selectedFoodName">Tên món ăn</p>
    
    <div class="quantity-controls">
      <button onclick="changeQuantity(-1,'quantityInput')">-</button>
      <input type="number" id="quantityInput" value="1" min="1">
      <button onclick="changeQuantity(1,'quantityInput')">+</button>
    </div>

    <button id="confirmAddToCart">Thêm vào giỏ hàng</button>
  </div>
</div>

<!-- Popup đặt ngay -->
<div id="orderPopup" class="popup">
  <div class="popup-content">
    <span class="close" onclick="closePopup('orderPopup')">&times;</span>
    <h2>Chọn số lượng</h2>
    <p id="selectedFoodNameOrder">Tên món ăn</p>

    <div class="quantity-controls">
      <button onclick="changeQuantity(-1,'quantityInputOrder')">-</button>
      <input type="number" id="quantityInputOrder" value="1" min="1">
      <button onclick="changeQuantity(1,'quantityInputOrder')">+</button>
    </div>

    <button id="confirmOrder">Đặt ngay</button>
  </div>
</div>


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

        fetch(`search.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                console.log("Dữ liệu trả về:", data); // Debug kiểm tra

                if (data.length > 0) {
                    resultsBox.innerHTML = data
                        .map(item => `
                            <li onclick="selectItem(${item.food_id}, '${item.name}')">
                                ${item.name}
                            </li>
                        `)
                        .join("");
                    resultsBox.style.display = "block";
                } else {
                    resultsBox.innerHTML = "<li>Không tìm thấy món ăn</li>";
                    resultsBox.style.display = "block";
                }
            })
            .catch(error => console.error("Lỗi:", error));
    });

    // ✅ Chuyển sang menu.php?food_id=... thay vì category
    window.selectItem = function (id, name) {
        searchInput.value = name;
        resultsBox.style.display = "none";
        window.location.href = `menu.php?food_id=${id}`;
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

        // Truy vấn danh sách đánh giá chỉ lấy những đánh giá đã được duyệt
        $sql = "SELECT users.name, reviews.rating, reviews.comment, reviews.reply   
                FROM reviews   
                JOIN users ON reviews.user_id = users.user_id   
                WHERE reviews.status = 'approved'  
                ORDER BY reviews.created_at DESC   
                LIMIT 5"; // Lấy 5 đánh giá mới nhất đã được duyệt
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
    var selectedFoodId, selectedFoodName, selectedPrice, maxQuantity;

    // ===== Đặt món trực tiếp =====
    function selectQuantityForOrder(foodId, foodName, maxQty) {
        if (!isLoggedIn) {
            openPopup('loginPopup');
            return;
        }

        selectedFoodId = foodId;
        selectedFoodName = foodName;
        maxQuantity = maxQty; // lấy từ server (so_luong)

        let input = document.getElementById("quantityInputOrder");
        input.value = 1;
        input.setAttribute("max", maxQuantity);

        document.getElementById("selectedFoodNameOrder").innerText = "Món: " + foodName;
        openPopup('orderPopup');

        document.getElementById("confirmOrder").onclick = function() {
    let input = document.getElementById("quantityInputOrder");
    let quantity = parseInt(input.value);

    if (isNaN(quantity) || quantity < 1) {
        alert("⚠ Số lượng không hợp lệ!");
        return;
    }

    if (quantity > maxQuantity) {
        alert("⚠ Số lượng vượt quá tồn kho! Chỉ còn " + maxQuantity + " món.");
        return; // ❌ Dừng hẳn, không chạy checkout
    }

    // ✅ Chỉ chạy khi hợp lệ
    window.location.href = "checkout.php?id=" + selectedFoodId + "&quantity=" + quantity;
};
    }

    // ===== Thêm vào giỏ =====
    function addToCart(foodId, foodName, price, maxQty) {
        if (!isLoggedIn) {
            openPopup('loginPopup');
            return;
        }

        selectedFoodId = foodId;
        selectedFoodName = foodName;
        selectedPrice = price;
        maxQuantity = maxQty;

        let input = document.getElementById("quantityInput");
        input.value = 1;
        input.setAttribute("max", maxQuantity);

        document.getElementById("selectedFoodName").innerText = "Món: " + foodName;
        openPopup('quantityPopup');

        document.getElementById("confirmAddToCart").onclick = function() {
            let quantity = parseInt(input.value);

            if (isNaN(quantity) || quantity < 1) {
                alert("⚠ Số lượng không hợp lệ!");
                return;
            }

            if (quantity > maxQuantity) {
                alert("⚠ Số lượng vượt quá tồn kho! Chỉ còn " + maxQuantity + " món.");
                return; // ❌ Không thêm vào giỏ
            }

            let formData = new FormData();
            formData.append("food_id", selectedFoodId);
            formData.append("quantity", quantity);
            formData.append("price", selectedPrice);

            fetch("add_to_cart.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    alert(`✔ ${data.message}`);
                    updateCartCount(data.cart_count);
                } else {
                    alert(`⚠ ${data.message}`);
                }
                closePopup('quantityPopup');
            })
            .catch(error => {
                console.error("🚨 Lỗi:", error);
                alert("❌ Lỗi hệ thống, vui lòng thử lại!");
            });
        };
    }

    // ===== Hỗ trợ popup =====
    function openPopup(id) {
        document.getElementById(id).style.display = "block";
    }
    function closePopup(id) {
        document.getElementById(id).style.display = "none";
    }

    // ===== Hàm thay đổi số lượng với giới hạn =====
    function changeQuantity(step, inputId) {
        let input = document.getElementById(inputId);
        let current = parseInt(input.value) || 1;
        let newVal = current + step;

        if (newVal < 1) newVal = 1;
        if (newVal > maxQuantity) newVal = maxQuantity;

        input.value = newVal;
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


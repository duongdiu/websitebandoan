<?php include 'header.php'; ?>  
<?php

include 'config.php';

if (!isset($_GET['id'])) {
    die("Món ăn không tồn tại.");
}

$food_id = (int) $_GET['id'];

// 1. Lấy thông tin món ăn
$sql = "SELECT f.*, p.discount_percent 
        FROM foods f
        LEFT JOIN promotion_foods pf ON f.food_id = pf.food_id
        LEFT JOIN promotions p ON pf.promotion_id = p.id 
             AND p.status = 'active' 
             AND NOW() BETWEEN p.start_date AND p.end_date
        WHERE f.food_id = $food_id
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$food = mysqli_fetch_assoc($result);

if (!$food) {
    die("Không tìm thấy món ăn!");
}

// Tính giá cuối
$finalPrice = $food['price'];
if (!empty($food['discount_percent'])) {
    $finalPrice = $food['price'] * (1 - $food['discount_percent'] / 100);
}

// 2. Lấy đánh giá
$sql_reviews = "
    SELECT r.*, u.name AS user_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.user_id
    WHERE r.food_id = $food_id
    ORDER BY r.created_at DESC";
$result_reviews = mysqli_query($conn, $sql_reviews);

// Trung bình rating
$sql_avg = "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_reviews 
            FROM reviews WHERE food_id = $food_id";
$avg = mysqli_fetch_assoc(mysqli_query($conn, $sql_avg));
$avg_rating = round($avg['avg_rating'], 1);
$total_reviews = $avg['total_reviews'];

// 3. Món liên quan (cùng category)
$sql_related = "SELECT food_id, name, price, image 
                FROM foods 
                WHERE category_id = " . intval($food['category_id']) . " 
                  AND food_id != $food_id 
                LIMIT 4";
$related = mysqli_query($conn, $sql_related);
?>
<?php
// Hàm hiển thị 5 sao
function renderStarsFixed($rating) {
    $fullStars = floor($rating); // số sao đầy
    $halfStar  = ($rating - $fullStars >= 0.5) ? 1 : 0; // nửa sao
    $emptyStars = 5 - $fullStars - $halfStar;

    $stars = str_repeat("⭐", $fullStars);   // sao vàng
    if ($halfStar) {
        $stars .= "⭐"; // có thể đổi thành ký hiệu khác cho nửa sao, hoặc để nguyên ⭐
    }
    $stars .= str_repeat("☆", $emptyStars); // sao rỗng

    return $stars;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($food['name']); ?></title>
<link rel="stylesheet" href="style.css">  
<style>
    body {
  font-family: 'Segoe UI', Arial, sans-serif;
  margin: 0;
  padding: 0;
  background: #fafafa;
  color: #333;
}

.container {
  max-width: 1200px;
  margin: auto;
  padding: 20px;
}

/* --- HEADER THÔNG TIN CƠ BẢN --- */
.food-detail {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.food-detail .image {
  display: flex;
  justify-content: center;
  align-items: center;
}

.food-detail .image img {
  width: 300px;       /* Chiều rộng cố định */
  height: 200px;      /* Chiều cao cố định */
  object-fit: cover;  /* Giữ tỷ lệ và cắt vừa khung */
  border-radius: 12px;
}
/* Thông tin */
.food-detail .info h1 {
  margin-top: 0;
  font-size: 26px;
  color: #222;
}
.food-detail .price {
  font-size: 22px;
  color: #e53935;
  font-weight: bold;
}
.food-detail .old-price {
  text-decoration: line-through;
  color: #888;
  margin-left: 10px;
  font-size: 16px;
}
.food-detail .stock {
  margin-top: 10px;
  font-size: 14px;
  color: #4caf50;
}
.food-detail .description {
  margin: 15px 0;
  line-height: 1.5;
  font-size: 15px;
}

/* CTA */
.cta {
  display: flex;
  gap: 15px;
  margin-top: 20px;
}
.cta button {
  flex: 1;
  padding: 12px;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
}
.btn-order { background: #ff5722; color: #fff; }
.btn-order:hover { background: #e64a19; }
.btn-cart { background: #2196f3; color: #fff; }
.btn-cart:hover { background: #1976d2; }

/* --- SECTION CHUNG --- */
.section {
  background: #fff;
  margin-top: 25px;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}
.section h2 {
  font-size: 20px;
  margin-bottom: 15px;
  color: #444;
  border-left: 4px solid #ff5722;
  padding-left: 10px;
}

/* --- NGUYÊN LIỆU --- */
.ingredients ul {
  list-style: none;
  padding: 0;
}
.ingredients li {
  padding: 6px 0;
  border-bottom: 1px dashed #eee;
}

/* --- DINH DƯỠNG --- */
.nutrition {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 15px;
  text-align: center;
}
.nutrition .item {
  background: #f5f5f5;
  padding: 10px;
  border-radius: 8px;
}
.nutrition .item span {
  display: block;
  font-weight: bold;
  font-size: 16px;
  color: #222;
}
.nutrition .item small {
  font-size: 12px;
  color: #555;
}

/* --- ĐÁNH GIÁ --- */
/* --- ĐÁNH GIÁ --- */
#reviews-section {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  margin-top: 25px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.05);

  text-align: left;
}

#reviews-summary .summary {
display: flex;
  align-items: flex-start; /* thay vì center */
  justify-content: flex-start; /* đảm bảo nằm về bên trái */
  gap: 12px;
  margin-bottom: 15px;
  text-align: left; /* chữ luôn bám trái */
}

#avg-stars {
  font-size: 24px;
  color: #ffc107; /* vàng đẹp hơn */
}

#avg-rating {
  font-size: 15px;
  color: #555;
}

#reviews-list .review {
  border-top: 1px solid #eee;
  padding: 12px 0;
}

.review-user {
  font-weight: bold;
  color: #333;
}

.review-stars {
  margin-left: 8px;
  font-size: 16px;
  color: #ffc107;
}

.review-comment {
  margin: 6px 0 0 0;
  font-size: 14px;
  line-height: 1.5;
  color: #444;
}

#no-review {
  color: #777;
  font-style: italic;
}

/* --- ĐỀ XUẤT --- */
.related {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}
.related .card {
  flex: 1 1 calc(25% - 15px); /* 4 món trên 1 hàng */
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  border-radius: 8px;
  overflow: hidden;
  text-align: center;
  background: #fff;
}
.related .card img {
 width: 100%;
  height: 180px;        /* tất cả ảnh cùng chiều cao */
  object-fit: cover;    /* cắt cho vừa khung, không méo */
  display: block;
}
.related .card h3 {
  font-size: 16px;
  margin: 10px 0;
}
.related .card button {
  background: #ff5722;
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
}
.related .card button:hover {
  background: #e64a19;
}

/* --- RESPONSIVE --- */
@media (max-width: 768px) {
  .food-detail {
    grid-template-columns: 1fr;
  }
  .nutrition {
    grid-template-columns: repeat(2, 1fr);
  }
}

</style>
</head>
<body>
<div class="container">

  <!-- 1. THÔNG TIN CƠ BẢN -->
  <div class="food-detail">
    <div class="image">
      <img src="images/<?php echo htmlspecialchars($food['image']); ?>" 
           alt="<?php echo htmlspecialchars($food['name']); ?>">
    </div>
    <div class="info">
      <h1><?php echo htmlspecialchars($food['name']); ?></h1>
      <div>
        <span class="price"><?php echo number_format($finalPrice,0,',','.'); ?>₫</span>
        <?php if (!empty($food['discount_percent'])): ?>
          <span class="old-price"><?php echo number_format($food['price'],0,',','.'); ?>₫</span>
        <?php endif; ?>
      </div>
      <div class="stock">
        <?php if ($food['so_luong'] > 0): ?>
            Còn <?php echo $food['so_luong']; ?> suất
        <?php else: ?>
            <span style="color:red">Hết hàng</span>
        <?php endif; ?>
      </div>
      <p class="description"><?php echo nl2br(htmlspecialchars($food['description'])); ?></p>

      <!-- CTA -->
      <div class="cta">
        <button class="btn-order" onclick="window.location.href='checkout.php?id=<?php echo $food['food_id']; ?>&quantity=1'">Đặt món ngay</button>
        <button class="btn-cart" onclick="addToCart(<?php echo $food['food_id']; ?>,'<?php echo htmlspecialchars($food['name']); ?>',<?php echo $finalPrice; ?>)">+ Thêm vào giỏ</button>
      </div>
    </div>
  </div>

  <!-- 3. NGUYÊN LIỆU -->
  <div class="section ingredients">
    <h2>Nguyên liệu chính</h2>
    <ul>
      <li><strong>Nguyên liệu chính:</strong> <?php echo htmlspecialchars($food['nguyen_lieu'] ?? 'Đang cập nhật'); ?></li>
          </ul>
  </div>

  <!-- 4. DINH DƯỠNG -->
  <div class="section nutrition-section">
    <h2>Thông tin dinh dưỡng (1 suất)</h2>
    <div class="nutrition">
      <div class="item"><span><?php echo $food['calories'] ?? '---'; ?></span><small>Calories</small></div>
      <div class="item"><span><?php echo $food['protein'] ?? '---'; ?>g</span><small>Protein</small></div>
      <div class="item"><span><?php echo $food['fat'] ?? '---'; ?>g</span><small>Fat</small></div>
      <div class="item"><span><?php echo $food['carbs'] ?? '---'; ?>g</span><small>Carbs</small></div>
      <div class="item"><span><?php echo $food['fiber'] ?? '---'; ?>g</span><small>Chất xơ</small></div>
    </div>
  </div>

 
<!-- 5. ĐÁNH GIÁ --> 
<div class="section reviews" id="reviews-section">
  <h2>Đánh giá & phản hồi</h2>

  <div id="reviews-summary">
    <?php if ($total_reviews > 0): ?>
      <div class="summary">
        <div id="avg-stars" class="stars">
          <?php echo renderStarsFixed($avg_rating); ?>
        </div>
        <span id="avg-rating">
          <?php echo $avg_rating; ?>/5 (<?php echo $total_reviews; ?> lượt đánh giá)
        </span>
      </div>
    <?php else: ?>
      <p id="no-review">Chưa có đánh giá nào cho món này.</p>
    <?php endif; ?>
  </div>

  <div id="reviews-list">
    <?php while($review = mysqli_fetch_assoc($result_reviews)): ?>
      <div class="review">
        <strong class="review-user"><?php echo htmlspecialchars($review['user_name']); ?></strong>
        <span class="stars review-stars">
          <?php echo renderStarsFixed($review['rating']); ?>
        </span>
        <p class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</div>


  <div class="section related-section">
  <h2>Món liên quan</h2>
  <div class="related">
    <?php while($rel = mysqli_fetch_assoc($related)): ?>
      <div class="card">
        <img src="images/<?php echo htmlspecialchars($rel['image']); ?>" alt="">
        <h3><?php echo htmlspecialchars($rel['name']); ?></h3>
        <button onclick="window.location.href='food_detail.php?id=<?php echo $rel['food_id']; ?>'">Xem chi tiết</button>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</div>
<script>
function addToCart(id,name,price){
    let formData = new FormData();
    formData.append("food_id", id);
    formData.append("quantity", 1);
    formData.append("price", price);

    fetch("add_to_cart.php", {
        method: "POST",
        body: formData
    })
    .then(res=>res.json())
    .then(data=>{
        alert(data.message);
    });
}
</script>
</body>
</html>

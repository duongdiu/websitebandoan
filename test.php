<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết món ăn</title>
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

/* Ảnh */
.food-detail .image {
  display: flex;
  justify-content: center;
  align-items: center;
}
.food-detail .image img {
  max-width: 100%;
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

/* --- NGUYÊN LIỆU --- */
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
.reviews .summary {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 15px;
}
.reviews .stars {
  font-size: 22px;
  color: gold;
}
.reviews .review {
  border-top: 1px solid #eee;
  padding: 10px 0;
}
.reviews .review strong {
  color: #333;
}
.reviews .review .stars {
  font-size: 16px;
  color: gold;
  margin-left: 5px;
}

/* --- ĐỀ XUẤT --- */
.related {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}
.related .card {
  background: #fff;
  padding: 15px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  text-align: center;
}
.related .card img {
  max-width: 100%;
  border-radius: 8px;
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
      <img src="images/food.jpg" alt="Tên món ăn">
    </div>
    <div class="info">
      <h1>Phở Bò Truyền Thống</h1>
      <div>
        <span class="price">45,000₫</span>
        <span class="old-price">55,000₫</span>
      </div>
      <div class="stock">Còn 12 suất</div>
      <p class="description">
        Món phở bò truyền thống hương vị đậm đà, nước dùng ninh từ xương bò nhiều giờ.
        Thích hợp cho bữa sáng và bữa trưa.
      </p>

      <!-- CTA -->
      <div class="cta">
        <button class="btn-order">Đặt món ngay</button>
        <button class="btn-cart">+ Thêm vào giỏ</button>
      </div>
    </div>
  </div>

  <!-- 3. NGUYÊN LIỆU -->
  <div class="section ingredients">
    <h2>Nguyên liệu chính</h2>
    <ul>
      <li><strong>Nguyên liệu chính:</strong> Bò, bánh phở</li>
      <li><strong>Gia vị:</strong> Hành, gừng, hoa hồi</li>
      <li><strong>Khác:</strong> Rau thơm, chanh, ớt</li>
    </ul>
  </div>

  <!-- 4. DINH DƯỠNG -->
  <div class="section nutrition-section">
    <h2>Thông tin dinh dưỡng (1 suất)</h2>
    <div class="nutrition">
      <div class="item"><span>350</span><small>Calories</small></div>
      <div class="item"><span>25g</span><small>Protein</small></div>
      <div class="item"><span>12g</span><small>Fat</small></div>
      <div class="item"><span>45g</span><small>Carbs</small></div>
      <div class="item"><span>3g</span><small>Chất xơ</small></div>
    </div>
  </div>

  <!-- 5. ĐÁNH GIÁ -->
  <div class="section reviews">
    <h2>Đánh giá & phản hồi</h2>
    <div class="summary">
      <div class="stars">⭐⭐⭐⭐☆</div>
      <span>4.5/5 (120 lượt đánh giá)</span>
    </div>
    <div class="review">
      <strong>Nguyễn An</strong> <span class="stars">⭐⭐⭐⭐⭐</span>
      <p>Phở rất ngon, nước dùng ngọt tự nhiên.</p>
    </div>
    <div class="review">
      <strong>Trần Bình</strong> <span class="stars">⭐⭐⭐⭐</span>
      <p>Hương vị chuẩn, nhưng hơi ít thịt.</p>
    </div>
  </div>

  <!-- 7. ĐỀ XUẤT MÓN LIÊN QUAN -->
  <div class="section related-section">
    <h2>Món liên quan</h2>
    <div class="related">
      <div class="card">
        <img src="images/combo1.jpg" alt="">
        <h3>Combo Phở + Nước cam</h3>
        <button>Đặt ngay</button>
      </div>
      <div class="card">
        <img src="images/traicay.jpg" alt="">
        <h3>Tráng miệng trái cây</h3>
        <button>Đặt ngay</button>
      </div>
    </div>
  </div>

</div>
</body>
</html>

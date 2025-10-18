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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
 
    <style>
/* ===== GIAO DIỆN SHOPEEFOOD CHO KHUYẾN MÃI ===== */
body {
  font-family: "Inter", "Segoe UI", Arial, sans-serif;
  background-color: #fff6f1;
  margin: 0;
  padding: 0;
  text-align: center;
}

#promotions {
  padding: 40px 15px;
  background: linear-gradient(180deg, #fff6f1 0%, #ffffff 100%);
}

h2 {
  font-size: 28px;
  font-weight: 700;
  color: #ff5722;
  margin-bottom: 30px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.promotion-list {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
  max-width: 1200px;
  margin: auto;
}

/* ===== ITEM ===== */
.promotion-item {
  background: #fff;
  border-radius: 14px;
  width: 280px;
  overflow: hidden;
  position: relative;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}

.promotion-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* ===== ẢNH ===== */
.promotion-item img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

/* Badge giảm giá */
.promotion-item::before {
  content: "🔥 SALE HOT 🔥";
  position: absolute;
  top: 12px;
  left: -30px;
  background: linear-gradient(90deg, #ff7b00, #ff3d00);
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  padding: 3px 40px;
  transform: rotate(-30deg);
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
  animation: blink 1.5s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.6; }
}

/* ===== NỘI DUNG ===== */
.promotion-content {
  padding: 15px 15px 20px;
}

.promotion-content h3 {
  font-size: 18px;
  color: #ff5722;
  font-weight: 700;
  margin-bottom: 8px;
}

.promotion-content p {
  font-size: 14px;
  color: #444;
  line-height: 1.5;
  margin: 5px 0;
}

.promotion-content .discount {
  font-size: 16px;
  font-weight: 700;
  color: #d32f2f;
  margin: 8px 0;
}

.promotion-content .expiry {
  font-size: 13px;
  color: #777;
}

/* ===== NÚT CTA ===== */
.promotion-content .btn-apply {
  display: inline-block;
  margin-top: 12px;
  background: linear-gradient(90deg, #ff5722, #ff7b00);
  color: #fff;
  padding: 8px 16px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
}

.promotion-content .btn-apply:hover {
  background: linear-gradient(90deg, #ff7b00, #ff3d00);
  box-shadow: 0 3px 8px rgba(255,123,0,0.3);
  transform: scale(1.05);
}
/* ===== ẢNH ===== */
.promotion-item img {
  width: 100%;
  height: 200px;              /* Tăng chiều cao để hình rõ hơn */
  object-fit: cover;          /* Cắt khung hợp lý, không méo */
  display: block;
  border-bottom: 3px solid #ff7b00; /* Viền cam tạo cảm giác năng động như ShopeeFood */
  transition: transform 0.4s ease, filter 0.4s ease;
}

.promotion-item:hover img {
  transform: scale(1.05);     /* Zoom nhẹ khi hover */
  filter: brightness(1.05);   /* Tăng sáng 5% */
}


/* Responsive */
@media (max-width: 768px) {
  .promotion-item {
    width: 90%;
  }
}

/* ===== FOOTER (giữ nguyên style gọn nhẹ của bạn) ===== */
.footer {
  background: #1f1f1f;
  color: #f1f1f1;
  padding: 8px 0 4px;
  font-family: "Inter", "Segoe UI", Arial, sans-serif;
  text-align: center;
}
.footer-container { max-width: 800px; margin: 0 auto; }
.footer h4 { color: #ff7b00; font-size: 18px; margin-bottom: 10px; font-weight: 700; text-transform: uppercase; }
.contact-info { list-style: none; padding: 0; margin: 0 0 12px; font-size: 14px; line-height: 1.8; color: #ccc; }
.contact-info i { color: #ff7b00; margin-right: 8px; }
.social-icons { margin-top: 8px; display: flex; justify-content: center; gap: 10px; }
.social-icons a { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: #ff7b00; color: #fff; transition: all 0.3s ease; }
.social-icons a:hover { background: #fff; color: #ff7b00; transform: translateY(-3px); }
.footer-bottom { margin-top: 8px; border-top: 1px solid #333; padding-top: 6px; }
.footer-bottom p { color: #aaa; font-size: 13px; margin: 0; }

@media (max-width: 600px) {
  .footer { padding: 15px 10px; }
  .contact-info li { font-size: 13px; }
}

</style>

</head>
<body>
    <section id="promotions">
  <h2>🎉 ƯU ĐÃI HOT TRONG HÔM NAY 🎉</h2>
  <div class="promotion-list">
    <?php while ($row = $result->fetch_assoc()) { ?>
      <div class="promotion-item">
        <?php 
          // ✅ Hiển thị ảnh khuyến mãi từ cột image
          if (!empty($row['image'])) {
              echo "<img src='images/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['title']) . "'>";
          } else {
              echo "<img src='images/default-promo.jpg' alt='Khuyến mãi'>";
          }
        ?>
        
        <div class="promotion-content">
          <h3><?php echo htmlspecialchars($row['title']); ?></h3>
          <p><?php echo htmlspecialchars($row['description']); ?></p>
          <div class="discount">🔥 Giảm <?php echo $row['discount_percent']; ?>%</div>
          <p class="expiry">⏳ Hạn: <?php echo date("d-m-Y", strtotime($row['end_date'])); ?></p>
          <a href="menu.php" class="btn-apply">Đặt ngay</a>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

    
</body>
</html>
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
<!-- Start Easy AI Chat -->
<script
  src="https://widget.easyaichat.app/dist/widget/main.js" defer
  onload="window.EasyAIChat.init({handle:'dgdiufood'})">
</script>
<!-- End Easy AI Chat -->

<?php $conn->close(); ?>
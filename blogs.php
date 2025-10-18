<?php
include 'config.php'; // Kết nối database
include 'header.php'; // Header chứa menu

// Lấy danh sách bài viết từ database
$result = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Tin tức ẩm thực</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   
    <style>
        
        h2 {
            text-align: center;
            color: #333;
        }

        .blog-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .blog-card {
            width: 300px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
        }

        .blog-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .blog-card .content {
            padding: 15px;
        }

        .blog-card h3 {
            margin: 0;
            font-size: 18px;
            color: #e45a25;
        }

        .blog-card p {
            font-size: 14px;
            color: #666;
            margin: 10px 0;
        }

        .blog-card a {
            display: inline-block;
            padding: 8px 12px;
            background: #e45a25;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .blog-card a:hover {
            background: #c44a1e;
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
    <h2>Tin tức ẩm thực</h2>
    <div class="blog-container">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="blog-card">
                <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <div class="content">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($row['content']), 0, 100) . '...'; ?></p>
                    <a href="blog_detail.php?id=<?php echo $row['id']; ?>">Đọc tiếp</a>
                </div>
            </div>
        <?php } ?>
    </div>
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

</body>
</html>

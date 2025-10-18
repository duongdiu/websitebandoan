<?php
include 'config.php';
include 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_prepare($conn, "SELECT * FROM blogs WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$blog = mysqli_fetch_assoc($result);

if (!$blog) {
    echo "<h2>Bài viết không tồn tại</h2>";
    include 'footer.php';
    exit;
}
?>
 <?php include 'chat_widget.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($blog['content']), 0, 160)); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($blog['title']); ?>, blog, tin tức">
    <meta name="author" content="Your Website">
    <title><?php echo htmlspecialchars($blog['title']); ?> | Your Website</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
    <style>
        .blog-detail * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: #f5f5f5;
            color: #333;
        }

        .blog-detail {
            max-width: 1200px;
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .blog-detail img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .blog-detail img:hover {
            transform: scale(1.02);
        }

        .blog-detail .breadcrumb {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .blog-detail .breadcrumb a {
            color: #e45a25;
            text-decoration: none;
        }

        .blog-detail .breadcrumb a:hover {
            text-decoration: underline;
        }

        .blog-detail h2 {
            color: #e45a25;
            font-size: 2.5em;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .blog-detail .meta {
            font-size: 0.9em;
            color: #777;
            margin-bottom: 20px;
        }

        .blog-detail .meta .date {
            margin-right: 15px;
        }

        .blog-detail p {
            font-size: 1.1em;
            color: #444;
            margin-bottom: 20px;
        }

        .blog-detail .social-share {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .blog-detail .social-share a {
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .blog-detail .social-share .facebook {
            background: #3b5998;
        }

        .blog-detail .social-share .facebook:hover {
            background: #2d4373;
        }

        .blog-detail .social-share .twitter {
            background: #1da1f2;
        }

        .blog-detail .social-share .twitter:hover {
            background: #0d95e8;
        }

        @media (max-width: 768px) {
            .blog-detail {
                width: 95%;
                padding: 20px;
                margin: 20px auto;
            }

            .blog-detail h2 {
                font-size: 2em;
            }

            .blog-detail img {
                max-height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="blog-detail">
        <div class="breadcrumb">
            <a href="index.php">Trang chủ</a> &gt; <span><?php echo htmlspecialchars($blog['title']); ?></span>
        </div>
        <?php if (!empty($blog['image']) && file_exists("images/" . $blog['image'])): ?>
            <img src="images/<?php echo htmlspecialchars($blog['image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" loading="lazy">
        <?php else: ?>
            <div style="text-align: center; color: #777;">Hình ảnh không khả dụng</div>
        <?php endif; ?>
        <h2><?php echo htmlspecialchars($blog['title']); ?></h2>
        <div class="meta">
            <span class="date">Đăng ngày: <?php echo date('d/m/Y H:i', strtotime($blog['created_at'])); ?></span>
        </div>
        <p><?php echo nl2br(htmlspecialchars($blog['content'])); ?></p>
        <div class="social-share">
            <a href="https://www.facebook.com/sharer/sharer.php?u=https://dgdiu.food/food_order/?id=<?php echo $id; ?>" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i> Chia sẻ</a>
            <a href="https://twitter.com/intent/tweet?url=https://dgdiu.food/food_order/?id=<?php echo $id; ?>" target="_blank" class="twitter"><i class="fab fa-twitter"></i> Tweet</a>
        </div>
    </div>
    
</body>
</html>
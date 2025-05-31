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
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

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
</body>
</html>

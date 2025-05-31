<?php
include 'config.php';
include 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM blogs WHERE id = $id");
$blog = mysqli_fetch_assoc($query);

if (!$blog) {
    echo "<h2>Bài viết không tồn tại</h2>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .blog-detail {
            width: 70%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .blog-detail img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .blog-detail h2 {
            color: #e45a25;
            margin-top: 20px;
        }

        .blog-detail p {
            color: #333;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="blog-detail">
        <img src="images/<?php echo $blog['image']; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
        <h2><?php echo htmlspecialchars($blog['title']); ?></h2>
        <p><?php echo nl2br(htmlspecialchars($blog['content'])); ?></p>
    </div>
</body>
</html>

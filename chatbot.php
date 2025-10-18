<?php 
session_start();
include 'config.php'; // Kết nối CSDL

header('Content-Type: text/plain; charset=utf-8');

$message = strtolower(trim($_POST['message'] ?? ''));

// Nếu user mở chat nhưng chưa nhắn gì → bot chào
if (empty($message)) {
    echo "Xin chào 👋, tôi có thể giúp gì cho bạn?\n👉 Ví dụ: 'Xem menu', 'Khuyến mãi hôm nay', 'Món ít béo', 'Đơn hàng gần nhất'.";
    exit;
}

// ===== Các kịch bản =====

// 1. Chào hỏi
if (in_array($message, ["xin chào", "chào", "hi", "hello"])) {
    echo "Chào bạn 👋! Bạn muốn xem *menu đồ ăn* hay *khuyến mãi hôm nay*?";
    exit;
}

// 2. Cảm ơn
if (strpos($message, "cảm ơn") !== false) {
    echo "Không có gì ạ 😊, chúc bạn ngon miệng!";
    exit;
}

// 3. Xem menu
if (strpos($message, "menu") !== false || strpos($message, "món") !== false) {
    $sql = "SELECT name, price FROM foods LIMIT 5"; 
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $reply = "📋 Đây là một số món trong menu:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            $reply .= "- {$row['name']} : " . number_format($row['price'], 0, ',', '.') . "₫\n";
        }
        $reply .= "\n👉 Bạn có muốn xem thêm món khác không?";
        echo nl2br($reply);
    } else {
        echo "Xin lỗi 😥, hiện tại chưa có món nào trong menu.";
    }
    exit;
}

// 4. Khuyến mãi
if (strpos($message, "khuyến mãi") !== false || strpos($message, "giảm giá") !== false) {
    $today = date("Y-m-d");

    $sql = "SELECT title, discount_percent, end_date 
            FROM promotions 
            WHERE status = 'active' 
              AND start_date <= '$today' 
              AND end_date >= '$today'
            ORDER BY end_date ASC 
            LIMIT 5";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $reply = "🔥 Khuyến mãi đang diễn ra:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            $reply .= "- {$row['title']} : Giảm {$row['discount_percent']}% (HSD đến {$row['end_date']})\n";
        }
        echo nl2br($reply);
    } else {
        echo "Hiện tại chưa có khuyến mãi nào còn hiệu lực.";
    }
    exit;
}

// 5. Thông tin calories chi tiết
if (strpos($message, "calo") !== false || strpos($message, "calories") !== false) {
    // Thử bắt tên món trong câu hỏi
    $sql_foods = "SELECT food_id, name, calories, protein, fat, carbs 
                  FROM foods";
    $result_foods = mysqli_query($conn, $sql_foods);

    $found = false;
    if ($result_foods && mysqli_num_rows($result_foods) > 0) {
        while ($row = mysqli_fetch_assoc($result_foods)) {
            // So khớp tên món với message (không phân biệt hoa thường)
            if (strpos($message, strtolower($row['name'])) !== false) {
                echo "🍗 {$row['name']} có khoảng {$row['calories']} calo.\n"
                   . "⚡ Dinh dưỡng: Protein {$row['protein']}g, Fat {$row['fat']}g, Carbs {$row['carbs']}g.";
                $found = true;
                break;
            }
        }
    }

    // Nếu không tìm thấy món cụ thể → liệt kê 5 món
    if (!$found) {
        $sql = "SELECT name, calories FROM foods ORDER BY calories ASC LIMIT 5";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $reply = "🥗 Một số món và lượng calo:\n";
            while ($row = mysqli_fetch_assoc($result)) {
                $reply .= "- {$row['name']}: {$row['calories']} calo\n";
            }
            echo nl2br($reply);
        } else {
            echo "Xin lỗi, chưa có dữ liệu calories.";
        }
    }
    exit;
}

// 6. Tư vấn món ít béo
if (strpos($message, "ít béo") !== false || strpos($message, "ít mỡ") !== false) {
    $sql = "SELECT name, fat, price FROM foods WHERE fat < 5 LIMIT 5";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $reply = "🍃 Gợi ý món ít béo:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            $reply .= "- {$row['name']} (Fat: {$row['fat']}g) - " . number_format($row['price'],0,',','.') . "₫\n";
        }
        echo nl2br($reply);
    } else {
        echo "Chưa có món nào được đánh dấu ít béo.";
    }
    exit;
}

// 7. Tư vấn món giàu protein
if (strpos($message, "nhiều protein") !== false || strpos($message, "giàu protein") !== false) {
    $sql = "SELECT name, protein, price FROM foods WHERE protein > 10 ORDER BY protein DESC LIMIT 5";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $reply = "💪 Các món giàu protein:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            $reply .= "- {$row['name']} (Protein: {$row['protein']}g) - " . number_format($row['price'],0,',','.') . "₫\n";
        }
        echo nl2br($reply);
    } else {
        echo "Không tìm thấy món giàu protein.";
    }
    exit;
}

// 8. Gợi ý món đã từng mua
if (strpos($message, "từng mua") !== false || strpos($message, "mua trước") !== false) {
    $user_id = $_SESSION['user_id'] ?? 0;
    if ($user_id) {
        $sql = "SELECT DISTINCT f.name, f.price 
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.order_id
                JOIN foods f ON oi.food_id = f.food_id
                WHERE o.user_id = $user_id
                ORDER BY o.created_at DESC LIMIT 5";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $reply = "🍔 Bạn đã từng mua:\n";
            while ($row = mysqli_fetch_assoc($result)) {
                $reply .= "- {$row['name']} - " . number_format($row['price'],0,',','.') . "₫\n";
            }
            echo nl2br($reply);
        } else {
            echo "Bạn chưa có đơn hàng nào trước đây.";
        }
    } else {
        echo "⚠ Vui lòng đăng nhập để xem lịch sử mua hàng.";
    }
    exit;
}

// 9. Tra cứu đơn hàng gần nhất
if (strpos($message, "đơn hàng") !== false || strpos($message, "order") !== false) {
    $user_id = $_SESSION['user_id'] ?? 0;
    if ($user_id) {
        $sql = "SELECT order_id, final_total, order_status, payment_method, created_at 
                FROM orders 
                WHERE user_id = $user_id 
                ORDER BY created_at DESC LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && $row = mysqli_fetch_assoc($result)) {
            echo "📦 Đơn hàng gần nhất của bạn (#{$row['order_id']}):\n"
               . "- Trạng thái: {$row['order_status']}\n"
               . "- Thanh toán: {$row['payment_method']}\n"
               . "- Tổng tiền: " . number_format($row['final_total'],0,',','.') . "₫\n"
               . "- Ngày đặt: {$row['created_at']}";
        } else {
            echo "Bạn chưa có đơn hàng nào.";
        }
    } else {
        echo "⚠ Vui lòng đăng nhập để xem đơn hàng.";
    }
    exit;
}

// 10. Thanh toán
if (strpos($message, "thanh toán") !== false || strpos($message, "payment") !== false) {
    echo "💳 Chúng tôi hỗ trợ thanh toán: COD, VNPAY, Zalopay.";
    exit;
}
// 11. Nguyên liệu món ăn
if (strpos($message, "nguyên liệu") !== false) {
    $sql = "SELECT name, nguyen_lieu FROM foods";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (strpos($message, strtolower($row['name'])) !== false) {
                echo "🥘 Nguyên liệu của {$row['name']}: {$row['nguyen_lieu']}";
                exit;
            }
        }
    }
    echo "Xin lỗi, tôi chưa tìm thấy món bạn hỏi nguyên liệu.";
    exit;
}

// 12. Thời gian giao hàng
if (strpos($message, "bao lâu") !== false || strpos($message, "giao hàng") !== false) {
    echo "🚚 Thời gian giao hàng trung bình: 30–45 phút tuỳ khu vực.";
    exit;
}

// 13. Giờ mở cửa
if (strpos($message, "mấy giờ") !== false || strpos($message, "giờ mở") !== false) {
    echo "🕒 Tiệm mở cửa từ 9:00 sáng đến 10:00 tối hàng ngày.";
    exit;
}

// 14. Hủy đơn hàng gần nhất
if (strpos($message, "hủy đơn") !== false) {
    $user_id = $_SESSION['user_id'] ?? 0;
    if ($user_id) {
        $sql = "SELECT order_id, order_status FROM orders 
                WHERE user_id = $user_id 
                ORDER BY created_at DESC LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && $row = mysqli_fetch_assoc($result)) {
            if ($row['order_status'] == 'waiting') {
                mysqli_query($conn, "UPDATE orders SET order_status='cancelled' WHERE order_id={$row['order_id']}");
                echo "❌ Đơn hàng #{$row['order_id']} đã được hủy thành công.";
            } else {
                echo "⚠ Đơn hàng #{$row['order_id']} không thể hủy vì đã ở trạng thái '{$row['order_status']}'.";
            }
        } else {
            echo "Bạn chưa có đơn hàng nào gần đây.";
        }
    } else {
        echo "⚠ Vui lòng đăng nhập để hủy đơn hàng.";
    }
    exit;
}

// 15. Xem món theo danh mục
if (strpos($message, "ăn vặt") !== false || strpos($message, "đồ uống") !== false) {
    $category = (strpos($message, "uống") !== false) ? 2 : 1; // ví dụ category_id=1: ăn vặt, 2: đồ uống
    $sql = "SELECT name, price FROM foods WHERE category_id=$category LIMIT 5";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $reply = "📂 Một số món trong danh mục:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            $reply .= "- {$row['name']} : " . number_format($row['price'],0,',','.') . "₫\n";
        }
        echo nl2br($reply);
    } else {
        echo "Không tìm thấy món trong danh mục này.";
    }
    exit;
}

// 16. Tư vấn món ít carb hoặc nhiều chất xơ
if (strpos($message, "ít carb") !== false) {
    $sql = "SELECT name, carbs, price FROM foods WHERE carbs < 10 LIMIT 5";
    $result = mysqli_query($conn, $sql);
    $reply = "🥦 Món ít carb:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        $reply .= "- {$row['name']} (Carbs: {$row['carbs']}g) - ".number_format($row['price'],0,',','.')."₫\n";
    }
    echo nl2br($reply);
    exit;
}

if (strpos($message, "chất xơ") !== false) {
    $sql = "SELECT name, fiber, price FROM foods WHERE fiber > 5 LIMIT 5";
    $result = mysqli_query($conn, $sql);
    $reply = "🌿 Món nhiều chất xơ:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        $reply .= "- {$row['name']} (Fiber: {$row['fiber']}g) - ".number_format($row['price'],0,',','.')."₫\n";
    }
    echo nl2br($reply);
    exit;
}


// ===== Mặc định =====
echo "Xin lỗi, mình chưa hiểu câu hỏi này 😅. Bạn có thể thử: 'Xem menu', 'Khuyến mãi hôm nay', 'Món ít béo', 'Đơn hàng gần nhất'.";
?>

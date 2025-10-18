<?php  
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lưu URL hiện tại để redirect sau khi login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    

    <title>Tiệm ăn vặt</title>
    <link rel="stylesheet" href="style.css">
   <style>
/* ===== HEADER ===== */
.header { background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 5px 20px; position: relative; top: 0; z-index: 9999; gap: 10px; /* khoảng cách giữa logo - search - user */ }

.header .logo {
     display: flex;
    align-items: center;
    justify-content: flex-start;   /* canh giữa theo chiều dọc */
}

.header .logo img {
    clip-path: circle(48% at 50% 50%); /* cắt thành hình tròn */  /* không cho bị cắt */
    transform: translateX(-25px);
    max-width: 100px; /* Giới hạn chiều rộng tối đa */
    height: auto;     /* Tự động co chiều cao theo tỉ lệ */
    object-fit: contain; 
}
/* SEARCH BAR */
.header .search-bar {
    flex: 2 1 auto;
    display: flex;
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 25px;
    background: #fff;
    height: 42px;
    min-width: 800px;
    max-width: 4000px;
    position: relative;
    overflow: hidden; /* ✅ giúp bo góc liền mạch, không bị lệch */
}

.header .search-bar input {
    flex: 1;
    padding: 0 18px; /* ✅ bỏ padding dọc để icon không bị lệch */
    border: none;
    outline: none;
    font-size: 15px;
    height: 100%; /* ✅ cao bằng button */
    border-radius: 0; /* ✅ tránh đè viền bo ngoài */
}

.header .search-bar button {
    background: #ff6f00;
    color: #fff;
    border: none;
    width: 50px;              /* ✅ cố định chiều rộng để icon luôn cân */
    height: 100%;             /* ✅ cao bằng input */
    display: flex;            /* ✅ căn icon giữa */
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.3s;
}

.header .search-bar button i {
    font-size: 18px;
    color: #fff;
}

.header .search-bar button:hover {
    background: #e65c00;
}

/* KẾT QUẢ TÌM KIẾM */
.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    max-height: 300px;
    overflow-y: auto;
    display: none;
    z-index: 10000;
    list-style: none;
    margin: 0;
    padding: 0;
}

.search-results li {
    padding: 10px 15px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    color: #333;
    font-size: 15px;
    background: #fff;
}

.search-results li:hover {
    background: #f9f9f9;
    color: #d32f2f;
}

.search-results img {
    width: 40px;
    height: 40px;
    border-radius: 6px;
    object-fit: cover;
    flex-shrink: 0;
}



/* USER + CART */
.header .user-cart {
    flex: 0 0 auto;         /* chỉ chiếm đúng nội dung */
    display: flex;
    align-items: center;
    gap: 15px;
    white-space: nowrap;
    margin-left: auto;      /* 🔑 ép sang phải */
}
.header .user-cart a {
    text-decoration: none;
    color: #333;
    font-size: 14px;
}
.header .user-cart a:hover {
    color: #d32f2f;
}

/* ====== USER INFO ====== */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: 'Roboto', Arial, sans-serif;
}

/* Chi tiết user */
.user-details {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}

.user-name {
    font-size: 15px;
    font-weight: bold;
    color: #333;
}

/* ====== Membership Badge ====== */
.membership-info {
    font-size: 13px;
    font-weight: bold;
    padding: 3px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    line-height: 1.4;
}

/* Bronze (Thường) */
.membership-info.bronze {
    background: #efebe9;
    color: #5d4037;
    border: 1px solid #d7ccc8;
}
.membership-info.bronze::before {
    content: "🥉";
}

/* Silver (Bạc) */
.membership-info.silver {
    background: #eceff1;
    color: #37474f;
    border: 1px solid #cfd8dc;
}
.membership-info.silver::before {
    content: "🥈";
}

/* Gold (Vàng) */
.membership-info.gold {
    background: #fff8e1;
    color: #b8860b;
    border: 1px solid #ffe082;
}
.membership-info.gold::before {
    content: "🥇";
}

/* Diamond (Kim cương) */
.membership-info.diamond {
    background: #e0f7fa;
    color: #00695c;
    border: 1px solid #4dd0e1;
}
.membership-info.diamond::before {
    content: "💎";
}

/* Menu icon */
.menu-icon {
    cursor: pointer;
    font-size: 18px;
    color: #444;
    transition: color 0.2s;
}
.menu-icon:hover {
    color: #d32f2f;
}


/* DROPDOWN USER */
.dropdown-menu {
    display: none;
    position: absolute;
    right: 30px;
    top: 60px;
    background: #000;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    border-radius: 6px;
    padding: 8px 0;
    z-index: 10000;
}
.dropdown-menu a {
    display: block;
    padding: 10px 15px;
    text-decoration: none;
    color: #333;
}
.dropdown-menu a:hover {
    background: #f5f5f5;
    color: #d9534f;
}


/* ====== CART POPUP (Shopee Style) ====== */
.cart-container {
  position: relative;
  display: inline-block;
  cursor: pointer;
}

/* ===== POPUP ===== */
.cart-popup {
  position: absolute;
  top: 120%;
  margin-top: 25px;
  right: 0;
  width: 360px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
  padding: 10px 0;
  display: none;
  z-index: 9999;
  font-family: "Inter", "Segoe UI", Arial, sans-serif;
  overflow: hidden;
  animation: fadeInUp 0.25s ease forwards;
}

/* hiệu ứng xuất hiện */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.cart-container:hover .cart-popup {
  display: block;
}

/* ===== HEADER ===== */
.cart-popup::before {
  content: "";
  position: absolute;
  top: -8px;
  right: 20px;
  border-width: 8px;
  border-style: solid;
  border-color: transparent transparent #fff transparent;
}

/* ===== CART LIST ===== */
#cart-list {
  max-height: 260px;
  overflow-y: auto;
  list-style: none;
  margin: 0;
  padding: 0 15px;
}

#cart-list::-webkit-scrollbar {
  width: 6px;
}
#cart-list::-webkit-scrollbar-thumb {
  background: #e5e7eb;
  border-radius: 4px;
}
#cart-list::-webkit-scrollbar-thumb:hover {
  background: #d1d5db;
}

/* ===== CART ITEM ===== */
.cart-item {
  display: flex;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid #f1f1f1;
  transition: background 0.2s ease;
}
.cart-item:hover {
  background: #f9fafb;
}

.cart-item-image {
  width: 55px;
  height: 55px;
  border-radius: 6px;
  object-fit: cover;
  margin-right: 12px;
  flex-shrink: 0;
}

.cart-item-name {
  flex: 1;
  font-size: 14px;
  color: #333;
  font-weight: 500;
  line-height: 1.3em;
}

.cart-item-price {
  font-weight: 600;
  color: #ee4d2d;
  margin-left: 8px;
  font-size: 14px;
}

.cart-item-quantity {
  font-size: 13px;
  color: #666;
  margin-left: 4px;
}

/* ===== EMPTY STATE ===== */
.cart-popup.empty {
  text-align: center;
  padding: 40px 0;
  color: #999;
  font-size: 15px;
}

/* ===== TOTAL ===== */
#cart-total {
  font-size: 15px;
  font-weight: 600;
  text-align: right;
  color: #111;
  padding: 10px 16px;
  border-top: 1px solid #eee;
  background: #fafafa;
}

.cart-total-price {
  color: #ee4d2d;
  margin-left: 6px;
}

.cart-popup a {
  display: block;
  background: linear-gradient(90deg, #ee4d2d, #ff7337);
  color: #fff;
  text-align: center;
  font-weight: 600;
  padding: 12px 0;
  margin: 10px 15px 5px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 15px;
  transition: all 0.25s ease;
}

.cart-popup a:hover {
  background: linear-gradient(90deg, #ff6b45, #ff9159);
  box-shadow: 0 3px 8px rgba(238,77,45,0.3);
}

/* ===== NAV MENU (Modern Style) ===== */
.nav-menu {
  position: relative;
  z-index: 1000;
  background: linear-gradient(90deg, #ffffff, #f9fafb);
  border-bottom: 1px solid #e5e7eb;
  padding: 10px 0;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  font-family: "Inter", "Segoe UI", Arial, sans-serif;
}

/* === UL & LI === */
.nav-menu ul {
  list-style: none;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin: 0;
  padding: 0;
}

.nav-menu ul li {
  position: relative;
  border-radius: 8px;
  background: #fff;
  transition: all 0.25s ease;
}

.nav-menu ul li:hover {
  background: linear-gradient(90deg, #f0f4ff, #f8faff);
  transform: translateY(-1px);
}

.nav-menu ul li a {
  text-decoration: none;
  display: inline-block;
  padding: 10px 20px;
  font-weight: 600;
  color: #222;
  letter-spacing: 0.2px;
  transition: color 0.25s ease;
}

.nav-menu ul li a:hover {
  color: #2563eb; /* xanh lam nhẹ */
}

/* === DROPDOWN === */
.nav-menu li.dropdown { position: relative; }
.nav-menu .dropbtn { cursor: pointer; }

/* ===== DROPDOWN CONTENT ===== */
.nav-menu .dropdown-content {
  display: none;
  position: absolute;
  top: 110%;
  left: 0;
  min-width: 340px;
  max-width: 560px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  padding: 12px 10px;
  z-index: 9999;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px 12px;
  opacity: 0;
  transform: translateY(10px);
  transition: all 0.3s ease;
}

.nav-menu li.dropdown:hover > .dropdown-content,
.nav-menu li.dropdown.show > .dropdown-content {
  display: grid !important;
  opacity: 1;
  transform: translateY(0);
}

/* === ITEM TRONG DROPDOWN === */
.nav-menu .dropdown-content li {
  list-style: none;
}

.nav-menu .dropdown-content li > a {
  display: block;
  padding: 10px 12px;
  text-align: center;
  color: #374151;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 500;
  background: #fff;
  transition: all 0.2s ease-in-out;
}

.nav-menu .dropdown-content li > a:hover {
  background: linear-gradient(90deg, #eff6ff, #e0f2fe);
  color: #1d4ed8;
  transform: scale(1.03);
}

/* Scroll nếu nhiều danh mục */
.nav-menu .dropdown-content {
  max-height: 380px;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f8fafc;
}

.nav-menu .dropdown-content::-webkit-scrollbar {
  width: 6px;
}
.nav-menu .dropdown-content::-webkit-scrollbar-thumb {
  background-color: #cbd5e1;
  border-radius: 4px;
}

/* === USER DROPDOWN (nếu có) === */
#userDropdown {
  position: absolute;
  top: 100%;
  right: 0;
  background: #fff;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  border-radius: 10px;
  z-index: 9999;
  padding: 8px 0;
}

/* === Responsive === */
@media (max-width: 768px) {
  .nav-menu ul {
    flex-direction: column;
    align-items: stretch;
  }
  .nav-menu ul li {
    width: 100%;
    background: #fff;
  }
  .nav-menu .dropdown-content {
    position: static;
    box-shadow: none;
    border-radius: 0;
    grid-template-columns: 1fr;
    padding: 8px 0;
    opacity: 1 !important;
    transform: none !important;
  }
}

/* ===== NOTIFICATIONS ===== */
.notifications { position: relative; display: inline-block; margin-left: 15px; }
.bell { cursor: pointer; font-size: 20px; position: relative; }
.badge {
    position: absolute;
    top: -5px; right: -10px;
    background: red; color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
}
.notif-dropdown.show { display: block !important; }
.notif-dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    width: 280px;
    max-height: 300px;
    overflow-y: auto;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    z-index: 9999;
}
.notif-dropdown ul { list-style: none; margin: 0; padding: 0; }
.notif-dropdown ul li {
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}
.notif-dropdown ul li:hover { background: #f9f9f9; }
</style>

</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.webp" alt="Flavor Town">
        </a>
    </div>

    <!-- Thanh tìm kiếm -->
    <div class="search-bar">
        <input type="text" id="search" placeholder="Tìm kiếm món ăn...">
        <button>🔍</button>
        <ul id="searchResults" class="search-results"></ul>
    </div>

    <div class="user-cart">
        <?php if (isset($_SESSION['user_id'])): ?>
           <!-- Nếu đã đăng nhập -->
<a href="view_cart.php" class="cart-link">🛒 Giỏ hàng (<span id="cart-count">
            <?= array_sum($_SESSION['cart'] ?? []) ?>
        </span>)</a>
        <div class="cart-container">  
                <div id="cartPopup" class="cart-popup">  
                    <div id="cartItems">  
                        <!-- Nội dung giỏ hàng sẽ được hiển thị ở đây -->  
                    </div>  
                    <a href="view_cart.php">Xem giỏ hàng</a>  
                </div>  
            </div>  

            <!-- Chuông thông báo -->
            <div class="notifications">
                <div class="bell" onclick="toggleNotifications()">
                    🔔 <span id="notif-count" class="badge">0</span>
                </div>
                <div id="notifDropdown" class="notif-dropdown">
                    <ul id="notif-list"></ul>
                </div>
            </div>

           <!-- Thông tin user -->
<!-- Thông tin user -->
<div class="user-info">
    <div class="user-details">  
        <span class="user-name">
            <?php echo htmlspecialchars($_SESSION['name']); ?>
        </span>  

        <?php if (isset($_SESSION['membership'])): ?>  
            <?php 
                $membership = $_SESSION['membership'];
                $class = '';
                switch ($membership) {
                    case 'Bạc':       $class = 'silver'; break;
                    case 'Vàng':      $class = 'gold'; break;
                    case 'Kim cương': $class = 'diamond'; break;
                    default:          $class = 'bronze'; // Thường
                }
            ?>
            <div class="membership-info <?php echo $class; ?>">  
                Hạng thành viên: <?php echo htmlspecialchars($membership); ?>  
            </div>  
        <?php endif; ?>  
    </div>

    <div class="menu-icon" onclick="toggleUserMenu()">☰</div>
</div>


            <!-- Dropdown menu user -->
            <div class="dropdown-menu" id="userDropdown">
                <a href="my_orders.php">📦 Đơn hàng của tôi</a>
                <a href="edit_profile.php">✏️ Thông tin cá nhân</a>
                <a href="logout.php">🚪 Đăng xuất</a>
            </div>

        <?php else: ?>
            <!-- Nếu chưa đăng nhập -->
            <a href="#" onclick="openPopup('loginPopup')">Đăng nhập</a>
            <a href="#" onclick="openPopup('registerPopup')">Đăng ký</a>
            <a href="#" onclick="requireLogin()">🛒 Giỏ hàng</a>
        <?php endif; ?>
    </div>
</header>

<div id="loginPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('loginPopup')">&times;</span>
        <h2>Đăng Nhập</h2>
        <?php if (isset($_SESSION['login_error'])): ?>
    <p style="color: red; text-align:center; font-weight:bold;">
        <?php echo $_SESSION['login_error']; ?>
    </p>
    <?php unset($_SESSION['login_error']); ?>
<?php endif; ?>

        <form id="login-form" action="login.php" method="POST">
            <label for="login-email">Email</label>
            <input type="email" id="login-email" name="email" placeholder="Nhập email của bạn" required>

            <label for="login-password">Mật khẩu</label>
            <input type="password" id="login-password" name="password" placeholder="Nhập mật khẩu" required>

            <button type="submit">Đăng nhập</button>
        </form>
        <p>Chưa có tài khoản? <a href="#" onclick="switchPopup('registerPopup')">Đăng ký ngay</a></p>
    </div>
</div>

<!-- Popup Đăng Ký -->
<div id="registerPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup('registerPopup')">&times;</span>
        <h2>Đăng Ký</h2>
        <form action="register.php" method="POST" class="register-form">
            <div class="form-column">
                <label>Họ và tên:</label>
                <input type="text" name="name" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Mật khẩu:</label>
                <input type="password" name="password" required>

                <label>Số điện thoại:</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-column">
                <label>Địa chỉ:</label>
                <input type="text" name="address" required>

                <label>Ngày sinh:</label>
                <input type="date" name="dob" required>

                <label>Giới tính:</label>
                <select name="gender">
                    <option value="male">Nam</option>
                    <option value="female">Nữ</option>
                    <option value="other">Khác</option>
                </select>
            </div>
            <button type="submit">Đăng ký</button>
        </form>
        <p>Đã có tài khoản? <a href="#" onclick="switchPopup('loginPopup')">Đăng nhập ngay</a></p>
    </div>
</div>
<?php
// cố gắng include config nếu chưa có $conn
if (!isset($conn)) {
    if (file_exists(__DIR__ . '/config.php')) include __DIR__ . '/config.php';
    else if (file_exists(__DIR__ . '/../config.php')) include __DIR__ . '/../config.php';
}
?>
<nav class="nav-menu" aria-label="Main navigation">
  <ul>
    <li><a href="index.php">Trang Chủ</a></li>

    <!-- Danh mục -->
    <li class="dropdown" id="site-dropdown">
      <!-- Khi click vào chữ "Danh Mục" sẽ chuyển hẳn sang menu.php -->
      <a href="menu.php" class="dropbtn" aria-haspopup="true" aria-expanded="false">
        Danh Mục ▾
      </a>

      <!-- Dropdown hiển thị các danh mục con -->
      <ul class="dropdown-content" role="menu" aria-hidden="true">
        <?php
        if (isset($conn)) {
            $sql = "SELECT category_id, category_name FROM categories ORDER BY category_name ASC";
            $res = $conn->query($sql);
            if ($res) {
                if ($res->num_rows > 0) {
                    while ($cat = $res->fetch_assoc()) {
                        echo '<li role="none">
                                <a role="menuitem" href="menu.php?category_id='
                                . $cat['category_id'] . '">' 
                                . htmlspecialchars($cat['category_name']) . 
                                '</a>
                              </li>';
                    }
                } else {
                    echo '<li><span class="no-category">Chưa có danh mục</span></li>';
                }
            } else {
                echo '<li><span class="no-category">SQL lỗi: ' . htmlspecialchars($conn->error) . '</span></li>';
            }
        } else {
            echo '<li><span class="no-category">Chưa kết nối DB</span></li>';
        }
        ?>
      </ul>
    </li>

    <li><a href="blogs.php">Tin tức</a></li>
    <li><a href="promotions.php">Khuyến mãi</a></li>
  </ul>
</nav>



<script>
  function requireLogin() {
    alert("Bạn cần đăng nhập để sử dụng tính năng này!");
    document.getElementById('loginPopup').style.display = 'block'; // Mở popup login
}
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search");
    const searchResults = document.getElementById("searchResults");

    function performSearch() {
        const query = searchInput.value.trim();
        if (query === "") {
            searchResults.innerHTML = "";
            searchResults.style.display = "none";
            return;
        }

        fetch(`search.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                searchResults.innerHTML = "";
                searchResults.style.display = "block";

                if (data.length === 0) {
                    searchResults.innerHTML = "<li>Không tìm thấy món ăn</li>";
                    return;
                }

               data.forEach(item => {
    const li = document.createElement("li");

    // Nếu có ảnh thì thêm thẻ img, không thì bỏ qua
    const imgTag = item.image 
        ? `<img src="images/${item.image}" width="50" height="50" alt="${item.name}">`
        : "";

    li.innerHTML = `
        <a href="menu.php?food_id=${item.food_id}" style="display:flex; align-items:center; gap:10px; text-decoration:none; color:#333;">
            ${imgTag}
            <span style="flex:1;">${item.name}</span>
            <strong style="color:red;">${new Intl.NumberFormat('vi-VN').format(item.price)} VNĐ</strong>
        </a>
    `;
    searchResults.appendChild(li);
});

            })
            .catch(error => console.error("Lỗi khi tìm kiếm:", error));
    }

    // Gọi API khi nhập dữ liệu vào ô tìm kiếm
    searchInput.addEventListener("input", performSearch);

    // Ẩn danh sách khi nhấp ra ngoài
    document.addEventListener("click", function (event) {
        if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
            searchResults.style.display = "none";
        }
    });
});
function updateCartCount() {
    fetch('cart_count.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById("cart-count").innerText = data.cart_count;
        })
        .catch(error => console.error("Lỗi cập nhật giỏ hàng:", error));
}
function toggleUserMenu() {
    var menu = document.getElementById("userDropdown");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
function checkCart() {
        let cartCount = parseInt(document.getElementById("cart-count").innerText);
        if (cartCount === 0) {
            document.getElementById("emptyCartModal").style.display = "block";
            return false; // Ngăn chuyển trang
        }
        return true; // Chuyển trang bình thường nếu có sản phẩm
    }

    function closePopup() {
        document.getElementById("emptyCartModal").style.display = "none";
    }
// Ẩn menu khi click ra ngoài
document.addEventListener("click", function (event) {
    var userMenu = document.querySelector(".user-info");
    var dropdown = document.getElementById("userDropdown");

    if (!userMenu.contains(event.target)) {
        dropdown.style.display = "none";
    }
});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {  
    const cartLink = document.querySelector(".cart-link");  
    const cartPopup = document.getElementById("cartPopup");  
    const cartItemsDiv = document.getElementById("cartItems");  

    cartLink.addEventListener("mouseover", function() {  
        // Tải nội dung giỏ hàng từ server  
        fetch('get_cart_items.php')  
            .then(response => response.text())  
            .then(data => {  
                cartItemsDiv.innerHTML = data;  
                cartPopup.style.display = "block"; // Hiển thị popup  
            })  
            .catch(error => console.error("Lỗi khi tải giỏ hàng:", error));  
    });  

    cartLink.addEventListener("mouseout", function() {  
        cartPopup.style.display = "none"; // Ẩn popup  
    });  

    // Giữ popup hiển thị khi di chuột vào bên trong popup  
    cartPopup.addEventListener("mouseover", function() {  
        cartPopup.style.display = "block";  
    });  

    cartPopup.addEventListener("mouseout", function() {  
        cartPopup.style.display = "none";  
    });  
});  
// Gọi cập nhật khi trang load
document.addEventListener("DOMContentLoaded", updateCartCount);
</script>
 

<script>
// xử lý dropdown: nếu link có href thực sự (không phải '#' hoặc javascript:void(0))
// thì KHÔNG preventDefault (cho phép chuyển trang). Chỉ preventDefault khi muốn toggle dropdown.
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.dropbtn').forEach(function(btn){
    btn.addEventListener('click', function(e){
      const href = btn.getAttribute('href') || '';
      // nếu href rỗng hoặc '#', hoặc 'javascript:void(0)' => ta mở dropdown (prevent)
      const isToggleHref = (href === '' || href === '#' || href.toLowerCase().startsWith('javascript'));
      if (!isToggleHref) {
        // đây là link thực sự (ví dụ menu.php) -> cho phép trình duyệt chuyển trang
        // nhưng trên mobile bạn có thể muốn mở dropdown thay vì điều hướng.
        // Nếu muốn ưu tiên dropdown trên mobile, xem phần "tùy chọn" bên dưới.
        return; // không preventDefault, không toggle
      }

      // nếu là "toggle" (href '#' hoặc javascript), ngăn reload và toggle dropdown
      e.preventDefault();
      const li = btn.closest('.dropdown');
      if (!li) return;
      li.classList.toggle('show');
      const expanded = li.classList.contains('show');
      btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      const content = li.querySelector('.dropdown-content');
      if (content) content.setAttribute('aria-hidden', expanded ? 'false' : 'true');
    });
  });

  // click ngoài để đóng tất cả dropdown
  document.addEventListener('click', function(e){
    if (!e.target.closest('.nav-menu .dropdown')) {
      document.querySelectorAll('.nav-menu .dropdown.show').forEach(function(el){
        el.classList.remove('show');
        const b = el.querySelector('.dropbtn');
        if (b) b.setAttribute('aria-expanded', 'false');
        const content = el.querySelector('.dropdown-content');
        if (content) content.setAttribute('aria-hidden', 'true');
      });
    }
  });
});
</script>
<script>
let lastNotiIds = []; // Lưu ID thông báo đã đọc rồi

// Toggle dropdown
function toggleNotifications() {
    document.getElementById("notifDropdown").classList.toggle("show");
}

// Hàm đọc giọng nói
function speakMessage(message) {
    if ('speechSynthesis' in window) {
        let utter = new SpeechSynthesisUtterance(message);
        utter.lang = "vi-VN"; // Giọng tiếng Việt
        utter.rate = 1;       // Tốc độ (0.5 - 2)
        utter.pitch = 1;      // Cao độ
        speechSynthesis.speak(utter);
    }
}

// Load thông báo qua AJAX
function loadNotifications() {
    fetch("fetch_notifications.php")
        .then(res => res.json())
        .then(data => {
            let list = document.getElementById("notif-list");
            let count = document.getElementById("notif-count");

            list.innerHTML = "";
            if (data.length > 0) {
                count.innerText = data.length;

                let newIds = [];
                data.forEach(n => {
                    let li = document.createElement("li");
                    li.textContent = "📢 " + n.message + " (" + n.created_at + ")";
                    list.appendChild(li);

                    // Đọc giọng nói
                    speakMessage(n.message);

                    // Thu thập ID để mark as read
                    newIds.push(n.id);
                });

                // Gọi API mark_as_read để update DB
                if (newIds.length > 0) {
                    fetch("mark_as_read.php", {
                        method: "POST",
                        headers: {"Content-Type": "application/x-www-form-urlencoded"},
                        body: newIds.map(id => "ids[]=" + id).join("&")
                    });
                }

            } else {
                count.innerText = 0;
                list.innerHTML = "<li>Không có thông báo nào</li>";
            }
        })
        .catch(err => console.error(err));
}


// Gọi ngay khi load trang
loadNotifications();

// Gọi lại mỗi 10 giây
setInterval(loadNotifications, 10000);
</script>


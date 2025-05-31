<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // Khởi tạo giỏ hàng nếu chưa có
}

     
?>
<?php 

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; // Lưu trang hiện tại để chuyển hướng sau khi đăng nhập
} ?>
<header class="header">
    <div class="logo">
        <img src="images/logo.webp" alt="Flavor Town">
    </div>
    <div class="search-bar">
    <input type="text" id="search" placeholder="Tìm kiếm món ăn...">
    <button>🔍</button>
    <ul id="searchResults" class="search-results"></ul>
</div>
<div class="user-cart">
    <?php if (isset($_SESSION['user_id'])): ?>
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
            <div class="user-info">  
    <?php if (isset($_SESSION['name'])): ?>  
        <div class="user-details">  
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>  
            <?php if (isset($_SESSION['membership'])): ?>  
                <div class="membership-info">  
                    Hạng thành viên: <?php echo htmlspecialchars($_SESSION['membership']); ?>  
                </div>  
            <?php endif; ?>  
        </div>  
    <?php endif; ?>  
    <div class="menu-icon" onclick="toggleUserMenu()">☰</div>  
</div>  
<div class="dropdown-menu" id="userDropdown">  
    <a href="my_orders.php">📦 Đơn hàng của tôi</a>  
    <a href="edit_profile.php">✏️ Thông tin cá nhân</a>  
    <a href="logout.php">🚪 Đăng xuất</a>  
</div>  
<?php else: ?>  
<a href="#" onclick="openPopup('loginPopup')">Đăng nhập</a>  
<a href="#" onclick="openPopup('registerPopup')">Đăng ký</a>  
<a href="#" onclick="requireLogin()">🛒 Giỏ hàng</a>  
<?php endif; ?>  
</div>

</header>

<!-- Navigation Menu -->
<nav class="nav-menu">
    <ul>
        <li><a href="index.php">Trang Chủ</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="blogs.php">Tin tức</a></li>
        <li><a href="promotions.php">Khuyến mãi</a></li>
    </ul>
</nav>

<script>
    function requireLogin() {
    alert("Bạn cần đăng nhập để sử dụng tính năng này!");
    window.location.href = "login.php";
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
                    li.innerHTML = `
                        <a href="menu.php?food_id=${item.food_id}">
        <img src="images/${item.image}" width="50" height="50">
        ${item.name} - <strong>${new Intl.NumberFormat('vi-VN').format(item.price)} VNĐ</strong>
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

<style> 

.cart-container {  
    position: relative;  
    display: inline-block;  
}  

.cart-popup {  
    position: absolute;  
    margin-top: 15px;
    top: 100%;  
    right: 0;  
    width: 320px;  
    background-color: #fff;  
    border: 1px solid #ddd;  
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);  
    padding: 15px;  
    display: none;  
    z-index: 1000;  
    border-radius: 8px;  
    font-size: 14px;  
}  

/* Hiển thị popup khi hover */  
.cart-container:hover .cart-popup {  
    display: block;  
}  

/* Danh sách món ăn trong giỏ hàng */  
#cart-list {  
    max-height: 250px;  
    overflow-y: auto;  
    padding-right: 5px;  
    list-style: none;  
    padding: 0;  
    margin: 0;  
}  

/* Item trong giỏ hàng */  
.cart-item {  
    display: flex;  
    align-items: center;  
    padding: 8px 0; /* Thay đổi từ 10px */  
    border-bottom: 1px solid #eee;  
}  

.cart-item:last-child {  
    border-bottom: none;  
}  

/* Ảnh sản phẩm */  
.cart-item-image {  
    width: 50px;  
    height: 50px;  
    border-radius: 5px;  
    margin-right: 10px;  
}  

/* Tên sản phẩm */  
.cart-item-name {  
    font-weight: bold;  
    flex: 1;  
    font-size: 14px; /* Thêm để đồng nhất với .cart-popup */  
    color: #333; /* Thêm để đồng nhất với .cart-popup */  
}  

/* Số lượng sản phẩm */  
.cart-item-quantity {  
    font-weight: bold;  
    margin: 0 5px;  
}  

/* Giá sản phẩm */  
.cart-item-price {  
    color: red;  
    font-weight: bold;  
}  

/* Tổng giá */  
#cart-total {  
    font-size: 16px;  
    font-weight: bold;  
    text-align: right;  
    margin-top: 10px;  
}  

.cart-total-price {  
    color: red;  
}  

/* Link "Xem giỏ hàng" */  
.cart-popup a {  
    display: block;  
    text-align: center;  
    color: rgb(210, 59, 39);  
    text-decoration: none;  
    font-weight: bold;  
    margin-top: 10px;  
}  

.cart-popup a:hover {  
    text-decoration: underline;  
}  
</style>  


  </style> 







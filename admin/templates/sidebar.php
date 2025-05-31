<div class="sidebar" id="sidebar">
    <a href="#" class="logo-wrapper">
        <img src="images/logo.webp" alt="Logo" height="50">
    </a>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('products')">
                <i class="fas fa-utensils"></i> Quản lý sản phẩm
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('orders')">
                <i class="fas fa-shopping-cart"></i> Quản lý đơn hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('customers')">
                <i class="fas fa-users"></i> Quản lý khách hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('cart')">
                <i class="fas fa-shopping-basket"></i> Quản lý giỏ hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('promotions')">
                <i class="fas fa-gift"></i> Quản lý khuyến mãi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('revenue')">
                <i class="fas fa-chart-line"></i> Quản lý doanh thu
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('reviews')">
                <i class="fas fa-comments"></i> Quản lý đánh giá
            </a>
        </li>
        <!-- Quản lý giao hàng có dropdown -->
        <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="deliveryDropdown">
        <i class="fas fa-truck"></i> Quản lý giao hàng
    </a>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item" href="#" onclick="loadModule('delivery_order')">
                <i class="fas fa-box"></i> Quản lý giao hàng
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="#" onclick="loadModule('shipper')">
                <i class="fas fa-motorcycle"></i> Quản lý Shipper
            </a>
        </li>
    </ul>
</li>

        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('blogs')">
                <i class="fas fa-newspaper"></i> Quản lý bài viết
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Đăng xuất
            </a>
        </li>
    </ul>
</div>
<script> document.addEventListener("DOMContentLoaded", function() {
    let dropdownLinks = document.querySelectorAll(".dropdown-toggle");

    dropdownLinks.forEach(link => {
        link.addEventListener("click", function(event) {
            event.preventDefault();
            
            // Đóng tất cả các dropdown khác
            document.querySelectorAll(".nav-item.dropdown").forEach(item => {
                if (item !== this.parentElement) {
                    item.classList.remove("active");
                }
            });

            // Toggle dropdown được click
            let parentItem = this.parentElement;
            parentItem.classList.toggle("active");
        });
    });
});
</script>
<div class="sidebar" id="sidebar"> 
    <a href="#" class="logo-wrapper">
        <img src="images/logo.webp" alt="Logo" height="50">
    </a>
    <ul class="nav flex-column">
        <?php if (hasPermission('manage_products')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('products')">
                <i class="fas fa-utensils"></i> Quản lý sản phẩm
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_orders')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('orders')">
                <i class="fas fa-shopping-cart"></i> Quản lý đơn hàng
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_customers')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('customers')">
                <i class="fas fa-users"></i> Quản lý khách hàng
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_cart')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('cart')">
                <i class="fas fa-shopping-basket"></i> Quản lý giỏ hàng
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_promotions')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('promotions')">
                <i class="fas fa-gift"></i> Quản lý khuyến mãi
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_revenue')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('revenue')">
                <i class="fas fa-chart-line"></i> Quản lý doanh thu
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_reviews')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('reviews')">
                <i class="fas fa-comments"></i> Quản lý đánh giá
            </a>
        </li>
        <?php endif; ?>

        <!-- Dropdown Quản lý giao hàng -->
        <?php if (hasPermission('manage_delivery') || hasPermission('manage_shipper')): ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="deliveryDropdown">
                <i class="fas fa-truck"></i> Quản lý giao hàng
            </a>
            <ul class="dropdown-menu">
                <?php if (hasPermission('manage_delivery')): ?>
                <li>
                    <a class="dropdown-item" href="#" onclick="loadModule('delivery_order')">
                        <i class="fas fa-box"></i> Quản lý giao hàng
                    </a>
                </li>
                <?php endif; ?>

                <?php if (hasPermission('manage_shipper')): ?>
                <li>
                    <a class="dropdown-item" href="#" onclick="loadModule('shipper')">
                        <i class="fas fa-motorcycle"></i> Quản lý Shipper
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_posts')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('blogs')">
                <i class="fas fa-newspaper"></i> Quản lý bài viết
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_staff')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('staff')">
                <i class="fas fa-user-tie"></i> Quản lý nhân viên
            </a>
        </li>
        <?php endif; ?>

        <?php if (hasPermission('manage_permissions')): ?>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadModule('permissions')">
                <i class="fas fa-user-shield"></i> Phân quyền nhân viên
            </a>
        </li>
        <?php endif; ?>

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
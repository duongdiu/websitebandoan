<?php  
session_start();  

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] != 'admin') {  
    header("Location: login.php");  
    exit();  
}  

?>  

<!DOCTYPE html>  
<html lang="vi">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Admin</title>  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">  
    <link rel="stylesheet" href="style.css">  
</head>  

<body>
      <!-- Header -->
      <header class="header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-md-4">
                <h2 class="logo">🍔 FLAVOR TOWN</h2>
            </div>

            <!-- Lời chào -->
            <div class="col-md-4 text-center">
                <div class="greeting-message">
                    <i class="fas fa-smile"></i> <span id="greeting"></span>
                </div>
            </div>

            <!-- Thông tin Admin -->
            <div class="col-md-4 text-end">
                <div class="admin-info">
                    <img src="images/admin.jpg" alt="Admin" class="admin-avatar">
                    <span>Xin chào, Admin!</span>
                </div>
            </div>
        </div>
    </div>
</header>

    <div class="menu-toggle" onclick="toggleSidebar()">  
        <i class="fas fa-bars"></i>  
    </div>  

    <?php include 'templates/sidebar.php'; ?>  

    <div class="main-content" id="main-content">  
        
       <!-- Nội dung động -->
    <div id="content">
    <div id="order-content">  
        <!-- Danh sách đơn hàng sẽ được tải vào đây -->  
    </div>  
    </div>

    <script>
    function loadModule(module) {
    $.ajax({
        url: "modules/" + module + ".php",
        method: "GET",
        success: function(response) {
            $("#content").html(response);
            $("#content").attr("data-module", module); // Lưu module hiện tại
        },
        error: function() {
            alert("Lỗi khi tải module " + module);
        }
    });
}

$(document).ready(function() {  
    // Tải danh sách đơn hàng mặc định ở trang 1 khi tải trang  
    loadOrders(1);  

    $(document).on('click', '.pagination a', function(e) {  
        e.preventDefault(); // Ngăn load lại trang  
        var page = $(this).attr('href').split('=')[1]; // Lấy số trang  
        loadOrders(page); // Gọi hàm để tải danh sách đơn hàng cho trang đó  
    });  

    function loadOrders(page) {  
        $.ajax({  
            url: "modules/orders.php?page=" + page,  
            type: "GET",  
            success: function(data) {  
                $("#order-content").html(data); // Load nội dung vào div  
            },  
            error: function() {  
                alert("Lỗi khi tải đơn hàng!");  
            }  
        });  
    }  
});  

    
</script>

    <script>
    function toggleSidebar() {  
    document.getElementById("sidebar").classList.toggle("active"); 
    document.querySelector(".header").classList.toggle("active");   
    document.getElementById("main-content").classList.toggle("active");  
}  
function reloadCurrentModule() {
    let currentModule = $("#content").attr("data-module"); // Lấy module hiện tại
    if (currentModule) {
        loadModule(currentModule); // Load lại module đó
    }
}
</script>  
<script>
function updateGreeting() {
    let hours = new Date().getHours();
    let greetingText = "Chào mừng bạn!";
    if (hours >= 5 && hours < 12) {
        greetingText = "Chào buổi sáng ☀️!";
    } else if (hours >= 12 && hours < 18) {
        greetingText = "Chào buổi chiều 🌤️!";
    } else {
        greetingText = "Chào buổi tối 🌙!";
    }
    document.getElementById("greeting").innerText = greetingText;
}
updateGreeting();
</script>

</body>  
</html>  
<?php
include 'check_admin.php';
?>



<!DOCTYPE html>  
<html lang="vi">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Tiệm ăn vặt</title>  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">  
    <link rel="stylesheet" href="style.css">  
    <style>
       .header {
    background: #d87723;
    color: white;
    padding: 10px 20px;
    position: fixed;
    width: calc(100% - 250px); /* Trừ đúng chiều rộng sidebar */
    left: 250px;              /* Đẩy sang phải đúng bằng sidebar */
    top: 0;
    z-index: 1000;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
}


.logo {
    color: white;
    font-size: 24px;
    font-weight: bold;
    margin: 0;
}

/* Lời chào */
.greeting-message {
    font-size: 18px;
    font-weight: bold;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

/* Vùng chứa chuông + avatar + tên */
.admin-actions {
    display: flex;
    align-items: center;
    gap: 20px; /* khoảng cách giữa chuông và avatar */
}

/* Chuông thông báo */
.notifications {
    position: relative;
    cursor: pointer;
    font-size: 20px;
    color: white;
}

.notifications .badge {
    position: absolute;
    top: -6px;
    right: -12px;
    background: red;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
    font-weight: bold;
}

/* Dropdown thông báo */
.notif-dropdown {
    display: none;
    position: absolute;
    right: 0;
    margin-top: 8px;
    background: #fff;
    color: #333;
    border: 1px solid #ddd;
    border-radius: 6px;
    width: 280px;
    max-height: 300px;
    overflow-y: auto;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    z-index: 2000;
}

.notif-dropdown ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.notif-dropdown ul li {
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.notif-dropdown ul li:hover {
    background: #f9f9f9;
}

/* Thông tin Admin */
.admin-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-size: 16px;
    font-weight: bold;
}

.admin-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid white;
}
    </style>
</head>  

<!-- Header -->
<header class="header">  
  <div class="container-fluid">
    <div class="row align-items-center">
      
      <!-- Logo -->
      <div class="col-md-4">
        <h2 class="logo">🍔 TIỆM ĂN VẶT</h2>
      </div>

      <!-- Lời chào -->
      <div class="col-md-4 text-center">
        <div class="greeting-message">
          <i class="fas fa-smile"></i> <span id="greeting"></span>
        </div>
      </div>

      <!-- Thông tin Admin hoặc Staff + Chuông -->
      <div class="col-md-4 text-end d-flex justify-content-end align-items-center gap-3">
        
        <!-- 🔔 Chuông thông báo -->
        <div class="notifications position-relative">
          <div class="bell" onclick="toggleAdminNotifications()">
            🔔 <span id="admin-notif-count" class="badge">0</span>
          </div>
          <div id="adminNotifDropdown" class="notif-dropdown">
            <ul id="admin-notif-list"></ul>
          </div>
        </div>

        <!-- Avatar + Tên -->
        <div class="admin-info">
          <img src="images/logo.webp" alt="Admin" class="admin-avatar">
          <span>
            Xin chào, 
            <?php 
              if (isset($_SESSION['admin_name'])) {
                  echo htmlspecialchars($_SESSION['admin_name']); 
              } elseif (isset($_SESSION['name'])) { 
                  echo htmlspecialchars($_SESSION['name']); 
              } else { 
                  echo 'Khách'; 
              }
            ?>
          </span>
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
<script> 
let lastAdminNotiIds = [];

// ===== Unlock giọng nói ngay khi user click lần đầu =====
document.addEventListener("click", () => {
    if ('speechSynthesis' in window) {
        let test = new SpeechSynthesisUtterance("Âm thanh thông báo đã bật");
        test.lang = "vi-VN";
        speechSynthesis.speak(test);
    }
}, { once: true });

// ===== Toggle dropdown =====
function toggleAdminNotifications() {
    document.getElementById("adminNotifDropdown").classList.toggle("show");
}

// ===== Hàm đọc giọng =====
function speakAdminMessage(message) {
    if ('speechSynthesis' in window) {
        speechSynthesis.cancel(); // clear queue

        let utter = new SpeechSynthesisUtterance(message);
        utter.lang = "vi-VN";
        utter.rate = 1.2; // nhanh hơn xíu
        utter.pitch = 1.3; // giọng cao vui nhộn
        utter.volume = 1;

        // Lấy danh sách voice
        let voices = speechSynthesis.getVoices();
        let vnVoice = voices.find(v => v.lang === "vi-VN");
        if (vnVoice) utter.voice = vnVoice;

        // Nếu chưa load voice, đợi onvoiceschanged
        if (!voices.length) {
            speechSynthesis.onvoiceschanged = () => {
                let vnVoice = speechSynthesis.getVoices().find(v => v.lang === "vi-VN");
                if (vnVoice) utter.voice = vnVoice;
                speechSynthesis.speak(utter);
            };
        } else {
            speechSynthesis.speak(utter);
        }
    }
}

// ===== Load thông báo admin =====
function loadAdminNotifications() {
    fetch("fetch_admin_notifications.php")
        .then(res => res.json())
        .then(data => {
            let list = document.getElementById("admin-notif-list");
            let count = document.getElementById("admin-notif-count");

            list.innerHTML = "";
            if (data.length > 0) {
                count.innerText = data.length;

                let idsToMarkRead = [];

                data.forEach(n => {
                    let li = document.createElement("li");
                    li.innerHTML = `📦 <a href="modules/orders.php?order_id=${n.order_id}">Đơn hàng #${n.order_id}</a> - ${n.message} <br><small>${n.created_at}</small>`;
                    list.appendChild(li);

                    if (!lastAdminNotiIds.includes(n.id)) {
                        speakAdminMessage("Có đơn hàng mới: " + n.message);
                        idsToMarkRead.push(n.id);
                    }
                });

                lastAdminNotiIds = data.map(n => n.id);

                if (idsToMarkRead.length > 0) {
                    fetch("mark_admin_notifications.php", {
                        method: "POST",
                        headers: {"Content-Type": "application/x-www-form-urlencoded"},
                        body: "ids[]=" + idsToMarkRead.join("&ids[]=")
                    });
                }

            } else {
                count.innerText = 0;
                list.innerHTML = "<li>Không có thông báo nào</li>";
                lastAdminNotiIds = [];
            }
        })
        .catch(err => console.error("Lỗi load thông báo admin:", err));
}

// Gọi ngay khi load trang
loadAdminNotifications();
// Cập nhật mỗi 10 giây
setInterval(loadAdminNotifications, 10000);
</script>



</body>  
</html>  
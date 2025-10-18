
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUẢN LÝ DOANH THU</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center; 
            color: #343a40; 
            margin-bottom: 20px; 
            font-weight: bold;
        }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            font-size: 16px;
            color: #555;
        }
        .card p {
            font-size: 18px;
            font-weight: bold;
            color: #222;
            margin-top: 10px;
        }

        

        /* Bảng đơn hàng */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: rgb(219, 81, 18);
            color: white;
        }

        #pagination {
    display: flex;
    justify-content: center; /* căn giữa ngang */
    margin-top: 15px;
}

#pagination button {
    padding: 8px 12px;
    margin: 0 4px;
    border: none;
    background-color: #ff6600;
    color: white;
    cursor: pointer;
    border-radius: 4px;
    transition: 0.3s;
}

#pagination button:hover {
    background-color: #e65c00;
}

#pagination button.active {
    background-color: #333;
}
.charts {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.chart-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  padding: 20px;
  text-align: center;
}

.chart-card h3 {
  font-size: 18px;
  margin-bottom: 15px;
  color: #333;
}

.chart-card canvas {
  width: 100% !important;
  max-height: 280px;
}


    </style>
</head>
<body>
    <h2>QUẢN LÝ DOANH THU</h2>

    <!-- Dashboard -->
    <div class="dashboard">
        <div class="card">
            <h3>Tổng doanh thu hôm nay</h3>
            <p id="revenueToday">0 VND</p>
        </div>
        <div class="card">
            <h3>Tổng đơn hàng hôm nay</h3>
            <p id="ordersToday">0</p>
        </div>
        <div class="card">
            <h3>Doanh thu tháng này</h3>
            <p id="revenueMonth">0 VND</p>
        </div>
        <div class="card">
            <h3>Sản phẩm bán chạy nhất</h3>
            <p id="bestProduct">Đang tải...</p>
        </div>
    </div>

    <div class="charts">
    <div class="chart-card">
        <h3>Biểu đồ doanh thu theo ngày</h3>
        <canvas id="revenueChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>Top sản phẩm theo doanh thu</h3>
        <canvas id="topProductsChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>Thống kê theo phương thức thanh toán</h3>
        <canvas id="paymentChart"></canvas>
    </div>
    <div class="chart-card">
    <h3>Thống kê đơn hàng theo trạng thái</h3>
    <canvas id="orderStatusChart"></canvas>
</div>
</div>

    <!-- Bộ lọc -->
    <label for="filter">Lọc theo:</label>
    <select id="filter" onchange="fetchRevenue()">
        <option value="daily">Ngày</option>
        <option value="monthly">Tháng</option>
        <option value="yearly">Năm</option>
    </select>
<!-- Nút xuất Excel -->
<div style="text-align:right; margin: 15px 0;">
    <form action="modules/export_excel.php" method="post" target="_blank">
        <input type="hidden" name="filter" id="filterValue" value="daily">
        <button type="submit" style="padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:6px; cursor:pointer;">
            📊 Xuất báo cáo Excel
        </button>
    </form>
</div>

<!-- Danh sách đơn hàng -->
<table>
    <thead>
        <tr>
            <th>Mã đơn</th>
            <th>Ngày đặt</th>
            <th>Phương thức TT</th>
            <th>Trạng thái</th>
            <th>Tổng tiền</th>
        </tr>
    </thead>
    <tbody id="orderList"></tbody>
</table>
<div id="pagination"></div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let orderStatusChart;

function updateOrderStatusChart(statusData) {
    if (orderStatusChart) orderStatusChart.destroy();
    const ctx = document.getElementById("orderStatusChart").getContext("2d");
    orderStatusChart = new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: statusData.map(s => s.status),
            datasets: [{
                label: "Số đơn",
                data: statusData.map(s => s.count),
                backgroundColor: [
                    "#28a745", // completed
                    "#ffc107", // pending
                    "#17a2b8", // shipping
                    "#dc3545",  // canceled
                    "#96e66bff"  // canceled
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: "bottom" }
            }
        }
    });
}

let paymentChart = null; // toàn cục

function updatePaymentChart(data) {
    const ctx = document.getElementById('paymentChart').getContext('2d');

    // nếu đã tồn tại chart cũ thì hủy
    if (paymentChart instanceof Chart) {
        paymentChart.destroy();
    }

    paymentChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.map(d => d.method),
            datasets: [{
                data: data.map(d => d.count),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
                    '#9966FF', '#FF9F40'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// ví dụ fetch API
fetch('modules/fetch_revenue.php')
  .then(res => res.json())
  .then(json => {
      if (json.payment_methods) {
          updatePaymentChart(json.payment_methods);
      }
  });
</script>
    <script>
    let revenueChart, topProductsChart;

    // Gọi API để lấy dữ liệu
    function fetchRevenue(page = 1) {
        const filter = document.getElementById("filter").value;
        fetch(`modules/fetch_revenue.php?filter=${filter}&page=${page}`)
            .then(res => res.json())
            .then(data => {
                // Dashboard
                document.getElementById("revenueToday").innerText = formatCurrency(data.todayRevenue) + " VND";
document.getElementById("ordersToday").innerText  = data.todayOrders;
document.getElementById("revenueMonth").innerText = formatCurrency(data.monthRevenue) + " VND";
document.getElementById("bestProduct").innerText =
    `${data.bestProduct.name} (${data.bestProduct.total_orders} đơn)`;

                // Charts
                updateRevenueChart(data.labels, data.values);
                updateTopProductsChart(data.top_products);
                updateOrderStatusChart(data.order_status); 
              

                // Orders table
                updateOrderList(data.orders, data.total_pages, data.current_page);
            })
            .catch(err => console.error(err));
    }
    document.querySelector("form").addEventListener("submit", function(){
    document.getElementById("filterValue").value = document.getElementById("filter").value;
});


    function formatCurrency(amount) {
        return Number(amount).toLocaleString('en-US');
    }

    function updateRevenueChart(labels, values) {
        if (revenueChart) revenueChart.destroy();
        const ctx = document.getElementById("revenueChart").getContext("2d");
        revenueChart = new Chart(ctx, {
            type: "line",
            data: {
                labels,
                datasets: [{
                    label: "Doanh thu",
                    data: values,
                    backgroundColor: "rgba(0,123,255,0.2)",
                    borderColor: "#e6a234ff",
                    borderWidth: 2
                }]
            }
        });
    }

    function updateTopProductsChart(products) {
        if (topProductsChart) topProductsChart.destroy();
        const ctx = document.getElementById("topProductsChart").getContext("2d");
        topProductsChart = new Chart(ctx, {
            type: "bar",
            data: {
                labels: products.map(p => p.name),
                datasets: [{
                    label: "Doanh thu",
                    data: products.map(p => p.revenue),
                    backgroundColor: "rgba(255,99,132,0.6)"
                }]
            }
        });
    }

    function updateOrderList(orders, totalPages, currentPage) { 
    const orderList = document.getElementById("orderList");
    orderList.innerHTML = "";

    // Map trạng thái
    const statusLabels = {  
        'pending_payment': "💳 Chờ thanh toán",
        'paid': "✅ Đã thanh toán",
        'waiting': "⏳ Chờ xử lý",
        'pending': "✔️ Đã xác nhận",
        'processing': "👨‍🍳 Bếp nấu",
        'shipped': "🚚 Đang giao",
        'completed': "🏁 Hoàn thành",
        'failed': "⚠️ Thanh toán thất bại",
        'canceled': "❌ Đã hủy"
    };

    // Map phương thức thanh toán
    const paymentLabels = {
        'cod': "💵 COD",
        'online': "🌐 Online"
    };

    orders.forEach(order => {
        let formattedDate = new Date(order.created_at).toLocaleDateString('vi-VN');
        let formattedTotal = formatCurrency(order.final_total) + " VND";

        let paymentText = paymentLabels[order.payment_method] || order.payment_method;
        let statusText  = statusLabels[order.order_status] || order.order_status;

        orderList.innerHTML += `
            <tr>
                <td>ĐH${order.order_id}</td>
                <td>${formattedDate}</td>
                <td>${paymentText}</td>
                <td>${statusText}</td>
                <td>${formattedTotal}</td>
            </tr>
        `;
    });


    // Render pagination buttons
    const pagination = document.getElementById("pagination");
    pagination.innerHTML = "";

    for (let i = 1; i <= totalPages; i++) {
        let btn = document.createElement("button");
        btn.innerText = i;
        if (i === currentPage) btn.classList.add("active");
        btn.addEventListener("click", () => fetchRevenue(i));
        pagination.appendChild(btn);
    }
}


    fetchRevenue();
    </script>
</body>
</html>

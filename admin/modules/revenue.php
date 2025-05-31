<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Doanh Thu</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f4f4f4;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        select, button {
            margin: 10px;
            padding: 10px;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color:rgb(219, 81, 18);
            color: white;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        #pagination button {
    padding: 8px 12px;
    margin: 5px;
    border: none;
    background-color: #ff6600;
    color: white;
    cursor: pointer;
    border-radius: 4px;
}

#pagination button:hover {
    background-color: #ff4500;
}

#pagination button.active {
    background-color: #333;
}
    </style>
</head>
<body>
    <h2>Quản lý Doanh Thu</h2>
    
    <!-- Bộ lọc doanh thu -->
    <label for="filter">Lọc theo:</label>
    <select id="filter" onchange="fetchRevenue()">
        <option value="daily">Ngày</option>
        <option value="monthly">Tháng</option>
        <option value="yearly">Năm</option>
    </select>
    
    <!-- Biểu đồ doanh thu -->
    <canvas id="revenueChart"></canvas>
    
    <!-- Danh sách đơn hàng -->
    <table>
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody id="orderList"></tbody>
    </table>
    <div id="pagination" style="margin-top: 20px;"></div>
    <!-- Xuất báo cáo -->
    <button onclick="exportExcel()">Xuất Excel</button>
    
    <script>
let revenueChart;
let currentPage = 1;

function fetchRevenue(page = 1) {
    const filter = document.getElementById("filter").value;
    fetch(`modules/fetch_revenue.php?filter=${filter}&page=${page}`)
        .then(response => response.json())
        .then(data => {
            updateChart(data.labels, data.values);
            updateOrderList(data.orders, data.total_pages, data.current_page);
        });
}

function updateChart(labels, values) {
    if (revenueChart) {
        revenueChart.destroy();
    }
    const ctx = document.getElementById("revenueChart").getContext("2d");
    revenueChart = new Chart(ctx, {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Doanh thu",
                data: values,
                backgroundColor: "rgba(0, 123, 255, 0.2)",
                borderColor: "#007BFF",
                borderWidth: 2,
                pointRadius: 5,
                pointBackgroundColor: "#007BFF"
            }]
        }
    });
}

function formatDate(dateString) {  
    const date = new Date(dateString);  
    // Lấy ngày, tháng và năm  
    const day = String(date.getDate()).padStart(2, '0'); // DD  
    const month = String(date.getMonth() + 1).padStart(2, '0'); // MM   
    const year = date.getFullYear(); // YYYY  
    return `${day}-${month}-${year}`; // Trả về định dạng DD-MM-YYYY  
}  

function updateOrderList(orders, totalPages, currentPage) {  
    const orderList = document.getElementById("orderList");  
    orderList.innerHTML = "";  

    orders.forEach(order => {  
        // Định dạng trạng thái  
        let status = (order.order_status === 'completed') ? 'Hoàn thành' : order.order_status;  
        // Định dạng số tiền  
        let formattedTotal = Number(order.final_total).toLocaleString('en-US') + ' VND';  
        // Định dạng ngày  
        let formattedDate = formatDate(order.created_at);  

        const row = `  
            <tr>  
                <td>${order.order_id}</td>  
                <td>${formattedDate}</td>  
                <td>${status}</td>  
                <td>${formattedTotal}</td>  
            </tr>  
        `;  
        orderList.innerHTML += row;  
    });  

    updatePagination(totalPages, currentPage);  
}  
function updatePagination(totalPages, currentPage) {
    const pagination = document.getElementById("pagination");
    pagination.innerHTML = "";

    if (currentPage > 1) {
        pagination.innerHTML += `<button onclick="fetchRevenue(${currentPage - 1})">← Trước</button>`;
    }

    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `<button onclick="fetchRevenue(${i})" class="${i === currentPage ? 'active' : ''}">${i}</button>`;
    }

    if (currentPage < totalPages) {
        pagination.innerHTML += `<button onclick="fetchRevenue(${currentPage + 1})">Sau →</button>`;
    }
}

function exportExcel() {
    window.location.href = "modules/export_excel.php";
}

// Gọi hàm lần đầu khi trang load
fetchRevenue();
</script>

</body>
</html>
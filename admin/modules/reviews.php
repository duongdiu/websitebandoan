<?php

include '../../config.php'; // Kết nối CSDL
include '../check_admin.php';
// ====== AJAX xử lý ======
if ((isset($_GET['ajax']) && $_GET['ajax'] == 1) || (isset($_POST['ajax']) && $_POST['ajax'] == 1)) {
    header('Content-Type: text/plain; charset=utf-8');

    // Xóa review
    if (isset($_GET['delete_id'])) {
        $id = intval($_GET['delete_id']);
        $sql = "DELETE FROM reviews WHERE id = $id";
        echo (mysqli_query($conn, $sql)) ? "success" : "error";
        exit;
    }

    // Phản hồi
    if (isset($_POST['review_id']) && isset($_POST['reply'])) {
        $id = intval($_POST['review_id']);
        $reply = mysqli_real_escape_string($conn, $_POST['reply']);
        $sql = "UPDATE reviews SET reply='$reply' WHERE id=$id";
        echo (mysqli_query($conn, $sql)) ? "success" : "error";
        exit;
    }

    // Duyệt / từ chối
    if (isset($_POST['review_id']) && isset($_POST['action'])) {
        $id = intval($_POST['review_id']);
        $status = ($_POST['action'] === 'approved') ? 'approved' : 'rejected';
        $sql = "UPDATE reviews SET status='$status' WHERE id=$id";
        echo (mysqli_query($conn, $sql)) ? "success" : "error";
        exit;
    }

    // Lấy review theo đơn hàng
    if (isset($_GET['order_id'])) {
        $order_id = intval($_GET['order_id']);
        $sql = "SELECT * FROM reviews WHERE order_id = $order_id ORDER BY created_at DESC";
        $res = mysqli_query($conn, $sql);

        $reviews = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $reviews[] = $row;
        }
        echo json_encode($reviews, JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo "invalid"; exit;
}

// ====== Trang chính ======
// Lấy danh sách đơn hàng có đánh giá
$sql = "SELECT DISTINCT r.order_id, o.fullname, COUNT(r.id) as total_reviews, MAX(r.created_at) as last_date
        FROM reviews r
        JOIN orders o ON r.order_id = o.order_id
        GROUP BY r.order_id, o.fullname
        ORDER BY last_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý đánh giá</title>
<style>
    body { font-family: Arial; background:#f9f9f9; margin:20px; }
    h2 {
    color: #333;
    margin-bottom: 20px;
    font-weight: bold;
    text-align: center;
}

    .container-box { max-width:1000px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,.2);}
    table { width:100%; border-collapse:collapse; }
    th,td { border:1px solid #ccc; padding:10px; text-align:center; }
    th { background:#e05210; color:#fff; }
    button { padding:5px 10px; border:none; border-radius:5px; cursor:pointer;}
    .btn-detail { background:#17a2b8; color:#fff; }
    .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,.5); }
    .modal-content { background:#fff; margin:5% auto; padding:20px; border-radius:10px; width:80%; max-height:80%; overflow:auto;}
    .close { float:right; cursor:pointer; font-size:20px; }
    .status-approved{color:green;font-weight:bold;}
    .status-pending{color:orange;font-weight:bold;}
    .status-rejected{color:red;font-weight:bold;}
   .action-buttons {
    display: flex;
    gap: 6px; /* khoảng cách giữa nút */
    justify-content: center;
}

.action-buttons button {
    flex: 1; /* nếu muốn chia đều 3 nút */
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
}

/* màu riêng cho từng nút */
.action-buttons .approve-review { background: #28a745; }   /* xanh lá */
.action-buttons .approve-review:hover { background: #218838; }

.action-buttons .reject-review { background: #ffc107; color:#000; }  /* vàng */
.action-buttons .reject-review:hover { background: #e0a800; }

.action-buttons .delete-review { background: #dc3545; }   /* đỏ */
.action-buttons .delete-review:hover { background: #a71d2a; }

</style>
</head>
<body>
<div class="container-box">
    <h2>QUẢN LÝ ĐÁNH GIÁ</h2>
    <table>
        <tr>
            <th>Đơn hàng</th>
            <th>Khách hàng</th>
            <th>Số đánh giá</th>
            <th>Ngày mới nhất</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td>ĐH<?= $row['order_id'] ?></td>
            <td><?= htmlspecialchars($row['fullname']) ?></td>
            <td><?= $row['total_reviews'] ?></td>
            <td><?= date("d-m-Y", strtotime($row['last_date'])) ?></td>
            <td><button class="btn-detail" data-order="<?= $row['order_id'] ?>">Chi tiết</button></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Modal -->
<div id="reviewModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Chi tiết đánh giá đơn hàng <span id="modalOrder"></span></h3>
    <div id="reviewList"></div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const ajaxUrl="modules/reviews.php";

// mở modal
$(document).on('click','.btn-detail',function(){
    let orderId=$(this).data("order");
    $("#modalOrder").text("ĐH"+orderId);
    $("#reviewModal").show();
    loadReviews(orderId);
});

// đóng modal
$(".close").click(()=>$("#reviewModal").hide());
$(window).click(e=>{ if(e.target.id=="reviewModal") $("#reviewModal").hide(); });

// load danh sách review theo đơn hàng 
function loadReviews(orderId){
    $.get(ajaxUrl,{ajax:1,order_id:orderId},function(data){
        let reviews=JSON.parse(data);
        let html="<table><tr><th>ID</th><th>Đánh giá</th><th>Bình luận</th><th>Ngày</th><th>Phản hồi</th><th>Trạng thái</th><th>Hành động</th></tr>";
        reviews.forEach(r=>{
            html+=`
<tr>
  <td>ĐG${r.id}</td>
  <td>${r.rating}/5</td>
  <td>${r.comment}</td>
  <td>${r.created_at}</td>
  <td>${r.reply? r.reply:"<i>Chưa phản hồi</i>"}</td>
  <td><span class="status-${r.status}">${r.status=="pending"?"Chờ duyệt":(r.status=="approved"?"Đã duyệt":"Từ chối")}</span></td>
  <td>
      <form class="reply-form" style="margin-bottom:6px;">
          <input type="hidden" name="review_id" value="${r.id}">
          <input type="text" name="reply" placeholder="Nhập phản hồi">
          <button type="submit">Gửi</button>
      </form>
      <div class="action-buttons">
          <button class="approve-review" data-id="${r.id}">Duyệt</button>
          <button class="reject-review" data-id="${r.id}">Từ chối</button>
          <button class="delete-review" data-id="${r.id}">Xóa</button>
      </div>
  </td>
</tr>`;
        });
        html+="</table>";
        $("#reviewList").html(html);
    });
}

// các xử lý duyệt/ẩn/xóa/rep giống code cũ
$(document).on('click','.delete-review',function(){
    if(!confirm("Xóa đánh giá này?"))return;
    let id=$(this).data("id");
    $.get(ajaxUrl,{delete_id:id,ajax:1},res=>{
        if(res.trim()=="success"){ alert("Đã xóa!"); $(".btn-detail[data-order]").click(); }
    });
});
$(document).on('submit','.reply-form',function(e){
    e.preventDefault();
    let form=$(this);
    $.post(ajaxUrl,form.serialize()+'&ajax=1',res=>{
        if(res.trim()=="success"){ alert("Đã phản hồi!"); $(".btn-detail[data-order]").click(); }
    });
});
$(document).on('click','.approve-review,.reject-review',function(){
    let id=$(this).data("id");
    let action=$(this).hasClass("approve-review")?"approved":"rejected";
    $.post(ajaxUrl,{review_id:id,action:action,ajax:1},res=>{
        if(res.trim()=="success"){ alert("Cập nhật thành công!"); $(".btn-detail[data-order]").click(); }
    });
});
</script>
</body>
</html>

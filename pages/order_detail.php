<?php
session_start();
include '../db.php';

// 1. Kiểm tra ID trên URL
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($order_id <= 0) {
    die("Đơn hàng không tồn tại.");
}

// Lấy role và user_id từ session (đảm bảo đã có)
$role = $_SESSION['role'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;

// 2. Truy vấn đơn hàng TRƯỚC khi lấy các thông tin liên quan
$sql = "SELECT * FROM orders WHERE id = $order_id";
if ($role != 1) { // Nếu không phải Admin
    $sql .= " AND user_id = $user_id";
}

$query = mysqli_query($conn, $sql);
$order_info = mysqli_fetch_assoc($query);

if (!$order_info) {
    die("Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.");
}

// 3. Lấy tên khách hàng sau khi đã có $order_info
$customer_name = "Chưa cập nhật";
if (!empty($order_info['user_id'])) {
    $user_query = mysqli_query($conn, "SELECT fullname FROM users WHERE id = " . $order_info['user_id']);
    $user_data = mysqli_fetch_assoc($user_query);
    if ($user_data) {
        $customer_name = $user_data['fullname'];
    }
}

// 4. Lấy chi tiết đơn hàng (Dùng JOIN để lấy tên sản phẩm từ bảng products)
$items_query = mysqli_query($conn, "
    SELECT od.*, p.name 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    WHERE od.order_id = '$order_id'
");

if (!$items_query) {
    die("Lỗi SQL chi tiết: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .invoice-box { 
            max-width: 800px; margin: 50px auto; padding: 50px; 
            background: #fff; border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1); 
            border-top: 10px solid #0d6efd; /* Điểm nhấn xanh chuyên nghiệp */
        }
        .header-title { color: #0d6efd; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; }
        .info-section { background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 5px solid #0d6efd; }
        .table thead { background-color: #0d6efd; color: #fff; }
        .total-row { font-size: 1.2rem; background-color: #fff3cd; }
        @media print { .btn { display: none; } } /* Ẩn nút khi in */
    </style>
</head>
<body class="bg-light">
<div class="invoice-box">
    <h2 class="text-center header-title">Hóa Đơn Mua Hàng</h2>
    <hr>
    <div class="d-flex justify-content-between mb-4">
        <div>
            <p class="mb-0">Mã đơn: <strong>#<?php echo $order_id; ?></strong></p>
            <p class="mb-0">Ngày tạo: <?php echo $order_info['created_at']; ?></p>
        </div>
        <div class="text-end">
            <strong>IT STORE - Đồ công nghệ</strong>
        </div>
    </div>

    <div class="info-section mb-4">
        <h6 class="text-uppercase text-muted">Thông tin khách hàng</h6>
        <p class="mb-1"><strong>Khách hàng:</strong> <?php echo htmlspecialchars($customer_name); ?></p>
        <p class="mb-1"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order_info['address'] ?? 'Chưa cập nhật'); ?></p>
        <p class="mb-0"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order_info['phone'] ?? 'Chưa cập nhật'); ?></p>
    </div>

    <table class="table table-hover align-middle">
        <thead class="text-center">
            <tr><th>Sản phẩm</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
        </thead>
        <tbody>
            <?php 
            $tong_cong = 0;
            mysqli_data_seek($items_query, 0);
            while($item = mysqli_fetch_assoc($items_query)): 
                $thanh_tien = $item['price'] * $item['quantity'];
                $tong_cong += $thanh_tien;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td class="text-center"><?php echo $item['quantity']; ?></td>
                <td class="text-end"><?php echo number_format($item['price']); ?> VNĐ</td>
                <td class="text-end"><?php echo number_format($thanh_tien); ?> VNĐ</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot class="total-row">
            <tr>
                <td colspan="3" class="text-end fw-bold">TỔNG CỘNG:</td>
                <td class="text-end fw-bold text-danger"><?php echo number_format($tong_cong); ?> VNĐ</td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center mt-5">
        <a href="orders.php" class="btn btn-outline-secondary px-4">Quay lại</a>
        <button onclick="window.print()" class="btn btn-primary px-4">In hóa đơn</button>
    </div>
</div>
</body>
</html>
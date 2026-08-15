<?php
session_start();
include '../db.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header("Location: ../login.php");
    exit();
}

$order_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// 1. Truy vấn đơn hàng
$query = "SELECT * FROM orders WHERE id = '$order_id'";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<div class='container mt-5'><h3>Đơn hàng không tồn tại!</h3><a href='admin_orders.php'>Quay lại</a></div>";
    exit();
}

// 2. Lấy thông tin User
$user_id = $order['user_id'];
$user_query = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// 3. Lấy sản phẩm (Dùng JOIN để lấy tên sản phẩm chuẩn nhất)
$items_query = "SELECT od.*, p.name 
                FROM order_details od
                JOIN products p ON od.product_id = p.id 
                WHERE od.order_id = '$order_id'";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm border-0 p-4">
        <h3 class="mb-4 text-primary">Chi tiết đơn hàng #<?php echo $order['id']; ?></h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-3">Thông tin khách hàng</h5>
                <p><strong>Khách hàng:</strong> <?php echo $user['username'] ?? 'Chưa cập nhật'; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email'] ?? 'Chưa cập nhật'; ?></p>
                <p><strong>SĐT:</strong> <?php echo $user['phone'] ?? 'Chưa cập nhật'; ?></p>
            </div>
            <div class="col-md-6">
                <h5 class="mb-3">Trạng thái đơn hàng</h5>
                <p><strong>Trạng thái:</strong> 
                    <span class="badge <?php echo ($order['status'] == 1) ? 'bg-success' : 'bg-warning'; ?>">
                        <?php echo ($order['status'] == 1) ? 'Đã duyệt' : 'Chờ duyệt'; ?>
                    </span>
                </p>
            </div>
        </div>

        <h5 class="mt-4">Danh sách sản phẩm</h5>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                <tr>
                    <td><?php echo $item['name'] ?? 'Sản phẩm đã bị xóa'; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="mt-4">
            <?php if ($order['status'] == 0): ?>
                <form method="POST" action="process_order.php" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                </form>
            <?php endif; ?>
            <a href="admin_orders.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</div>
</body>
</html>
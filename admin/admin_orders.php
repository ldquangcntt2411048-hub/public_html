<?php
// Nhúng file kết nối database
require_once '../db.php'; 

$sql = "SELECT orders.*, users.username 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        ORDER BY orders.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <!-- Thêm Bootstrap để hiển thị đẹp -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Danh sách đơn hàng</h2>
        <a href="index.php" class="btn btn-secondary">&larr; Quay lại Dashboard</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên đăng nhập</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            // Logic xử lý trạng thái
                            $badge = '';
                            $status_text = '';

                            if ($row['status'] == 0) {
                                $badge = 'bg-warning text-dark';
                                $status_text = 'Chờ duyệt';
                            } elseif ($row['status'] == 1) {
                                $badge = 'bg-info text-dark';
                                $status_text = 'Đang giao hàng';
                            } elseif ($row['status'] == 2) {
                                $badge = 'bg-success';
                                $status_text = 'Đã giao';
                            } else {
                                $badge = 'bg-secondary';
                                $status_text = 'Không xác định';
                            }

                            // Hiển thị nút Duyệt
                            $action_html = '';
                           $action_html = "<a href='admin_order_view.php?id={$row['id']}' class='btn btn-sm btn-info me-1'>Xem</a>";
                                if ($row['status'] == 0) {
                                    $action_html .= "<a href='process_order.php?id={$row['id']}&action=approve' class='btn btn-sm btn-primary'>Duyệt</a>";
                                }
                            echo "<tr>
                                    <td>#{$row['id']}</td>
                                    <td>{$row['username']}</td> <!-- Hiển thị tên đăng nhập thay vì User ID -->
                                    <td>" . number_format($row['total_price'], 0, ',', '.') . " VNĐ</td>
                                    <td><span class='badge {$badge}'>{$status_text}</span></td>
                                    <td>{$action_html}</td>
                                </tr>";
                            
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Chưa có đơn hàng nào.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
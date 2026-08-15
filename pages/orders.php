<?php
session_start();
include '../db.php';

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC");

// Kiểm tra nếu chưa tồn tại session username (hoặc user_id)
if (!isset($_SESSION['username'])) {
    // Chuyển hướng về trang đăng nhập
    header("Location: ../pages/login.php?error=login_required");
    exit(); // Dừng thực thi file ngay lập tức
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 12px; border: none; }
        .table thead { background-color: #2c3e50; color: #fff; }
        .badge { padding: 0.5em 0.8em; border-radius: 20px; }
    </style>
</head>
<body class="py-5">

<div class="container">
    <!-- Nút quay lại -->
    <div class="mb-4">
        <a href="/index.php" class="btn btn-outline-primary rounded-pill px-4">
            &larr; Quay lại trang chủ
        </a>
    </div>

    <!-- Bảng danh sách đơn hàng -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h4 mb-0 text-primary fw-bold">Đơn hàng của tôi</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th>Chi tiết</th>
                            <th class="pe-4 text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query)): 
                            // Xác định trạng thái
                            if ($row['status'] == 0) {
                                $status_html = '<span class="badge bg-warning text-dark">Chờ duyệt</span>';
                                $action_html = '<span class="text-muted small">Đang chờ...</span>';
                            } elseif ($row['status'] == 1) {
                                $status_html = '<span class="badge bg-info text-white">Đang giao hàng</span>';
                                $action_html = '<a href="confirm_delivery.php?id='.$row['id'].'" class="btn btn-sm btn-success rounded-pill">Đã nhận hàng</a>';
                            } else {
                                $status_html = '<span class="badge bg-success text-white">Đã giao</span>';
                                $action_html = '<span class="text-muted small">Hoàn tất</span>';
                            }
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary">#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><?php echo $status_html; ?></td>
                            <td>
                                <a href="order_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info rounded-pill">Xem chi tiết</a>
                            </td>
                            <td class="pe-4 text-end"><?php echo $action_html; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
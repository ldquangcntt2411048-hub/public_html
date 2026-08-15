<?php
session_start();
include '../db.php'; 

// Kiểm tra quyền Admin (giả sử bạn có cột 'role' trong bảng users)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    die("Truy cập bị từ chối!");
}

// Xử lý xóa đánh giá
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM ratings WHERE id = $del_id");
    header("Location: admin_ratings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đánh giá</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <!-- Nút quay về và tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-star-fill"></i> Quản lý Đánh giá</h2>
        <a href="index.php" class="btn btn-outline-secondary px-4">
            <i class="bi bi-arrow-left"></i> Quay lại Dashboard
        </a>
    </div>

    <!-- Bảng dữ liệu -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Người dùng</th>
                        <th>Sản phẩm</th>
                        <th>Số sao</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT r.id, r.rating, p.name as product_name, u.username 
                            FROM ratings r 
                            JOIN products p ON r.product_id = p.id 
                            JOIN users u ON r.user_id = u.id 
                            ORDER BY r.id DESC";
                    $res = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>
                                    <td class='ps-4'>#{$row['id']}</td>
                                    <td>{$row['username']}</td>
                                    <td>{$row['product_name']}</td>
                                    <td><span class='text-warning'>★</span> {$row['rating']} Sao</td>
                                    <td class='text-center'>
                                        <a href='admin_ratings.php?delete={$row['id']}' 
                                           class='btn btn-sm btn-outline-danger' 
                                           onclick='return confirm(\"Bạn chắc chắn muốn xóa đánh giá này?\")'>
                                           <i class='bi bi-trash'></i> Xóa
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Chưa có đánh giá nào được ghi nhận.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
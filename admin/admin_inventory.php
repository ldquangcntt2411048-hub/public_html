<?php
session_start();
include '../db.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    die("Truy cập bị từ chối!");
}

// Xử lý khi Admin bấm Lưu để cập nhật số lượng
if (isset($_POST['update_stock'])) {
    $id = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);
    
    mysqli_query($conn, "UPDATE products SET quantity = $qty WHERE id = $id");
    
    // Chuyển hướng lại trang để tránh lỗi gửi lại form
    header("Location: admin_inventory.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Tồn kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .badge-qty { font-size: 0.9rem; padding: 5px 12px; border-radius: 20px; }
        .input-qty { width: 100px !important; border-radius: 8px; border: 1px solid #ced4da; padding: 5px 10px; }
        .btn-save { border-radius: 8px; padding: 5px 20px; transition: 0.3s; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-archive"></i> Quản lý Tồn kho</h2>
        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left"></i> Quay về Dashboard
        </a>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="padding: 10px 15px;">
                    <i class="bi bi-check-circle-fill"></i> Cập nhật thành công!
                    <button type="button" class="btn-close" style="padding: 15px;" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Tên sản phẩm</th>
                    <th class="text-center">Tồn kho hiện tại</th>
                    <th class="text-center">Nhập kho mới</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT id, name, quantity FROM products");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                            <td class='ps-3 fw-bold text-muted'>#{$row['id']}</td>
                            <td class='fw-semibold'>{$row['name']}</td>
                            <td class='text-center'><span class='badge bg-info text-white badge-qty'>{$row['quantity']}</span></td>
                            <td class='text-center'>
                                <form method='POST' class='d-flex justify-content-center'>
                                    <input type='hidden' name='product_id' value='{$row['id']}'>
                                    <input type='number' name='quantity' value='{$row['quantity']}' class='input-qty' required>
                            </td>
                            <td class='text-center'>
                                    <button type='submit' name='update_stock' class='btn btn-primary btn-save shadow-sm'>Lưu</button>
                                </form>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    // Kiểm tra xem có alert không
    const alertBox = document.querySelector('.alert');
    if (alertBox) {
        // Sau 3 giây thì ẩn
        setTimeout(function() {
            // Hiệu ứng mờ dần
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            
            // Xóa hẳn khỏi DOM sau khi mờ
            setTimeout(function() {
                alertBox.remove();
            }, 500);
        }, 3000);
    }
</script>
</body>
</html>
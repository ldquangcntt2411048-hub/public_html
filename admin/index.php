<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | IT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .admin-card { transition: transform 0.3s; border-radius: 15px; }
        .admin-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4 text-primary fw-bold"><i class="bi bi-speedometer2"></i> Bảng điều khiển Admin</h2>
    
    <div class="row g-4">
        <div class="col-md-4">
            <a href="admin_orders.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-cart-check fs-1 text-primary"></i>
                    <h5 class="mt-3">Quản lý Đơn hàng</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_products.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-laptop fs-1 text-success"></i>
                    <h5 class="mt-3">Quản lý Sản phẩm</h5>
                </div>
            </a>
        </div>
       <div class="col-md-4">
            <a href="admin_inventory.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-archive fs-1 text-info"></i> <!-- Icon kho hàng màu xanh biển -->
                    <h5 class="mt-3 text-dark">Quản lý tồn kho</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="manage_users.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-people fs-1 text-warning"></i>
                    <h5 class="mt-3">Quản lý Người dùng</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_contacts.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="fas fa-envelope fa-3x text-warning" aria-hidden="true"></i>
                    <h5 class="mt-3 text-dark">Quản lý liên hệ</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_ratings.php" class="text-decoration-none">
                <div class="card admin-card p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-star-fill fs-1 text-warning"></i>
                    <h5 class="mt-3 text-dark">Quản lý Đánh giá</h5>
                </div>
            </a>
        </div>
    </div>

    <div class="mt-5 text-center">
        <a href="../pages/logout.php" class="btn btn-outline-danger px-4 py-2 rounded-pill">
            <i class="bi bi-box-arrow-right"></i> Đăng xuất
        </a>
    </div>
</div>

</body>
</html>
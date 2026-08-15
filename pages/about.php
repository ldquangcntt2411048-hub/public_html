<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../db.php');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - IT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .about-section { padding: 60px 0; }
        .about-card { border: none; border-radius: 20px; transition: 0.3s; }
        .about-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .feature-icon { font-size: 2.5rem; color: #0d6efd; margin-bottom: 20px; display: inline-block; padding: 15px; border-radius: 50%; background: #f0f7ff; }
        .img-fluid { border-radius: 20px; }
        .section-title { position: relative; display: inline-block; margin-bottom: 30px; }
        .section-title::after { content: ''; position: absolute; width: 50%; height: 3px; background: #0d6efd; bottom: -10px; left: 25%; border-radius: 2px; }
    </style>
</head>
<body>
<div class="container mt-3">
    <a href="/index.php" class="btn btn-primary">
        &larr; Quay lại trang chủ
    </a>
</div>
<div class="container about-section">
    <!-- Phần giới thiệu chính -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6 order-md-1 order-2">
            <h1 class="fw-bold mb-4">Về IT STORE</h1>
            <p class="lead text-muted">Chào mừng bạn đến với IT STORE – điểm đến tin cậy cho những tín đồ công nghệ tại Cần Thơ.</p>
            <p class="mb-4">Chúng tôi chuyên cung cấp các giải pháp công nghệ, từ các thiết bị phần cứng hiện đại đến các hệ thống quản lý dữ liệu tối ưu. Với tâm huyết của người làm IT, chúng tôi cam kết mang đến trải nghiệm mua sắm chuyên nghiệp và dịch vụ hỗ trợ tận tâm nhất.</p>
            <a href="products.php" class="btn btn-primary px-4 py-2">Khám phá sản phẩm</a>
        </div>
        <div class="col-md-6 order-md-2 order-1 mb-4">
            <img src="../../images/banner1.jpg" class="img-fluid shadow-lg" alt="IT Store">
        </div>
    </div>

    <!-- Giá trị cốt lõi -->
    <div class="row text-center mt-5">
        <h3 class="section-title mb-5">Giá trị cốt lõi</h3>
        <div class="col-md-4">
            <div class="card about-card p-4 h-100">
                <div class="feature-icon">🚀</div>
                <h5>Chất lượng dẫn đầu</h5>
                <p class="text-muted">Sản phẩm chính hãng, cập nhật xu hướng công nghệ mới nhất.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card about-card p-4 h-100">
                <div class="feature-icon">🛡️</div>
                <h5>Uy tín & Bảo mật</h5>
                <p class="text-muted">Cam kết bảo mật thông tin khách hàng và dịch vụ hậu mãi chu đáo.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card about-card p-4 h-100">
                <div class="feature-icon">💡</div>
                <h5>Giải pháp thông minh</h5>
                <p class="text-muted">Không chỉ bán hàng, chúng tôi tư vấn các giải pháp kỹ thuật tối ưu.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php include 'footer.php'; ?>
</body>
</html>
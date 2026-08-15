<?php include '../db.php'; 
session_start();
if (!isset($_SESSION['username'])) {
    // Thông báo và chuyển hướng sang trang đăng nhập
    echo "<script>
            alert('Bạn cần đăng nhập để gửi liên hệ!');
            window.location='login.php';
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ - IT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .contact-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .contact-info { background: #0d6efd; color: white; padding: 40px; }
        .form-section { padding: 40px; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .btn-submit { border-radius: 10px; padding: 12px; font-weight: 600; background: #0d6efd; border: none; }
        .btn-submit:hover { background: #0a58ca; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-3">
    <a href="/index.php" class="btn btn-primary">
        &larr; Quay lại trang chủ
    </a>
</div>
<div class="container my-5">
    <div class="card contact-card">
        <div class="row g-0">
            <!-- Cột trái: Thông tin -->
            <div class="col-md-5 contact-info">
                <h3 class="mb-4">Liên hệ với chúng tôi</h3>
                <p><i class="bi bi-geo-alt-fill"></i> Cái Khế, Cần Thơ, Việt Nam</p>
                <p><i class="bi bi-telephone-fill"></i> Hotline: 1900 1900</p>
                <p><i class="bi bi-envelope-fill"></i> Email: support@itstore.id.vn</p>
                <hr class="my-4">
                <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7. Hãy gửi tin nhắn cho chúng tôi!</p>
            </div>
            <!-- Cột phải: Form -->
            <div class="col-md-7 form-section">
                <form action="contact_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="name" class="form-control" placeholder="Nhập họ tên của bạn..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Nhập email..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nội dung</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Bạn cần hỗ trợ gì?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-submit">Gửi tin nhắn</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php include 'footer.php'; ?>
</body>
</html>
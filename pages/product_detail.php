<?php
// 1. Kiểm tra session an toàn
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../db.php'; // Đảm bảo đường dẫn tới file kết nối DB đúng

// 2. Lấy ID sản phẩm từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Truy vấn lấy thông tin sản phẩm
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$product = mysqli_fetch_assoc($query);

if (!$product) {
    echo "<h2>Sản phẩm không tồn tại!</h2>";
    exit();
}
$rate_query = mysqli_query($conn, "SELECT AVG(rating) as avg_r, COUNT(*) as count_r FROM ratings WHERE product_id = $id");
$rate_data = mysqli_fetch_assoc($rate_query);
$avg = round($rate_data['avg_r'], 1);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .product-container {
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        margin-top: 30px;
    }
    .product-img {
        width: 100%;
        max-width: 450px;
        transition: transform 0.3s ease;
    }
    .product-img:hover {
        transform: scale(1.03);
    }
    .price-large {
        font-size: 2.2rem;
        color: #ff4d4f; /* Màu đỏ nổi bật cho giá */
        font-weight: 800;
    }
    .info-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        border-left: 5px solid #0d6efd; /* Điểm nhấn thương hiệu */
    }
    .btn-custom {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
    }
    .trust-badge {
        display: flex;
        gap: 20px;
        padding-top: 15px;
        border-top: 1px solid #eee;
        margin-top: 20px;
    }
    .badge-item {
        color: #555;
        font-weight: 500;
        transition: color 0.3s;
    }
    .badge-item:hover {
        color: #0d6efd;
    }
</style>
</head>
<body>
    <a href="products.php" class="btn btn-secondary px-4 py-2 my-3">
        &laquo; Tiếp tục mua sắm
    </a>
<div class="container">
    <div class="row product-container align-items-start">
    <!-- Cột ảnh (Bên trái) -->
    <div class="col-md-6 text-center">
        <img src="../images/<?= htmlspecialchars($product['image']) ?>" 
             class="product-img" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>

    <!-- Cột thông tin (Bên phải) -->
    <div class="col-md-6">
        <h1 class="fw-bold mb-2"><?= htmlspecialchars($product['name']) ?></h1>
        
        <!-- Đánh giá -->
        <div class="mb-3">
            <span class="text-warning h4">★</span> 
            <strong class="h5"><?= $avg > 0 ? $avg : 'Chưa có' ?>/5</strong> 
            <small class="text-muted">(<?= $rate_data['count_r'] ?> lượt đánh giá)</small>
        </div>

        <div class="price-large mb-4"><?= number_format((int)$product['price'], 0, ',', '.') ?> VNĐ</div>

        <!-- Tồn kho -->
        <div class="mb-3">
            <?php if ($product['quantity'] > 0): ?>
                <p class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Còn hàng: <strong><?= $product['quantity'] ?> sản phẩm</strong></p>
            <?php else: ?>
                <p class="text-danger fw-bold"><i class="bi bi-x-circle-fill"></i> Sản phẩm đã hết hàng</p>
            <?php endif; ?>
        </div>
        
        <div class="info-box mb-4">
            <h6 class="text-uppercase text-secondary fw-bold">Mô tả sản phẩm</h6>
            <p class="mb-0"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        </div>

        <!-- Nút mua -->
        <div class="d-flex gap-3 mb-4">
            <?php if ($product['quantity'] > 0): ?>
                <a href="cart_process.php?action=add&id=<?= $product['id'] ?>" class="btn btn-primary btn-custom">Thêm vào giỏ</a>
                <a href="checkout.php?action=buynow&id=<?= $product['id'] ?>" class="btn btn-success btn-custom">Mua ngay</a>
            <?php else: ?>
                <button class="btn btn-secondary btn-custom" disabled>Sản phẩm đã hết hàng</button>
            <?php endif; ?>
        </div>

        <!-- Form đánh giá -->
        <form action="process_rating.php" method="POST" class="mb-4">
            <input type="hidden" name="product_id" value="<?= $id ?>">
            <label class="fw-bold">Đánh giá của bạn:</label>
            <?php if (isset($_SESSION['user_id'])): ?>
                <select name="rating" onchange="this.form.submit()" class="form-select w-50">
                    <option value="">-- Chọn sao --</option>
                    <option value="5">5 Sao★★★★★</option><option value="4">4 Sao★★★★</option>
                    <option value="3">3 Sao★★★</option><option value="2">2 Sao★★</option><option value="1">1 Sao★</option>
                    <option value="0">0 Sao</option>
                </select>
            <?php else: ?>
                <div class="alert alert-warning mt-2">Vui lòng <a href="login.php">đăng nhập</a> để đánh giá.</div>
            <?php endif; ?>
        </form>

        <div class="trust-badge">
            <div class="badge-item">✅ Chính hãng 100%</div>
            <div class="badge-item">🚚 Giao hàng tận nơi</div>
            <div class="badge-item">🛡️ Bảo hành 12 tháng</div>
        </div>
    </div> <!-- Đóng cột md-6 -->
</div> <!-- Đóng row -->
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php include 'footer.php'; ?>
</body>

</html>
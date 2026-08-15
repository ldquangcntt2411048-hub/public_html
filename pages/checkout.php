<?php
session_start();
include '../db.php';

// 1. Nếu mua trực tiếp từ trang chi tiết (có ID trên URL)
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $sql = "SELECT price FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);
    
    if ($product) {
        $total = $product['price'];
        // Lưu vào session để dùng trong file process
        $_SESSION['checkout_total'] = $total;
        $_SESSION['checkout_product_id'] = $product_id;
    } else {
        echo "<script>alert('Sản phẩm không tồn tại!'); window.location='products.php';</script>";
        exit();
    }
} 
// 2. Nếu thanh toán từ giỏ hàng (đã có sẵn session)
elseif (isset($_SESSION['checkout_total'])) {
    $total = $_SESSION['checkout_total'];
} 
// 3. Nếu không có cả hai
else {
    echo "<script>alert('Vui lòng chọn sản phẩm trước!'); window.location='products.php';</script>";
    exit();
}
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('Bạn cần đăng nhập để thực hiện thanh toán!');
            window.location.href = 'login.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .checkout-card { border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .payment-option { border: 2px solid #e9ecef; border-radius: 10px; padding: 15px; cursor: pointer; transition: 0.3s; }
        .payment-option:hover { border-color: #0d6efd; }
        input[type="radio"]:checked + .payment-option { border-color: #0d6efd; background-color: #f0f7ff; }
        .btn-checkout { background: #0d6efd; border: none; padding: 12px; font-weight: 600; }
    </style>
</head>
<body class="bg-light p-4">

<div class="container py-5">
    <h2 class="mb-4 fw-bold text-center">Hoàn tất đặt hàng</h2>
    <form action="cart_checkout_process.php" method="POST">
        <div class="row">
            <!-- Cột trái: Thông tin -->
            <div class="col-md-7">
                <div class="card checkout-card p-4">
                    <h5 class="mb-3"><i class="bi bi-person-fill"></i> Thông tin giao hàng</h5>
                    <input type="text" name="customer_name" class="form-control mb-3" placeholder="Họ và tên" required>
                    <input type="text" name="address" class="form-control mb-3" placeholder="Địa chỉ nhận hàng" required>
                    <input type="text" name="phone" class="form-control mb-3" placeholder="Số điện thoại" required>
                    
                    <h5 class="mt-4 mb-3">Phương thức thanh toán</h5>
                    <input type="radio" name="payment_method" value="cod" id="cod" class="d-none" checked>
                    <label for="cod" class="payment-option mb-2 d-block">
                        <strong>Thanh toán khi nhận hàng (COD)</strong><br>
                        <small class="text-muted">Thanh toán bằng tiền mặt cho nhân viên giao hàng.</small>
                    </label>

                    <input type="radio" name="payment_method" value="qr" id="qr" class="d-none">
                    <label for="qr" class="payment-option d-block">
                        <strong>Thanh toán qua QR Code</strong><br>
                        <small class="text-muted">Quét mã VietQR để thanh toán nhanh chóng.</small>
                    </label>
                    <div id="qr-code-box" class="mt-3 text-center d-none">
                        <img src="https://img.vietqr.io/image/VCB-0000000000-compact.jpg?amount=<?php echo $total; ?>&addInfo=Thanh toan don hang"  alt="Mã QR" style="width: 200px; border-radius: 10px;">
                        <p class="text-muted mt-2">Vui lòng quét mã để thanh toán</p>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Tổng tiền -->
            <div class="col-md-5">
            <div class="card checkout-card p-4 bg-primary text-white">
                <h5 class="mb-4">Tổng cộng đơn hàng</h5>
                <h2 class="display-6 fw-bold"><?php echo number_format($total); ?> VNĐ</h2>
                <hr>
                    <button type="submit" class="btn btn-light text-primary w-100 fw-bold py-2"> Xác nhận đặt hàng </button>
                    <a href="cart.php" class="text-white text-center mt-3 text-decoration-none"> <small>Quay lại giỏ hàng</small></a>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    const qrRadio = document.getElementById('qr');
    const codRadio = document.getElementById('cod');
    const qrBox = document.getElementById('qr-code-box');

    // Lắng nghe sự kiện thay đổi radio
    document.querySelectorAll('input[name="payment_method"]').forEach((el) => {
        el.addEventListener('change', function() {
            if (qrRadio.checked) {
                qrBox.classList.remove('d-none'); // Hiện ảnh QR
            } else {
                qrBox.classList.add('d-none'); // Ẩn ảnh QR
            }
        });
    });
</script>
</body>
</html>
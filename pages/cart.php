<?php
session_start();
include '../db.php';
$user_id = $_SESSION['user_id'] ?? 0;

// Truy vấn sản phẩm trong giỏ hàng của user
$sql = "SELECT cart.id, cart.quantity, products.name, products.price, products.image 
        FROM cart 
        JOIN products ON cart.product_id = products.id 
        WHERE cart.user_id = '$user_id'";
$query = mysqli_query($conn, $sql);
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
    <title>Giỏ hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .cart-card { border-radius: 15px; border: none; }
        .product-img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <a href="/index.php" class="btn btn-outline-primary rounded-pill px-4 mb-4">&larr; Quay lại trang chủ</a>

    <div class="card cart-card shadow-sm">
        <div class="card-body p-4">
            <h2 class="mb-4 fw-bold text-primary">Giỏ hàng của bạn</h2>
            <form action="cart_checkout_process.php" method="POST">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Chọn</th><th>Ảnh</th><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th><th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($query && mysqli_num_rows($query) > 0): while($item = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><input type="checkbox" name="selected_items[]" value="<?php echo $item['id']; ?>" class="item-checkbox form-check-input"></td>
                                <td><img src="/images/<?php echo $item['image']; ?>" class="product-img"></td>
                                <td class="fw-bold"><?php echo $item['name']; ?></td>
                                <td class="price text-danger fw-bold"><?php echo number_format($item['price']); ?> VNĐ</td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control item-qty" style="width: 80px;">
                                </td>
                                <td>
                                    <a href="cart_process.php?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa sản phẩm?')">Xóa</a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Giỏ hàng của bạn đang trống!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-4">
                    <h4>Tổng thanh toán: <span id="total-price" class="text-danger fw-bold">0</span> VNĐ</h4>
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5">Tiến hành thanh toán</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function calculateTotal() {
    let total = 0;
    document.querySelectorAll('tbody tr').forEach(row => {
        let checkbox = row.querySelector('.item-checkbox');
        if (checkbox && checkbox.checked) {
            let priceRaw = row.querySelector('.price').innerText.replace(/[^0-9]/g, '');
            let price = parseFloat(priceRaw);
            let qty = parseInt(row.querySelector('.item-qty').value);
            total += price * qty;
        }
    });
    document.getElementById('total-price').innerText = total.toLocaleString('vi-VN');
}
document.querySelectorAll('.item-checkbox, .item-qty').forEach(input => {
    input.addEventListener('change', calculateTotal);
});
</script>
</body>
</html>
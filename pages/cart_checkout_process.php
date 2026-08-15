<?php
session_start();
include '../db.php';
$user_id = $_SESSION['user_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $total = $_SESSION['checkout_total'] ?? 0;

    // 1. Chèn đơn hàng chính vào bảng orders
    $insert_order = "INSERT INTO orders (user_id, total_price, status, address, phone, created_at) 
                     VALUES ('$user_id', '$total', 0, '$address', '$phone', NOW())";
    
    if (mysqli_query($conn, $insert_order)) {
        $order_id = mysqli_insert_id($conn);
        
        // 2. Chèn chi tiết đơn hàng
        // Nếu có ID sản phẩm lưu trong session (trường hợp Mua ngay)
        if (isset($_SESSION['checkout_product_id'])) {
            $pid = $_SESSION['checkout_product_id'];
            // Lấy giá sản phẩm để lưu vào chi tiết
            $price_query = mysqli_query($conn, "SELECT price FROM products WHERE id = '$pid'");
            $p_data = mysqli_fetch_assoc($price_query);
            $price = $p_data['price'];
            
            mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, quantity, price) 
                                 VALUES ('$order_id', '$pid', 1, '$price')");
            unset($_SESSION['checkout_product_id']); // Xóa session sau khi dùng
        } 
        // Nếu không (trường hợp mua từ giỏ hàng)
        else {
            mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, quantity, price)
                                 SELECT '$order_id', product_id, quantity, (SELECT price FROM products WHERE id = product_id)
                                 FROM cart WHERE user_id = '$user_id'");
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");
        }

        unset($_SESSION['checkout_total']);
        echo "<script>alert('Đặt hàng thành công!'); window.location='orders.php';</script>";
    }
}
?>
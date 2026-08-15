<?php
session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // 1. Chèn đơn hàng vào bảng orders
    $sql = "INSERT INTO orders (user_id, product_id, address, phone) VALUES ('$user_id', '$product_id', '$address', '$phone')";
    
    if (mysqli_query($conn, $sql)) {
        
        // 2. TRỪ TỒN KHO: Giảm số lượng trong bảng products
        // Giả sử mỗi đơn hàng này là 1 sản phẩm (nếu là giỏ hàng nhiều món, bạn cần lặp)
        foreach ($_SESSION['cart'] as $id => $qty) {
            mysqli_query($conn, "UPDATE products SET quantity = quantity - $qty WHERE id = $id");
        }
unset($_SESSION['cart']);
        // 3. Thông báo thành công
        echo "<script>
                alert('Đặt hàng thành công! Cảm ơn bạn.');
                window.location.href = '../index.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Có lỗi xảy ra, vui lòng thử lại!');
                window.history.back();
              </script>";
    }
}
?>
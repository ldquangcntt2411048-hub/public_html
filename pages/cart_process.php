<?php
session_start();
include '../db.php';
// 1. CHẶN NGAY LẬP TỨC NẾU CHƯA ĐĂNG NHẬP
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('Bạn cần đăng nhập để thực hiện chức năng này!');
            window.location.href = 'login.php';
          </script>";
    exit(); // RẤT QUAN TRỌNG: Lệnh này dừng toàn bộ script, đảm bảo không có code nào chạy phía sau
}

// 2. CHỈ KHI NÀO ĐĂNG NHẬP RỒI MỚI CHẠY ĐOẠN DƯỚI ĐÂY
$action = $_GET['action'] ?? '';
$product_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];


if ($product_id <= 0) {
    die("Lỗi: Không tìm thấy sản phẩm ID = $product_id");
}

// 2. Xử lý thêm vào giỏ
if ($action == 'add' || $action == 'buynow') {
    
    // Kiểm tra sản phẩm đã có trong giỏ chưa
    $check_sql = "SELECT quantity FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($result) > 0) {
        // Nếu đã có: Tăng số lượng
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
    } else {
        // Nếu chưa có: Thêm mới
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
    }

    // Thực thi lệnh và báo lỗi nếu thất bại
    if (mysqli_query($conn, $sql)) {
        if ($action == 'buynow') {
            header("Location: cart.php?action=prepare_checkout");
        } else {
            header("Location: cart.php");
        }
        exit();
    } else {
        die("Lỗi Database: " . mysqli_error($conn));
    }
}
$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT quantity FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($res);

// Lấy số lượng khách đang muốn mua thêm
$qty_in_cart = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id] : 0;

if ($qty_in_cart + 1 > $product['quantity']) {
    echo "<script>alert('Sản phẩm đã hết hàng hoặc không đủ số lượng!'); history.back();</script>";
} else {
    $_SESSION['cart'][$id] = $qty_in_cart + 1;
    header("Location: cart.php");
}

// 2. Xử lý Xóa
if ($action == 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0 && $user_id > 0) {
        mysqli_query($conn, "DELETE FROM cart WHERE id = '$id' AND user_id = '$user_id'");
    }
    header("Location: cart.php");
    exit();
}

// 3. Xử lý Checkout (Đặt hàng)
if ($action == 'prepare_checkout') {
    $cart_query = mysqli_query($conn, "SELECT c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'");
    
    $total = 0;
    while($row = mysqli_fetch_assoc($cart_query)) {
        $total += ($row['price'] * $row['quantity']);
    }

    if ($total <= 0) {
        echo "<script>alert('Giỏ hàng trống!'); window.location='cart.php';</script>";
        exit();
    }

    $_SESSION['checkout_total'] = $total; // Lưu tổng tiền vào session
    header("Location: checkout.php"); // Chuyển sang form nhập địa chỉ
    exit();
}
// 4. Xử lý Xác nhận
if ($action == 'confirm') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0 && $user_id > 0) {
        mysqli_query($conn, "UPDATE orders SET status = 1 WHERE id = '$id' AND user_id = '$user_id'");
    }
    header("Location: orders.php");
    exit();
}
?>
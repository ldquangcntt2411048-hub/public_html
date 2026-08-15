<?php
// Sửa thành đường dẫn thoát ra khỏi thư mục pages/
require_once '../db.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh cập nhật
    $sql = "UPDATE orders SET status = 2 WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // Chuyển hướng về lại trang danh sách đơn hàng
        header('Location: orders.php');
        exit();
    } else {
        // Nếu lỗi câu lệnh SQL, nó sẽ hiện ra đây thay vì lỗi 500 trắng trang
        echo "Lỗi SQL: " . mysqli_error($conn);
    }
} else {
    echo "Không tìm thấy ID đơn hàng.";
}
?>
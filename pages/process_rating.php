<?php
session_start();
include '../db.php';

// Kiểm tra đăng nhập tại đây
if (!isset($_SESSION['user_id'])) {
    die("Bạn cần đăng nhập để thực hiện chức năng này!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pid = intval($_POST['product_id']);
    $r = intval($_POST['rating']);
    $uid = $_SESSION['user_id']; // Lưu thêm ID người đánh giá

    // Lưu vào DB (Lưu ý: bạn cần thêm cột user_id vào bảng ratings)
    mysqli_query($conn, "INSERT INTO ratings (product_id, rating, user_id) VALUES ($pid, $r, $uid)");
    
    header("Location: product_detail.php?id=$pid");
}
?>
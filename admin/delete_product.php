<?php
session_start();
include '../db.php'; 

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Xóa sản phẩm thành công!'); window.location.href='admin_product.php';</script>";
    } else {
        echo "Lỗi khi xóa sản phẩm: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_product.php");
}
?>
<?php
include '../db.php'; 

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    $status = ($action == 'show') ? 1 : 0;
    
    $sql = "UPDATE products SET hienthi = $status WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_products.php"); 
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($conn);
    }
}
?>
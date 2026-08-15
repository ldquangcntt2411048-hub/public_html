<?php
require_once '../db.php';
$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action == 'approve') {
    // Chuyển sang 1 (Đang giao hàng)
    mysqli_query($conn, "UPDATE orders SET status = 1 WHERE id = $id");
}
header('Location: admin_orders.php');
?>
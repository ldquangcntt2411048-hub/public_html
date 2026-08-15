<?php
include '../db.php';
session_start();

// Chỉ cho admin xóa
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1) {
    $id = intval($_GET['id']);
    // Ngăn không cho xóa chính mình hoặc admin khác nếu muốn (tuỳ bạn)
    mysqli_query($conn, "DELETE FROM users WHERE id = '$id' AND role != 1");
}

header("Location: manage_users.php");
exit();
?>
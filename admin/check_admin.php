<?php
session_start();
// Kiểm tra nếu chưa đăng nhập hoặc role không phải là 1 (Admin)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    // Nếu không phải admin, đẩy về trang login nằm ở public_html/pages/
    header("Location: ../pages/login.php");
    exit();
}
?>
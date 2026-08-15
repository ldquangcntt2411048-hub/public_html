<?php
// 1. Bắt đầu phiên làm việc
session_start();

// 2. Hủy bỏ tất cả các biến session
$_SESSION = array();

// 3. Hủy phiên làm việc (session)
session_destroy();

// 4. Chuyển hướng người dùng về trang chủ
header("Location: ../index.php");
exit();
?>
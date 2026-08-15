<?php
session_start();
require_once '../db.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Xóa tin nhắn theo ID
    mysqli_query($conn, "DELETE FROM contacts WHERE id = $id");
}

header('Location: admin_contacts.php');
exit();
?>
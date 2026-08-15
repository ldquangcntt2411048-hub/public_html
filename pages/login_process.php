<?php
session_start();
include '../db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Sử dụng Prepared Statements để bảo mật chống SQL Injection
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $user = $result->fetch_assoc()) {
        
        // 2. Kiểm tra mật khẩu bằng password_verify
        if (password_verify($password, $user['password'])) {
            
            // 3. Tăng cường bảo mật Session (Tạo lại ID phiên sau khi đăng nhập)
            session_regenerate_id(true); 

            // Thiết lập Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 

            // Phân quyền điều hướng
            if ($user['role'] == 1) {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit();
        } else {
            // Sai mật khẩu
            echo "<script>alert('Sai mật khẩu!'); window.location='login.php';</script>";
        }
    } else {
        // Tên đăng nhập không tồn tại
        echo "<script>alert('Tên đăng nhập không tồn tại!'); window.location='login.php';</script>";
    }
    $stmt->close(); // Đóng kết nối truy vấn
} else {
    header("Location: login.php");
}
?>
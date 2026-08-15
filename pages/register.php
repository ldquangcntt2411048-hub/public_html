<?php
session_start();
include '../db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Mật khẩu xác nhận không khớp!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $message = "Tên đăng nhập hoặc Email đã tồn tại!";
        } else {
            // Hash mật khẩu chuẩn bảo mật
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', 0)";
            
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Đăng ký thành công!'); window.location='login.php';</script>";
                exit();
            } else {
                $message = "Lỗi hệ thống: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            background: #fff;
            border-bottom: none;
            padding-top: 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            background: #f8f9fa;
            border: 2px solid transparent;
            transition: 0.3s;
        }
        .form-control:focus {
            background: #fff;
            border-color: #28a745;
            box-shadow: none;
        }
        .btn-success {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            transition: 0.3s;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">
                <div class="card-header text-center">
                    <h3 class="fw-bold text-dark">Tạo tài khoản</h3>
                    <p class="text-muted">Nhập thông tin của bạn để bắt đầu</p>
                </div>
                <div class="card-body">
                    <?php if($message) echo "<div class='alert alert-danger border-0 rounded-3'>$message</div>"; ?>
                    <form name="authForm" method="POST" onsubmit="return validateForm()">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="tel" name="phone" class="form-control" placeholder="Số điện thoại" required pattern="[0-9]{10}">
                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" name="password" id="pass" class="form-control" placeholder="Mật khẩu" required>
                            <span class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor:pointer;" onclick="togglePass('pass')">👁️</span>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="confirm_password" class="form-control" placeholder="Xác nhận mật khẩu" required>
                            <span class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor:pointer;" onclick="togglePass('pass')">👁️</span>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Đăng ký ngay</button>
                        <div class="text-center mt-3">
                            <p class="text-muted">Bạn đã có tài khoản? <a href="login.php" class="text-success text-decoration-none fw-bold">Đăng nhập ngay</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function togglePass(id) {
        var x = document.getElementById(id);
        if (x.type === "password") { x.type = "text"; } 
        else { x.type = "password"; }
    }

    function validateForm() {
        var user = document.forms["authForm"]["username"].value;
        var pass = document.forms["authForm"]["password"].value;
        var phone = document.forms["authForm"]["phone"].value;
        
        if (user.length < 5) { alert("Tên đăng nhập phải ít nhất 5 ký tự!"); return false; }
        if (pass.length < 6) { alert("Mật khẩu phải từ 6 ký tự trở lên!"); return false; }
        if (!/^[0-9]{10}$/.test(phone)) { alert("Số điện thoại không hợp lệ (phải là 10 chữ số)!"); return false; }
        return true;
    }
    </script>
</body>
</html>
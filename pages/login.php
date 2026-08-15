<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - IT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    body {
        /* Gradient màu xanh biển chuyên nghiệp */
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }
    .login-card {
        background: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        padding: 40px !important;
        width: 100%;
        max-width: 400px;
    }
    h2 {
        font-weight: 700;
        color: #0d6efd; /* Màu tiêu đề cùng tông xanh */
        margin-bottom: 25px;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px;
        border: 2px solid #eef2f7;
        transition: 0.3s;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: none;
    }
    .btn-primary {
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
        background: #0d6efd;
        border: none;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: #0a58ca;
        transform: translateY(-2px);
    }
    a {
        color: #0d6efd;
        font-weight: 500;
    }
</style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card login-card p-4" style="width: 100%; max-width: 400px;">
            <div class="card-body"> <h2 class="text-center mb-4">Đăng nhập</h2>
                    
            <form name="authForm" action="login_process.php" method="POST" onsubmit="return validateForm()">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" placeholder="Nhập tên..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
                    <span class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor:pointer;" onclick="togglePass('pass')">👁️</span>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Đăng nhập</button>
            </form>
    <script>
        function validateForm() {
            var user = document.forms["authForm"]["username"].value;
            var pass = document.forms["authForm"]["password"].value;

            if (user.length < 5) {
                alert("Tên đăng nhập phải ít nhất 5 ký tự!");
                return false; 
            }
            
            if (pass.length < 6) {
                alert("Mật khẩu phải từ 6 ký tự trở lên!");
                return false;
            }
            
            return true; 
        }
    </script>
                <div class="text-center mt-3">
                    <p>Chưa có tài khoản? <a href="register.php" class="text-decoration-none">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>
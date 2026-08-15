<?php include 'check_admin.php';
// Đoạn code xử lý lưu trong add_product.php
$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description']; // Đảm bảo lấy đúng tên này

// Lệnh INSERT phải có cột 'description'
$sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$description', '$image_name')";
mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-card { max-width: 500px; margin: 50px auto; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 12px; }
    </style>
</head>
<body class="bg-light">

<div class="container form-card bg-white">
    <h3 class="mb-4 text-primary text-center">Thêm sản phẩm mới</h3>
    <form action="add_product_process.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label fw-bold">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Giá bán (VNĐ)</label>
            <div class="input-group">
                <input type="number" name="price" class="form-control" placeholder="0" required>
                <span class="input-group-text">VNĐ</span>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Nhập mô tả chi tiết..."></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Ảnh sản phẩm</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        
        <div class="d-grid">
            <button type="submit" class="btn btn-success btn-lg">Lưu sản phẩm</button>
            <a href="admin_products.php" class="btn btn-link mt-2 text-secondary">Hủy bỏ</a>
        </div>
    </form>
</div>

</body>
</html>
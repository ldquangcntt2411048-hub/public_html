<?php 
include 'check_admin.php'; 
include '../db.php';
$id = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .edit-card { max-width: 600px; margin: 30px auto; padding: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 10px; }
        .preview-img { width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body class="bg-light">

<div class="container edit-card bg-white">
    <h3 class="mb-4 text-primary text-center">Chỉnh sửa sản phẩm</h3>
    <form action="edit_product_process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">
        
        <div class="mb-3">
            <label class="form-label fw-bold">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Giá bán (VNĐ)</label>
            <div class="input-group">
                <input type="number" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
                <span class="input-group-text">VNĐ</span>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Ảnh sản phẩm</label>
            <div class="d-flex align-items-center gap-3">
                <img src="../images/<?php echo $row['image']; ?>" class="preview-img" alt="Ảnh hiện tại">
                <input type="file" name="image" class="form-control">
            </div>
            <small class="text-muted">Chọn tệp mới nếu muốn thay đổi ảnh.</small>
        </div>

        <div class="d-flex justify-content-between">
            <a href="admin_products.php" class="btn btn-secondary">Quay lại</a>
            <button type="submit" class="btn btn-primary px-4">Cập nhật ngay</button>
        </div>
    </form>
</div>

</body>
</html>
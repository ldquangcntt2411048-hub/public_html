<?php 
include 'check_admin.php'; 
include '../db.php'; 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
    <div class="container">
        <div class="d-flex justify-content-between mb-3">
            <h2>Danh sách sản phẩm</h2>
            <a href="add_product.php" class="btn btn-primary">+ Thêm sản phẩm</a>
        </div>
        
        <table class="table table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Ảnh</th><th>Tên</th><th>Giá</th><th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM products ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><img src="../images/<?php echo $row['image']; ?>" width="50"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo number_format($row['price']); ?> VNĐ</td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
                        <?php if($row['hienthi'] == 0){ ?>
                            <a href="toggle_product.php?id=<?= $row['id'] ?>&action=show" class="btn btn-success btn-sm">Hiện</a>
                        <?php } else { ?>
                            <a href="toggle_product.php?id=<?= $row['id'] ?>&action=hide" class="btn btn-warning btn-sm">Ẩn</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
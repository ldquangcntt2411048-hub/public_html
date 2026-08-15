<?php
include '../db.php';
$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$old_image = $_POST['old_image'];

// Xử lý ảnh: Nếu có ảnh mới thì upload, nếu không thì dùng ảnh cũ
if (!empty($_FILES['image']['name'])) {
    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
} else {
    $image = $old_image;
}

$sql = "UPDATE products SET name='$name', price='$price', image='$image' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: admin_products.php");
} else {
    echo "Lỗi: " . mysqli_error($conn);
}
?>
<?php
include '../db.php';
$name = $_POST['name'];
$price = $_POST['price'];

// Xử lý upload ảnh
$image = $_FILES['image']['name'];
$target = "../images/" . basename($image);
move_uploaded_file($_FILES['image']['tmp_name'], $target);

$sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')";
mysqli_query($conn, $sql);
header("Location: admin_products.php");
?>
<?php
$servername = "localhost";
$username = "hjprakij_itstore";
$password = "dkbM3nww4V9rDW6hUfY5";
$dbname = "hjprakij_itstore";

// Tạo kết nối
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Thiết lập font chữ tiếng Việt chuẩn nhất
mysqli_set_charset($conn, "utf8mb4");
?>
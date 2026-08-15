<?php
include '../db.php'; // Kết nối database của bạn

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Lưu vào database (Hãy đảm bảo bạn đã tạo bảng contacts)
    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Cảm ơn bạn! Chúng tôi đã nhận được tin nhắn.'); 
        window.location='/index.php';
      </script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>
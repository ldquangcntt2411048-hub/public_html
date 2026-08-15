<?php
session_start();
include '../db.php';

// Kiểm tra sự tồn tại của session trước khi dùng
if (!isset($_SESSION['user_role'])) {
    // Nếu chưa có, thử kiểm tra xem có biến $_SESSION['role'] không (đề phòng đặt tên khác)
    if (isset($_SESSION['role'])) {
        $_SESSION['user_role'] = $_SESSION['role'];
    } else {
        die("Bạn chưa đăng nhập hoặc Session đã mất. <a href='../login.php'>Đăng nhập lại</a>");
    }
}

// Kiểm tra quyền Admin
if ($_SESSION['user_role'] != 1) {
    die("Bạn không phải là Admin.");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Quản lý người dùng</title>
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow">
        <h3>Quản lý người dùng</h3>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Hành động</th></tr>
            </thead>
            <tbody>
                <?php
                $users = mysqli_query($conn, "SELECT * FROM users");
                while($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= $u['username'] ?></td>
                    <td><?= $u['email'] ?></td>
                    <td><?= ($u['role'] == 1) ? 'Admin' : 'User' ?></td>
                    <td>
                        <?php if($u['role'] != 1): ?>
                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa người dùng?')">Xóa</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary">Quay lại Dashboard</a>
    </div>
</body>
</html>

<?php
// Xử lý xóa
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id = '$del_id' AND role != 1");
    echo "<script>window.location.href='manage_users.php';</script>";
}
?>
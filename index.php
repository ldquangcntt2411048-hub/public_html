<?php
session_start();
include 'db.php'; 
// Sửa câu truy vấn: Lọc sản phẩm hiển thị, lấy 8 sản phẩm mới nhất
$sql = "SELECT * FROM products WHERE hienthi = 1 ORDER BY id DESC LIMIT 8"; 
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - IT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .banner { 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/banner1.jpg');
            background-size: cover;
            background-position: center;
            height: 450px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .card-img-top { height: 200px; object-fit: cover; }
    .product-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        border: 1px solid #eee;
        height: 100%;
    }

    /* Hiệu ứng khi di chuột vào: Card nổi lên và đổ bóng đậm hơn */
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }

    .product-card:hover img {
        transform: scale(1.05); /* Ảnh hơi phóng to nhẹ khi hover */
    }

    .product-name {
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }

    .product-price {
        color: #007bff;
        font-weight: bold;
        font-size: 1.1rem;
    }
    .offcanvas-body .nav-link {
        transition: all 0.3s ease;
        font-weight: 500;
    }
    .offcanvas-body .nav-link:hover {
        background-color: #f1f3f5; /* Màu nền nhẹ khi di chuột */
        color: #007bff !important; /* Đổi màu chữ */
        padding-left: 30px !important; /* Hiệu ứng đẩy nhẹ sang phải */
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">IT STORE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-light mx-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
                        Danh mục
                    </button>
                </li>
                <?php
                // Kiểm tra xem đã đăng nhập chưa
                if (isset($_SESSION['username'])) {
                    // Nếu đã đăng nhập: Hiện tên tài khoản và nút Đăng xuất
                ?>
                    <li class="nav-item">
                        <span class="nav-link text-white fw-bold">Chào, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="pages/logout.php">Đăng xuất</a></li>
                <?php
                } else {
                    // Nếu chưa đăng nhập: Hiện nút Đăng nhập & Đăng ký
                ?>
                   <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white px-3 ms-2" href="pages/login.php">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white px-3 ms-2" href="pages/register.php">Đăng ký</a>
                </li>
                <?php
                }
                ?>
            </ul>
        </div>
    </div>
</nav>
  <div id="itStoreCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
    
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#itStoreCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#itStoreCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#itStoreCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active" style="height: 500px;">
            <img src="images/banner1.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(50%);" alt="Banner 1">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h1 class="display-3 fw-bold">THẾ GIỚI CÔNG NGHỆ CHỈ CÓ TẠI IT STORE</h1>
                <p class="lead mb-4">Khám phá các sản phẩm công nghệ mới nhất của chúng tôi.</p>
                <a href="pages/products.php" class="btn btn-primary btn-lg px-5">MUA NGAY</a>
            </div>
        </div>
                
        <div class="carousel-item" style="height: 500px;">
            <img src="images/banner.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(60%);" alt="Banner 2">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h1 class="display-3 fw-bold">ƯU ĐÃI KHỦNG TRONG THÁNG</h1>
                <p class="lead">Giảm giá lên đến 50% cho các dòng Laptop Gaming.</p>
                <a href="pages/products.php" class="btn btn-primary btn-lg px-5 mt-3">MUA NGAY</a>
            </div>
        </div>

        <div class="carousel-item" style="height: 500px;">
            <img src="images/banner2.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(60%);" alt="Banner 3">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h1 class="display-3 fw-bold">BẢO HÀNH CHÍNH HÃNG 12 THÁNG</h1>
                <p class="lead">Yên tâm mua sắm với cam kết chất lượng của chúng tôi.</p>
                <a href="pages/products.php" class="btn btn-primary btn-lg px-5 mt-3">MUA NGAY</a>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#itStoreCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#itStoreCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
    <div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold text-dark">SẢN PHẨM NỔI BẬT</h2>
        <div class="bg-primary mx-auto" style="width: 80px; height: 3px;"></div>
    </div>
    
    <div class="row"> <!-- Bắt đầu hàng -->
        <?php
        // Đảm bảo chỉ lấy sản phẩm có hienthi = 1
        $sql = "SELECT * FROM products WHERE hienthi = 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <!-- Mỗi sản phẩm nằm trong 1 cột col-md-3 -->
                <div class="col-md-3 mb-4">
                    <a href="pages/product_detail.php?id=<?= $row['id'] ?>" style="text-decoration: none;">
                        <div class="product-card">
                            <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                            <div class="product-name"><?= htmlspecialchars($row['name']) ?></div>
                            <div class="product-price"><?= number_format((int)$row['price'], 0, ',', '.') ?> VNĐ</div>
                        </div>
                    </a>
                </div>
        <?php 
            }
        } else {
            echo "<p class='text-center'>Hiện chưa có sản phẩm nào.</p>";
        }
        ?>
    </div> <!-- Kết thúc hàng -->
</div>
    <footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>IT STORE</h5>
                <p>Địa chỉ: Cái Khế, Cần Thơ, Việt Nam</p>
                <p>Email: itstore@gmail.com</p>
            </div>
            <div class="col-md-4">
                <h5>HỖ TRỢ</h5>
                <ul class="list-unstyled">
                    <p> HOTLINE: 1900 1900</p>
                    <p>Email hỗ trợ: supportitstore@gmail.com</p>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-uppercase mb-3">CAM KẾT DỊCH VỤ</h5>
                <p>✓ Sản phẩm chính hãng 100%</p>
                <p>✓ Bảo hành tận tâm 12 tháng</p>
                <p>✓ Đổi trả trong 30 ngày</p>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center">
            <p>&copy; 2026 IT STORE - Hệ thống bán lẻ thiết bị công nghệ uy tín</p>
        </div>
    </div>
    </footer>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header bg-dark text-white">
        <h5 class="offcanvas-title" id="offcanvasMenuLabel">Danh mục</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/products.php">
                    <span class="me-3">📦</span> Sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/cart.php">
                    <span class="me-3">🛒</span> Giỏ hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/orders.php">
                    <span class="me-3">📋</span> Đơn đã mua
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/contact.php">
                    <span class="me-3">📞</span> Liên hệ
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/about.php">
                    <span class="me-3">ℹ️</span> Giới thiệu
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark px-4 py-3 border-bottom d-flex align-items-center" href="pages/view_xml.php">
                    <span class="me-3">📄</span> Danh sách XML
                </a>
            </li>
        </ul>
    </div>
</div>
</body>
</html>
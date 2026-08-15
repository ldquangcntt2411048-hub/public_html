<?php 
session_start();
include '../db.php'; 

$sql = "SELECT * FROM products WHERE hienthi = 1"; 
$where_clauses = [];

// Gom tất cả vào mảng $where_clauses trước rồi mới nối một lần
if (!empty($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $where_clauses[] = "name LIKE '%$keyword%'";
}
if (!empty($_GET['category_id'])) {
    $where_clauses[] = "category_id = " . intval($_GET['category_id']);
}
if (!empty($_GET['brand_id'])) {
    $where_clauses[] = "brand_id = " . intval($_GET['brand_id']);
}
if (!empty($_GET['price_range'])) {
    $range = $_GET['price_range'];
    if ($range == '1') $where_clauses[] = "price < 10000000";
    elseif ($range == '2') $where_clauses[] = "price BETWEEN 10000000 AND 30000000";
    elseif ($range == '3') $where_clauses[] = "price > 30000000";
}

if (count($where_clauses) > 0) {
    $sql .= " AND " . implode(" AND ", $where_clauses);
}

$result = mysqli_query($conn, $sql);
$order_by = "id DESC"; // Mặc định mới nhất
if (!empty($_GET['sort'])) {
    if ($_GET['sort'] == 'price_asc') $order_by = "price ASC";
    elseif ($_GET['sort'] == 'price_desc') $order_by = "price DESC";
}

// --- XỬ LÝ PHÂN TRANG ---
$limit = 8; // Số sản phẩm mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Đếm tổng sản phẩm sau khi lọc để làm phân trang
$count_sql = "SELECT COUNT(*) FROM products WHERE hienthi = 1 " . (count($where_clauses) > 0 ? "AND " . implode(" AND ", $where_clauses) : "");
$count_result = mysqli_query($conn, $count_sql);
$total_products = mysqli_fetch_array($count_result)[0];
$total_pages = ceil($total_products / $limit);

// Truy vấn sản phẩm kèm sắp xếp và phân trang
$sql .= " ORDER BY $order_by LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img { height: 200px; object-fit: contain; }
        .product-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        border: 1px solid #eee;
        height: 100%; /* Đảm bảo các card cùng chiều cao */
    }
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
        transform: scale(1.05);
    }
    .product-name { font-weight: 600; margin-bottom: 10px; color: #333; }
    .product-price { color: #007bff; font-weight: bold; font-size: 1.1rem; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-3">
    <a href="../index.php" class="btn btn-primary">
        &larr; Quay lại trang chủ
    </a>
</div>

<div class="row">
    <!-- CỘT BÊN TRÁI: Tìm kiếm & Bộ lọc (chiếm 3 phần) -->
    <div class="col-md-3">
        <!-- Form Tìm kiếm -->
        <form method="GET" action="products.php" class="card shadow-sm border-0 mb-3 p-3">
            <h6 class="fw-bold mb-2">Tìm kiếm</h6>
            <input type="text" name="keyword" class="form-control mb-2" placeholder="Nhập tên..." 
                   value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
        </form>

        <!-- Form Bộ lọc -->
        <form method="GET" action="products.php" class="card shadow-sm border-0 p-3">
            <h6 class="fw-bold mb-3">Bộ lọc nâng cao</h6>
            <!-- Giữ lại các input hidden cho keyword, sort, v.v. -->
            <?php foreach($_GET as $key => $value): ?>
                <?php if(!in_array($key, ['category_id', 'brand_id', 'price_range', 'page'])): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
                <?php endif; ?>
            <?php endforeach; ?>

            <select name="category_id" class="form-select mb-2">
                <option value="">Danh mục</option>
                <?php
                $cat_res = mysqli_query($conn, "SELECT * FROM categories");
                while($cat = mysqli_fetch_assoc($cat_res)) {
                    $selected = (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'selected' : '';
                    echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                }
                ?>
            </select>
            <select name="brand_id" class="form-select mb-2">
                <option value="">Hãng</option>
                <?php
                $brand_res = mysqli_query($conn, "SELECT * FROM brands");
                while($brand = mysqli_fetch_assoc($brand_res)) {
                    $selected = (isset($_GET['brand_id']) && $_GET['brand_id'] == $brand['id']) ? 'selected' : '';
                    echo "<option value='{$brand['id']}' $selected>{$brand['name']}</option>";
                }
                ?>
            </select>
            <select name="price_range" class="form-select mb-2">
                <option value="">Mức giá</option>
                <option value="1">Dưới 10tr</option>
                <option value="2">10 - 30tr</option>
                <option value="3">Trên 30tr</option>
            </select>
            <button type="submit" class="btn btn-primary w-100 mb-2">Lọc</button>
            <a href="products.php" class="btn btn-outline-secondary w-100">Xóa</a>
        </form>
    </div>

    <!-- CỘT BÊN PHẢI: Danh sách sản phẩm (chiếm 9 phần) -->
    <div class="col-md-9">
        <!-- Thanh Sắp xếp -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Sản phẩm</h4>
            <form method="GET" action="products.php">
                <?php foreach($_GET as $key => $value): if($key != 'sort') echo '<input type="hidden" name="'.$key.'" value="'.$value.'">'; endforeach; ?>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Sắp xếp mặc định</option>
                    <option value="price_asc">Giá thấp đến cao</option>
                    <option value="price_desc">Giá cao đến thấp</option>
                </select>
            </form>
        </div>

        <!-- Lưới sản phẩm -->
        <div class="row">
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                            <img src="../images/<?php echo htmlspecialchars($row['image']); ?>" 
                                alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="product-name">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </div>
                            <div class="product-price">
                                <?php echo number_format($row['price'], 0, ',', '.'); ?> VNĐ
                            </div>

                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-primary mt-3">
                                Xem chi tiết
                            </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>
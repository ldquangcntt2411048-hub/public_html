<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm từ XML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .price-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .price-table thead {
        background: linear-gradient(135deg, #2c3e50, #4ca1af);
        color: white;
    }
    .price-table th, .price-table td {
        padding: 15px 20px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    .price-table tbody tr:nth-child(even) {
        background-color: #f8f9fa;
    }
    .price-table tbody tr:hover {
        background-color: #e9ecef;
        transition: 0.3s;
    }
    .price-tag {
        font-weight: bold;
        color: #d9534f;
    }
</style>
</head>
<body class="bg-light">
<div class="container mt-3">
    <a href="../index.php" class="btn btn-outline-primary">
        &larr; Quay lại trang chủ
    </a>
</div>

<div class="container mt-5">
    <h2 class="mb-4 text-center">📋 BẢNG GIÁ CẬP NHẬT MỚI NHẤT</h2>
    <div class="text-center mb-3">
    <button id="loadBtn" class="btn btn-primary">Cập nhật bảng giá mới nhất</button>
    </div>

    <table class="price-table">
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Loại</th>
                <th>Mô tả</th>
                <th>Đơn giá</th>
            </tr>
        </thead>
        <tbody id="priceBody"> </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
<script>
document.getElementById('loadBtn').addEventListener('click', function() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            loadXMLData(this);
        }
    };
    // Thay đổi đường dẫn nếu file XML nằm ở thư mục khác
    xhttp.open("GET", "../products.xml", true);
    xhttp.send();
});

function loadXMLData(xml) {
    var xmlDoc = xml.responseXML;
    var tbody = document.getElementById('priceBody');
    tbody.innerHTML = ""; 

    var products = xmlDoc.getElementsByTagName("product");

    for (var i = 0; i < products.length; i++) {
        var row = document.createElement("tr");
        var name = "", category = "", desc = "", price = "";

        // Duyệt qua các node con bằng nextSibling
        var node = products[i].firstChild;
        while (node) {
            if (node.nodeType == 1) { // Chỉ lấy Element
                if (node.nodeName === 'name') name = node.textContent;
                if (node.nodeName === 'category') category = node.textContent;
                if (node.nodeName === 'description') desc = node.textContent;
                if (node.nodeName === 'price') price = parseInt(node.textContent).toLocaleString('vi-VN') + ' VNĐ';
            }
            node = node.nextSibling; // Lệnh duyệt node yêu cầu của thầy
        }

        row.innerHTML = `
            <td>${name}</td>
            <td>${category}</td>
            <td>${desc}</td>
            <td class="price-tag">${price}</td>
        `;
        tbody.appendChild(row);
    }
}
window.onload = function() {
        document.getElementById('loadBtn').click();
    };
</script>
</body>
</html>
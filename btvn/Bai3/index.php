<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm bằng Session</title>
</head>
<body>

    <h1>Thêm sản phẩm mới</h1>

    <form action="process.php" method="POST">
        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" required>

        <button type="submit">Thêm sản phẩm</button>
    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php
            //bắt đầu phiên làm việc
            session_start();
            // Kiểm tra xem phiên làm việc đã có sản phẩm hay chưa
            if (isset($_SESSION['products'])){
                foreach ($_SESSION['products'] as $product) {
                    echo "<li>{$product['name']}   - {$product['price']}   VNĐ</li>";
                }
            } else {
                echo "<li>Chưa có sản phẩm nào.</li>";
            }
            ?>
        </ul>
    </div>

</body>
</html>
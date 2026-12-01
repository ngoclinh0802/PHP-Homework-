<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .container {
            width: 80%;
            padding: 15px;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .product {
            width: 100%;
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
        }

        img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

    </style>   


</head>
<body>
    <?php
    $product=[];
    // $product=array(
    //     '1'=>array(
    //         'img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7B65yKa8YVhtg0_8X7QuMMNqjoeQr3fan9oRErJf-uA&s',
    //         'name'=>'Áo dài họa tiết cổ điển',
    //         'price'=>100000
    //     ),

    //     '2'=>array(
    //         'img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTE7wYX0D3snw_14iiWv_Y88Zga1rqyR7dbRHwwsdkBLw&s',
    //         'name'=>'Áo dài xinh đơn giản',
    //         'price'=>100000
    //     ),
    //     '3'=>array(
    //         'img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6JYma1uAu_jOzNI6glRzyzJWmExpEnbRShYEOcd6LuA&s',
    //         'name'=>'Áo dài truyền thống',
    //         'price'=>100000
    //     ),
    //     '4'=>array(
    //         'img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQaA_mu_6wU0R7-kO9z1HXavFTL42dnVFWUxDGw0E8rQ&s',
    //         'name'=>'Áo dài cổ điển',
    //         'price'=>100000
    //     ),
    // );

    // CREATE
    if (isset($_POST['btnAdd'])) {

        $id = count($product) + 1;

        $product[$id] = [
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'img' => $_POST['img']
        ];
    }

    // UPDATE
    if (isset($_POST['btnUpdate'])) {

        $id = $_POST['id'];

        if (isset($product[$id])) {
            $product[$id] = [
                'name' => $_POST['name'],
                'price' => $_POST['price'],
                'img' => $_POST['img']
            ];
        }
    }

    // DELETE
    if (isset($_GET['delete'])) {

        $id = $_GET['delete'];

        unset($product[$id]);
    }

    // EDIT
    $editItem = null;
    $editId = null;
    if (isset($_GET['edit']) && isset($product[$_GET['edit']])) {
        $editId = $_GET['edit'];
        $editItem = $product[$editId];
    }

?>


<div class="container">
    <h3>Quản lý sản phẩm</h3>

    <?php if ($editItem) { ?>
    <!-- FORM UPDATE -->
    <form method="POST" class="mb-4">

        <input type="hidden" name="id" value="<?= $editId ?>">

        <input type="text" name="name"
            class="form-control mb-2"
            value="<?= $editItem['name'] ?>"
            placeholder="Tên sản phẩm" required>

        <input type="text" name="img"
            class="form-control mb-2"
            value="<?= $editItem['img'] ?>"
            placeholder="Link hình ảnh" required>

        <input type="number" name="price"
            class="form-control mb-2"
            value="<?= $editItem['price'] ?>"
            placeholder="Giá sản phẩm" required>

        <button type="submit" name="btnUpdate" class="btn btn-warning">
            Cập nhật sản phẩm
        </button>

    </form>
    <?php } else { ?>
    <!-- FORM ADD -->
    <form method="POST" class="mb-4">

        <input type="text" name="name"
            class="form-control mb-2"
            placeholder="Tên sản phẩm" required>

        <input type="text" name="img"
            class="form-control mb-2"
            placeholder="Link hình ảnh" required>

        <input type="number" name="price"
            class="form-control mb-2"
            placeholder="Giá sản phẩm" required>

        <button type="submit" name="btnAdd" class="btn btn-primary">
            Thêm sản phẩm
        </button>

    </form>
    <?php } ?>

    <h3>Sản phẩm bán chạy</h3>
    
    <div class="product-list">

        <?php foreach ($product as $id => $value) { ?>

            <div class="product">

                <img src="<?php echo $value['img']; ?>">

                <p><?php echo $value['name']; ?></p>

                <p><?php echo $value['price']; ?>đ</p>

                <a href="?edit=<?= $id ?>" class="btn btn-warning">
                    Sửa
                </a>

                <a href="?delete=<?= $id ?>"class="btn btn-danger"
                onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
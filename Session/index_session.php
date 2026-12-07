<?php
session_start(); 
// Nếu chưa có mảng thì tạo mảng rỗng
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
// THÊM
if (isset($_POST['btnAdd'])) {
    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];

    array_push($_SESSION['products'], ['name' => $productName, 'price' => $productPrice]);
}
// SỬA
if (isset($_POST['btnUpdate'])) {
    $vitri = $_POST['vitri']; // vị trí sản phẩm cần sửa

    $_SESSION['products'][$vitri]['name'] = $_POST['productName'];
    $_SESSION['products'][$vitri]['price'] = $_POST['productPrice'];

    header("Location: index_session.php");
    exit;
}
// XÓA
if (isset($_GET['delete'])) {
    $vitri = $_GET['delete']; // vị trí sản phẩm cần xóa

    array_splice($_SESSION['products'], $vitri, 1);

    header("Location: index_session.php");
    exit;
}
// Biến cho form (mặc định là thêm mới nên để trống)
$name = "";
$price = "";
$vitri = "";
$dangSua = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>
    <form action="index_session.php" method="post">
        <input type="hidden" name="vitri" value="<?php echo $vitri; ?>">

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" value="<?php echo $name; ?>" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" value="<?php echo $price; ?>" required>

        <?php if ($dangSua) { ?>
            <button type="submit" name="btnUpdate">Cập nhật</button>
            <a href="index_session.php">Hủy</a>
        <?php } else { ?>
            <button type="submit" name="btnAdd">Thêm sản phẩm</button>
        <?php } ?>
    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm: </h2>
        <ul>
            <?php
                // Kiểm tra nếu phiên đã có sản phẩm
                if (count($_SESSION['products']) > 0) {
                    foreach ($_SESSION['products'] as $i => $product) {
                        echo "<li>{$product['name']} - {$product['price']} VNĐ
                              <a href='index_session.php?edit=$i'>Sửa</a>
                              <a href='index_session.php?delete=$i'>Xóa</a></li>";
                    }
                } else {
                    echo "<li>Chưa có sản phẩm nào.</li>";
                }
            ?>
        </ul>
    </div>
</body>
</html>
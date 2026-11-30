
<?php
    // Khởi tạo biến
    $hk1 = "";
    $hk2 = "";
    $nam = "";
    $dtb = "";
    $xeploai = "";
    $error = "";

    // Kiểm tra form được gửi bằng POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Nhận dữ liệu
        $hk1 = trim($_POST["hk1"] ?? "");
        $hk2 = trim($_POST["hk2"] ?? "");
        $nam = $_POST["nam"] ?? "";

        // Validate điểm học kỳ 1
        if ($hk1 == "") {
            $error = "Vui lòng nhập điểm học kỳ 1!";
        }
        else if (!is_numeric($hk1)) {
            $error = "Điểm học kỳ 1 phải là số!";
        }
        else if ($hk1 < 0 || $hk1 > 10) {
            $error = "Điểm học kỳ 1 phải từ 0 đến 10!";
        }

        // Validate điểm học kỳ 2
        else if ($hk2 == "") {
            $error = "Vui lòng nhập điểm học kỳ 2!";
        }
        else if (!is_numeric($hk2)) {
            $error = "Điểm học kỳ 2 phải là số!";
        }
        else if ($hk2 < 0 || $hk2 > 10) {
            $error = "Điểm học kỳ 2 phải từ 0 đến 10!";
        }

        // Validate năm học
        else if (!in_array($nam, ["1", "2"], true)) {
            $error = "Vui lòng chọn năm học hợp lệ!";
        }

        // Nếu dữ liệu hợp lệ
        else {

            // Tính điểm trung bình
            if ($nam == "1") {
                $dtb = ($hk1 + $hk2) / 2;
            }
            else {
                $dtb = ($hk1 + $hk2 * 2) / 3;
            }

            // Xếp loại
            if ($dtb >= 9) {
                $xeploai = "Học sinh Xuất sắc";
            }
            else if ($dtb >= 8) {
                $xeploai = "Học sinh Giỏi";
            }
            else if ($dtb >= 7) {
                $xeploai = "Học sinh Khá";
            }
            else if ($dtb >= 5) {
                $xeploai = "Học sinh Trung bình";
            }
            else {
                $xeploai = "Học sinh Kém";
            }

            // Làm tròn 2 chữ số thập phân
            $dtb = round($dtb, 2);
        }
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm</title>
</head>
<body>

    <h2>Bảng Điểm</h2>

    <form method="post" action="">

        Học kỳ 1:
        <input type="number" name="hk1"
        value="<?php echo htmlspecialchars($hk1); ?>">
        <br>

        Học kỳ 2:
        <input type="number" name="hk2"
        value="<?php echo htmlspecialchars($hk2); ?>">
        <br>

        Năm:
        <select name="nam">
            <option value="1"
            <?php if ($nam == "1") echo "selected"; ?>>
                1
            </option>

            <option value="2"
            <?php if ($nam == "2") echo "selected"; ?>>
                2
            </option>
        </select>
        <br>

        Điểm trung bình:
        <input type="text" value="<?php echo $dtb; ?>" readonly>
        <br>

        <?php
            if ($error != "") {
                echo "<p style='color:red;'>$error</p>";
            }
            else {
                echo "<p>$xeploai</p>";
            }
        ?>

        <button type="submit">OK</button>
        <button type="reset">Cancel</button>

    </form>

</body>
</html>

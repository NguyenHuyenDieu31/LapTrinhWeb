<?php
$students = [
    [
        "name" => "Dương Phi Vân An",
        "class" => "CNTTD2025_N1",
        "a11" => 8.5,
        "a12" => 8.0,
        "a2" => 9.0
    ],
    [
        "name" => "Nguyễn Huyền Diệu",
        "class" => "CNTTD2025_N1",
        "a11" => 7.0,
        "a12" => 6.5,
        "a2" => 7.5
    ],
    [
        "name" => "Trần Thị Triệu Vy",
        "class" => "CNTTD2025_N1",
        "a11" => 5.5,
        "a12" => 6.0,
        "a2" => 5.0
    ],
    [
        "name" => "Tống Mai Linh",
        "class" => "CNTTD2025_N1",
        "a11" => 9.0,
        "a12" => 8.5,
        "a2" => 8.5
    ],
    [
        "name" => "Hoàng Quốc Đạt",
        "class" => "CNTTD2025_N1",
        "a11" => 4.0,
        "a12" => 4.5,
        "a2" => 4.0
    ]
];

function tinhDiemTongKet($a11, $a12, $a2) {
    $diem = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($diem, 2);
}

function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Chưa đạt";
    }
}

$loi = "";
$ketQua = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ten = trim($_POST["ten"] ?? "");
    $a11 = trim($_POST["a11"] ?? "");
    $a12 = trim($_POST["a12"] ?? "");
    $a2  = trim($_POST["a2"] ?? "");

    if ($ten === "") {
        $loi = "Bạn chưa nhập tên sinh viên.";
    } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2)) {
        $loi = "Điểm phải là số.";
    } elseif ($a11 < 0 || $a11 > 10 || $a12 < 0 || $a12 > 10 || $a2 < 0 || $a2 > 10) {
        $loi = "Điểm phải nằm trong khoảng 0 đến 10.";
    } else {
        $diemTK = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $loai = phanLoai($diemTK);
        $ketQua = "Tên: <b>" . htmlspecialchars($ten) . "</b> | Điểm tổng kết: <b>$diemTK</b> | Phân loại: <b>$loai</b>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - PHP Cơ bản</title>
</head>
<body>

    <h3>Danh sách 5 sinh viên</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Tên</th>
            <th>Lớp</th>
            <th>Điểm A11</th>
            <th>Điểm A12</th>
            <th>Điểm A2</th>
            <th>Điểm tổng kết</th>
            <th>Phân loại</th>
        </tr>
        <?php foreach ($students as $sv): ?>
            <?php
                $diemSV = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]);
                $loaiSV = phanLoai($diemSV);
            ?>
            <tr>
                <td><?= htmlspecialchars($sv["name"]) ?></td>
                <td><?= htmlspecialchars($sv["class"]) ?></td>
                <td><?= $sv["a11"] ?></td>
                <td><?= $sv["a12"] ?></td>
                <td><?= $sv["a2"] ?></td>
                <td><?= $diemSV ?></td>
                <td><?= $loaiSV ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Nhập thông tin sinh viên</h3>
    <form method="POST">
        Tên: <input type="text" name="ten" value="<?= htmlspecialchars($ten ?? "") ?>"><br><br>
        Điểm A11: <input type="text" name="a11" value="<?= htmlspecialchars($a11 ?? "") ?>"><br><br>
        Điểm A12: <input type="text" name="a12" value="<?= htmlspecialchars($a12 ?? "") ?>"><br><br>
        Điểm A2: <input type="text" name="a2" value="<?= htmlspecialchars($a2 ?? "") ?>"><br><br>
        <button type="submit">Xem kết quả</button>
    </form>

    <?php
    if ($loi !== "") {
        echo "<p style='color:red;'>$loi</p>";
    }
    if ($ketQua !== "") {
        echo "<p style='color:green;'>$ketQua</p>";
    }
    ?>

</body>
</html>
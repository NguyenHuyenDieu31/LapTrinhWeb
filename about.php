<?php
$hoTen = "Nguyễn Huyền Diệu";
$github = "NguyenHuyenDieu31";
$monHoc = "Lập trình web";
$chuDe = "Chủ đề 2 (Nhóm 6): Hệ thống quản lý thư viện mini";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân - <?php echo $monHoc; ?></title>
</head>
<body>
    <h1>Giới thiệu bản thân</h1>
    <ul>
        <li><strong>Họ và tên:</strong> <?php echo $hoTen; ?></li>
        <li><strong>Tài khoản GitHub:</strong> <?php echo $github; ?></li>
        <li><strong>Môn học:</strong> <?php echo $monHoc; ?></li>
        <li><strong>Chủ đề / Nhóm:</strong> <?php echo $chuDe; ?></li>
        <li><strong>Giới thiệu:</strong> Sinh viên ngành Công nghệ thông tin, đang hoàn thiện bài tập cá nhân gồm các thư mục từ buoi1 đến buoi9 và trang giới thiệu about.php. Hiện tham gia phát triển <?php echo $chuDe; ?>.</li>
    </ul>
</body>
</html>

<?php
$hoTen = '';
$email = '';
$chuDe = '';
$noiDung = '';
$errors = [];
$submittedData = null;

$danhSachChuDe = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn khóa học',
    'Góp ý hệ thống',
    'Khác',
];

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $chuDe = trim($_POST['chu_de'] ?? '');
    $noiDung = trim($_POST['noi_dung'] ?? '');

    if ($hoTen === '') {
        $errors['ho_ten'] = 'Họ tên không được để trống.';
    }

    if ($email === '') {
        $errors['email'] = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    if ($chuDe !== '' && !in_array($chuDe, $danhSachChuDe, true)) {
        $errors['chu_de'] = 'Chủ đề không hợp lệ.';
    }

    if ($noiDung === '') {
        $errors['noi_dung'] = 'Nội dung không được để trống.';
    } elseif (mb_strlen($noiDung, 'UTF-8') < 10 || mb_strlen($noiDung, 'UTF-8') > 500) {
        $errors['noi_dung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    $avatarPath = '';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $errors['avatar'] = 'Tải ảnh đại diện thất bại.';
        } else {
            $maxSize = 2 * 1024 * 1024;
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['avatar']['tmp_name']);
            finfo_close($finfo);

            if ($_FILES['avatar']['size'] > $maxSize) {
                $errors['avatar'] = 'Ảnh đại diện tối đa 2MB.';
            } elseif (!isset($allowedTypes[$mime])) {
                $errors['avatar'] = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
            } else {
                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileName = 'avatar_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mime];
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . '/' . $fileName)) {
                    $avatarPath = 'uploads/' . $fileName;
                } else {
                    $errors['avatar'] = 'Không thể lưu ảnh đại diện.';
                }
            }
        }
    }

    if (empty($errors)) {
        $submittedData = [
            'ho_ten'  => $hoTen,
            'email'   => $email,
            'chu_de'  => $chuDe !== '' ? $chuDe : 'Không chọn',
            'noi_dung'=> $noiDung,
            'avatar'  => $avatarPath,
        ];

        // Xóa dữ liệu trên form sau khi gửi thành công để user nhập mới
        $hoTen = '';
        $email = '';
        $chuDe = '';
        $noiDung = '';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3.8 - Form liên hệ</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 32px; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        h2 { margin: 0 0 6px; text-align: center; }
        .sub { text-align: center; color: #666; font-size: 14px; margin-bottom: 22px; }
        .group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="email"], select, textarea {
            width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;
        }
        textarea { min-height: 110px; resize: vertical; }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        .hint { color: #64748b; font-size: 12px; margin-top: 5px; }
        .success { background: #dcfce7; color: #166534; padding: 12px 14px; border-radius: 6px; margin-bottom: 18px; }
        .preview { margin-top: 10px; }
        .preview img { max-width: 120px; border-radius: 8px; border: 1px solid #cbd5e1; }
        button { width: 100%; padding: 12px; background: #2563eb; color: #fff; border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
<div class="card">
    <h2>Liên hệ</h2>
    <div class="sub">Vui lòng nhập đầy đủ thông tin bên dưới.</div>

    <?php if ($submittedData !== null): ?>
        <div class="success">
            <strong>Gửi liên hệ thành công!</strong><br>
            Họ tên: <?= e($submittedData['ho_ten']) ?><br>
            Email: <?= e($submittedData['email']) ?><br>
            Chủ đề: <?= e($submittedData['chu_de']) ?><br>
            Nội dung: <?= nl2br(e($submittedData['noi_dung'])) ?>
            <?php if ($submittedData['avatar'] !== ''): ?>
                <div class="preview"><img src="<?= e($submittedData['avatar']) ?>" alt="Ảnh đại diện"></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <div class="group">
            <label for="ho_ten">Họ tên</label>
            <input type="text" id="ho_ten" name="ho_ten" value="<?= e($hoTen) ?>">
            <?php if (isset($errors['ho_ten'])): ?><div class="error"><?= e($errors['ho_ten']) ?></div><?php endif; ?>
        </div>

        <div class="group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>">
            <?php if (isset($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>

        <div class="group">
            <label for="chu_de">Chủ đề</label>
            <select id="chu_de" name="chu_de">
                <option value="" <?= $chuDe === '' ? 'selected' : '' ?>>-- Chọn chủ đề --</option>
                <?php foreach ($danhSachChuDe as $item): ?>
                    <option value="<?= e($item) ?>" <?= $chuDe === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['chu_de'])): ?><div class="error"><?= e($errors['chu_de']) ?></div><?php endif; ?>
        </div>

        <div class="group">
            <label for="noi_dung">Nội dung</label>
            <textarea id="noi_dung" name="noi_dung"><?= e($noiDung) ?></textarea>
            <div class="hint">Nội dung phải từ 10 đến 500 ký tự.</div>
            <?php if (isset($errors['noi_dung'])): ?><div class="error"><?= e($errors['noi_dung']) ?></div><?php endif; ?>
        </div>

        <div class="group">
            <label for="avatar">Ảnh đại diện</label>
            <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp">
            <?php if (isset($errors['avatar'])): ?><div class="error"><?= e($errors['avatar']) ?></div><?php endif; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>
</body>
</html>
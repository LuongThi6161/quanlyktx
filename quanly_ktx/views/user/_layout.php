<?php
function user_header($title, $active = "") {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?> - Ký túc xá</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">S</span>
            <span>Sinh viên</span>
        </div>
        <nav>
            <a class="nav-item <?= $active === "profile" ? "active" : "" ?>" href="profile.php">Hồ sơ</a>
            <a class="nav-item <?= $active === "room" ? "active" : "" ?>" href="my-room.php">Phòng của tôi</a>
            <a class="nav-item <?= $active === "billing" ? "active" : "" ?>" href="billing.php">Điện nước</a>
            <a class="nav-item" href="../../index.php">Trang chủ</a>
            <a class="nav-item" href="logout.php">Đăng xuất</a>
        </nav>
    </aside>
    <main class="main-content">
<?php
}

function user_footer() {
?>
    </main>
</div>
</body>
</html>
<?php
}
?>

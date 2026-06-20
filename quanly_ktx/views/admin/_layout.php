<?php
function admin_header($title, $active = "") {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?> - Quản lý KTX</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">K</span>
            <span>QL KTX</span>
        </div>
        <nav>
            <a class="nav-item <?= $active === "dashboard" ? "active" : "" ?>" href="dashboard.php">Tổng quan</a>
            <a class="nav-item <?= $active === "sinhvien" ? "active" : "" ?>" href="sinhvien.php">Sinh viên</a>
            <a class="nav-item <?= $active === "phong" ? "active" : "" ?>" href="phong.php">Phòng ở</a>
            <a class="nav-item <?= $active === "diennuoc" ? "active" : "" ?>" href="dien-nuoc.php">Điện nước</a>
            <a class="nav-item <?= $active === "vipham" ? "active" : "" ?>" href="vi-pham.php">Vi phạm</a>
            <a class="nav-item" href="../../index.php">Trang chủ</a>
            <a class="nav-item" href="logout.php">Đăng xuất</a>
        </nav>
    </aside>
    <main class="main-content">
<?php
}

function admin_footer() {
?>
    </main>
</div>
</body>
</html>
<?php
}
?>

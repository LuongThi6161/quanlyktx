<?php
header("Content-Type: text/html; charset=utf-8");
include "config/database.php";

$total_sv = count_table($conn, "sinhvien");
$total_phong = count_table($conn, "phong");
$total_diennuoc = count_table($conn, "diennuoc");
$total_vipham = count_table($conn, "vipham");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống quản lý ký túc xá</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span class="brand-mark">K</span><span>Quản lý KTX</span></a>
        <nav class="site-nav">
            <a href="#tongquan">Tổng quan</a>
            <a href="#chucnang">Chức năng</a>
            <a class="btn btn-primary" href="login.php">Đăng nhập</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-inner">
            <span class="eyebrow">Ký túc xá sinh viên</span>
            <h1>Hệ thống quản lý ký túc xá</h1>
            <p>Theo dõi sinh viên, phòng ở, điện nước và vi phạm trong một giao diện rõ ràng, dễ thao tác và phù hợp với mô hình thư mục của dự án mẫu.</p>
            <div class="actions">
                <a class="btn btn-primary" href="login.php?tab=admin">Vào trang quản trị</a>
                <a class="btn btn-light" href="login.php?tab=student">Cổng sinh viên</a>
            </div>
        </div>
    </section>

    <section id="tongquan" class="section">
        <h2 class="section-title">Tổng quan nhanh</h2>
        <div class="stats">
            <div class="stat-card"><div class="label">Sinh viên</div><div class="value"><?= $total_sv ?></div></div>
            <div class="stat-card" style="border-left-color:var(--teal)"><div class="label">Phòng ở</div><div class="value"><?= $total_phong ?></div></div>
            <div class="stat-card" style="border-left-color:var(--amber)"><div class="label">Bản ghi điện nước</div><div class="value"><?= $total_diennuoc ?></div></div>
            <div class="stat-card" style="border-left-color:var(--red)"><div class="label">Vi phạm</div><div class="value"><?= $total_vipham ?></div></div>
        </div>
    </section>

    <section id="chucnang" class="section" style="padding-top:0">
        <h2 class="section-title">Chức năng chính</h2>
        <div class="card-grid">
            <article class="card">
                <h3>Quản lý sinh viên</h3>
                <p>Lưu hồ sơ, mã sinh viên, lớp, khoa, liên hệ và phòng đang ở.</p>
            </article>
            <article class="card">
                <h3>Quản lý phòng</h3>
                <p>Theo dõi mã phòng, tên phòng, loại phòng và danh sách liên quan.</p>
            </article>
            <article class="card">
                <h3>Điện nước</h3>
                <p>Ghi chỉ số theo tháng để tiện đối soát và tra cứu.</p>
            </article>
            <article class="card">
                <h3>Vi phạm</h3>
                <p>Quản lý nội dung vi phạm, ngày ghi nhận và hình thức xử lý.</p>
            </article>
        </div>
    </section>
</body>
</html>

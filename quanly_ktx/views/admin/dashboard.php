<?php
include "../../config/database.php";
require_admin();
include "_layout.php";

$total_sv = count_table($conn, "sinhvien");
$total_phong = count_table($conn, "phong");
$total_diennuoc = count_table($conn, "diennuoc");
$total_vipham = count_table($conn, "vipham");

$recent_students = table_exists($conn, "sinhvien")
    ? mysqli_query($conn, "SELECT * FROM sinhvien ORDER BY id DESC LIMIT 5")
    : false;

admin_header("Tổng quan", "dashboard");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Tổng quan hệ thống</h1>
        <p class="page-sub">Xin chào <?= h($_SESSION["admin_user"] ?? "Admin") ?>, đây là số liệu mới nhất trong hệ thống KTX.</p>
    </div>
    <a class="btn btn-primary" href="sinhvien.php">Thêm sinh viên</a>
</div>

<div class="stats">
    <a class="stat-card" href="sinhvien.php">
        <div class="label">Tổng sinh viên</div>
        <div class="value"><?= $total_sv ?></div>
    </a>
    <a class="stat-card" style="border-left-color:var(--teal)" href="phong.php">
        <div class="label">Tổng phòng</div>
        <div class="value"><?= $total_phong ?></div>
    </a>
    <a class="stat-card" style="border-left-color:var(--amber)" href="dien-nuoc.php">
        <div class="label">Bản ghi điện nước</div>
        <div class="value"><?= $total_diennuoc ?></div>
    </a>
    <a class="stat-card" style="border-left-color:var(--red)" href="vi-pham.php">
        <div class="label">Vi phạm</div>
        <div class="value"><?= $total_vipham ?></div>
    </a>
</div>

<div class="card-grid">
    <section class="panel" style="grid-column:span 2">
        <div class="panel-body">
            <h2 class="section-title" style="margin-bottom:8px">Sinh viên mới cập nhật</h2>
            <p class="muted" style="margin-top:0">Danh sách 5 hồ sơ mới nhất trong bảng sinh viên.</p>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Lớp</th>
                        <th>Phòng</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recent_students && mysqli_num_rows($recent_students) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($recent_students)): ?>
                    <tr>
                        <td><span class="badge"><?= h($row["masv"] ?? "") ?></span></td>
                        <td><?= h($row["hoten"] ?? "") ?></td>
                        <td><?= h($row["lop"] ?? "") ?></td>
                        <td><?= h($row["maphong"] ?? "") ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4"><div class="empty">Chưa có dữ liệu sinh viên.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card">
        <h3>Gợi ý vận hành</h3>
        <p>Nhập phòng trước, sau đó thêm sinh viên theo mã phòng. Điện nước nên ghi theo định dạng tháng như 2026-06 để dễ lọc.</p>
    </aside>
</div>
<?php admin_footer(); ?>

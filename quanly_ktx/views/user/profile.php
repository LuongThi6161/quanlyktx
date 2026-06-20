<?php
include "../../config/database.php";
require_student();
include "_layout.php";

$masv = mysqli_real_escape_string($conn, $_SESSION["student_masv"] ?? "");
$result = mysqli_query($conn, "SELECT * FROM sinhvien WHERE masv='$masv' LIMIT 1");
$student = $result ? mysqli_fetch_assoc($result) : null;

user_header("Hồ sơ sinh viên", "profile");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Hồ sơ sinh viên</h1>
        <p class="page-sub">Thông tin cá nhân đang lưu trong hệ thống ký túc xá.</p>
    </div>
</div>

<?php if ($student): ?>
<section class="panel">
    <div class="panel-body">
        <div class="stats" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:0">
            <div class="stat-card"><div class="label">Mã sinh viên</div><div class="value" style="font-size:1.4rem"><?= h($student["masv"] ?? "") ?></div></div>
            <div class="stat-card" style="border-left-color:var(--teal)"><div class="label">Phòng</div><div class="value" style="font-size:1.4rem"><?= h($student["maphong"] ?? "") ?></div></div>
            <div class="stat-card" style="border-left-color:var(--amber)"><div class="label">Lớp</div><div class="value" style="font-size:1.4rem"><?= h($student["lop"] ?? "") ?></div></div>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <tbody>
                <tr><th>Họ tên</th><td><?= h($student["hoten"] ?? "") ?></td></tr>
                <tr><th>Khoa</th><td><?= h($student["khoa"] ?? "") ?></td></tr>
                <tr><th>Số điện thoại</th><td><?= h($student["sodienthoai"] ?? "") ?></td></tr>
                <tr><th>Email</th><td><?= h($student["email"] ?? "") ?></td></tr>
            </tbody>
        </table>
    </div>
</section>
<?php else: ?>
<div class="alert error">Không tìm thấy hồ sơ sinh viên.</div>
<?php endif; ?>
<?php user_footer(); ?>

<?php
include "../../config/database.php";
require_student();
include "_layout.php";

$masv = mysqli_real_escape_string($conn, $_SESSION["student_masv"] ?? "");
$student_result = mysqli_query($conn, "SELECT * FROM sinhvien WHERE masv='$masv' LIMIT 1");
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;
$room = null;

if ($student && !empty($student["maphong"])) {
    $maphong = mysqli_real_escape_string($conn, $student["maphong"]);
    $room_result = mysqli_query($conn, "SELECT * FROM phong WHERE maphong='$maphong' LIMIT 1");
    $room = $room_result ? mysqli_fetch_assoc($room_result) : null;
}

user_header("Phòng của tôi", "room");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Phòng của tôi</h1>
        <p class="page-sub">Thông tin phòng ở được liên kết từ hồ sơ sinh viên.</p>
    </div>
</div>

<section class="panel">
    <?php if ($student): ?>
    <div class="panel-body">
        <div class="stats" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:0">
            <div class="stat-card"><div class="label">Mã phòng</div><div class="value" style="font-size:1.4rem"><?= h($student["maphong"] ?? "") ?></div></div>
            <div class="stat-card" style="border-left-color:var(--teal)"><div class="label">Tên phòng</div><div class="value" style="font-size:1.4rem"><?= h($room["tenphong"] ?? "Chưa cập nhật") ?></div></div>
            <div class="stat-card" style="border-left-color:var(--amber)"><div class="label">Loại phòng</div><div class="value" style="font-size:1.4rem"><?= h($room["loaiphong"] ?? "Chưa cập nhật") ?></div></div>
        </div>
    </div>
    <?php else: ?>
    <div class="empty">Không tìm thấy thông tin phòng.</div>
    <?php endif; ?>
</section>
<?php user_footer(); ?>

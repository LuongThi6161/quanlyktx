<?php
include "../../config/database.php";
require_student();
include "_layout.php";

$masv = mysqli_real_escape_string($conn, $_SESSION["student_masv"] ?? "");
$student_result = mysqli_query($conn, "SELECT * FROM sinhvien WHERE masv='$masv' LIMIT 1");
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;
$records = false;

if ($student && !empty($student["maphong"])) {
    $maphong = mysqli_real_escape_string($conn, $student["maphong"]);
    $records = mysqli_query($conn, "SELECT * FROM diennuoc WHERE maphong='$maphong' ORDER BY id DESC");
}

user_header("Điện nước", "billing");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Điện nước</h1>
        <p class="page-sub">Lịch sử chỉ số điện nước của phòng <?= h($student["maphong"] ?? "") ?>.</p>
    </div>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tháng</th><th>Chỉ số điện</th><th>Chỉ số nước</th><th>Mã phòng</th></tr></thead>
            <tbody>
            <?php if ($records && mysqli_num_rows($records) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><?= h($row["thang"] ?? "") ?></td>
                    <td><?= h($row["chisodien"] ?? 0) ?></td>
                    <td><?= h($row["chisonuoc"] ?? 0) ?></td>
                    <td><span class="badge"><?= h($row["maphong"] ?? "") ?></span></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4"><div class="empty">Chưa có dữ liệu điện nước cho phòng của bạn.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php user_footer(); ?>

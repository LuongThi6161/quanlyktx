<?php
include "../../config/database.php";
require_admin();
include "_layout.php";

$message = "";
$edit = null;

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM sinhvien WHERE id=$id");
    go("sinhvien.php?msg=deleted");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $masv = mysqli_real_escape_string($conn, trim($_POST["masv"] ?? ""));
    $hoten = mysqli_real_escape_string($conn, trim($_POST["hoten"] ?? ""));
    $lop = mysqli_real_escape_string($conn, trim($_POST["lop"] ?? ""));
    $khoa = mysqli_real_escape_string($conn, trim($_POST["khoa"] ?? ""));
    $sodienthoai = mysqli_real_escape_string($conn, trim($_POST["sodienthoai"] ?? ""));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"] ?? ""));
    $maphong = mysqli_real_escape_string($conn, trim($_POST["maphong"] ?? ""));

    if ($id > 0) {
        $sql = "UPDATE sinhvien SET masv='$masv', hoten='$hoten', lop='$lop', khoa='$khoa', sodienthoai='$sodienthoai', email='$email', maphong='$maphong' WHERE id=$id";
        mysqli_query($conn, $sql);
        go("sinhvien.php?msg=updated");
    } else {
        $sql = "INSERT INTO sinhvien (masv, hoten, lop, khoa, sodienthoai, email, maphong) VALUES ('$masv', '$hoten', '$lop', '$khoa', '$sodienthoai', '$email', '$maphong')";
        mysqli_query($conn, $sql);
        go("sinhvien.php?msg=created");
    }
}

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM sinhvien WHERE id=$id");
    $edit = $result ? mysqli_fetch_assoc($result) : null;
}

$search = trim($_GET["search"] ?? "");
$where = "";
if ($search !== "") {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE hoten LIKE '%$s%' OR masv LIKE '%$s%' OR lop LIKE '%$s%' OR maphong LIKE '%$s%'";
}
$students = table_exists($conn, "sinhvien") ? safe_query($conn, "SELECT * FROM sinhvien $where ORDER BY id DESC") : false;

if (isset($_GET["msg"])) {
    $message = [
        "created" => "Đã thêm sinh viên.",
        "updated" => "Đã cập nhật sinh viên.",
        "deleted" => "Đã xóa sinh viên."
    ][$_GET["msg"]] ?? "";
}

admin_header("Quản lý sinh viên", "sinhvien");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Quản lý sinh viên</h1>
        <p class="page-sub">Thêm, sửa, xóa và tìm kiếm hồ sơ sinh viên trong ký túc xá.</p>
    </div>
</div>

<?php if ($message): ?><div class="alert success"><?= h($message) ?></div><?php endif; ?>

<section class="panel" style="margin-bottom:20px">
    <div class="panel-body">
        <h2 class="section-title" style="font-size:1.25rem"><?= $edit ? "Sửa sinh viên" : "Thêm sinh viên" ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= h($edit["id"] ?? 0) ?>">
            <div class="two-col">
                <div class="field"><label>Mã sinh viên</label><input name="masv" value="<?= h($edit["masv"] ?? "") ?>" required></div>
                <div class="field"><label>Họ tên</label><input name="hoten" value="<?= h($edit["hoten"] ?? "") ?>" required></div>
                <div class="field"><label>Lớp</label><input name="lop" value="<?= h($edit["lop"] ?? "") ?>"></div>
                <div class="field"><label>Khoa</label><input name="khoa" value="<?= h($edit["khoa"] ?? "") ?>"></div>
                <div class="field"><label>Số điện thoại</label><input name="sodienthoai" value="<?= h($edit["sodienthoai"] ?? "") ?>"></div>
                <div class="field"><label>Email</label><input type="email" name="email" value="<?= h($edit["email"] ?? "") ?>"></div>
                <div class="field"><label>Mã phòng</label><input name="maphong" value="<?= h($edit["maphong"] ?? "") ?>" required></div>
            </div>
            <div class="actions">
                <button class="btn btn-primary" type="submit"><?= $edit ? "Lưu thay đổi" : "Thêm sinh viên" ?></button>
                <?php if ($edit): ?><a class="btn btn-secondary" href="sinhvien.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </div>
</section>

<div class="toolbar">
    <form class="actions" method="get">
        <input class="search" name="search" placeholder="Tìm tên, mã SV, lớp, phòng..." value="<?= h($search) ?>">
        <button class="btn btn-secondary" type="submit">Tìm kiếm</button>
        <?php if ($search): ?><a class="btn btn-secondary" href="sinhvien.php">Xóa lọc</a><?php endif; ?>
    </form>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Lớp</th>
                    <th>Khoa</th>
                    <th>Liên hệ</th>
                    <th>Phòng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($students && mysqli_num_rows($students) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($students)): ?>
                <tr>
                    <td><span class="badge"><?= h($row["masv"] ?? "") ?></span></td>
                    <td><?= h($row["hoten"] ?? "") ?></td>
                    <td><?= h($row["lop"] ?? "") ?></td>
                    <td><?= h($row["khoa"] ?? "") ?></td>
                    <td><div><?= h($row["sodienthoai"] ?? "") ?></div><div class="muted"><?= h($row["email"] ?? "") ?></div></td>
                    <td><?= h($row["maphong"] ?? "") ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="btn btn-warning" href="?edit=<?= (int)$row["id"] ?>">Sửa</a>
                            <a class="btn btn-danger" href="?delete=<?= (int)$row["id"] ?>" onclick="return confirm('Xóa sinh viên này?')">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7"><div class="empty">Không có sinh viên phù hợp.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>

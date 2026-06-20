<?php
include "../../config/database.php";
require_admin();
include "_layout.php";

$edit = null;
$message = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM vipham WHERE id=$id");
    go("vi-pham.php?msg=deleted");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $masv = mysqli_real_escape_string($conn, trim($_POST["masv"] ?? ""));
    $noidung = mysqli_real_escape_string($conn, trim($_POST["noidungvipham"] ?? ""));
    $ngay = mysqli_real_escape_string($conn, trim($_POST["ngayvipham"] ?? ""));
    $hinhthuc = mysqli_real_escape_string($conn, trim($_POST["hinhthucphat"] ?? ""));

    if ($id > 0) {
        mysqli_query($conn, "UPDATE vipham SET masv='$masv', noidungvipham='$noidung', ngayvipham='$ngay', hinhthucphat='$hinhthuc' WHERE id=$id");
        go("vi-pham.php?msg=updated");
    }
    mysqli_query($conn, "INSERT INTO vipham (masv, noidungvipham, ngayvipham, hinhthucphat) VALUES ('$masv', '$noidung', '$ngay', '$hinhthuc')");
    go("vi-pham.php?msg=created");
}

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM vipham WHERE id=$id");
    $edit = $result ? mysqli_fetch_assoc($result) : null;
}

$records = table_exists($conn, "vipham") ? safe_query($conn, "SELECT * FROM vipham ORDER BY id DESC") : false;
if (isset($_GET["msg"])) {
    $message = ["created" => "Đã thêm vi phạm.", "updated" => "Đã cập nhật vi phạm.", "deleted" => "Đã xóa vi phạm."][$_GET["msg"]] ?? "";
}

admin_header("Quản lý vi phạm", "vipham");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Quản lý vi phạm</h1>
        <p class="page-sub">Ghi nhận nội dung vi phạm và hình thức xử lý của sinh viên.</p>
    </div>
</div>
<?php if ($message): ?><div class="alert success"><?= h($message) ?></div><?php endif; ?>

<section class="panel" style="margin-bottom:20px">
    <div class="panel-body">
        <h2 class="section-title" style="font-size:1.25rem"><?= $edit ? "Sửa vi phạm" : "Thêm vi phạm" ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= h($edit["id"] ?? 0) ?>">
            <div class="two-col">
                <div class="field"><label>Mã sinh viên</label><input name="masv" value="<?= h($edit["masv"] ?? "") ?>" required></div>
                <div class="field"><label>Ngày vi phạm</label><input type="date" name="ngayvipham" value="<?= h($edit["ngayvipham"] ?? "") ?>" required></div>
            </div>
            <div class="field"><label>Nội dung vi phạm</label><textarea name="noidungvipham" required><?= h($edit["noidungvipham"] ?? "") ?></textarea></div>
            <div class="field"><label>Hình thức phạt</label><input name="hinhthucphat" value="<?= h($edit["hinhthucphat"] ?? "") ?>"></div>
            <div class="actions">
                <button class="btn btn-primary" type="submit"><?= $edit ? "Lưu thay đổi" : "Thêm vi phạm" ?></button>
                <?php if ($edit): ?><a class="btn btn-secondary" href="vi-pham.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mã SV</th><th>Nội dung</th><th>Ngày</th><th>Hình thức phạt</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php if ($records && mysqli_num_rows($records) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><span class="badge"><?= h($row["masv"] ?? "") ?></span></td>
                    <td><?= h($row["noidungvipham"] ?? "") ?></td>
                    <td><?= h($row["ngayvipham"] ?? "") ?></td>
                    <td><?= h($row["hinhthucphat"] ?? "") ?></td>
                    <td><div class="row-actions"><a class="btn btn-warning" href="?edit=<?= (int)$row["id"] ?>">Sửa</a><a class="btn btn-danger" href="?delete=<?= (int)$row["id"] ?>" onclick="return confirm('Xóa vi phạm này?')">Xóa</a></div></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5"><div class="empty">Chưa có dữ liệu vi phạm.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>

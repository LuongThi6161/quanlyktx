<?php
include "../../config/database.php";
require_admin();
include "_layout.php";

$edit = null;
$message = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM diennuoc WHERE id=$id");
    go("dien-nuoc.php?msg=deleted");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $maphong = mysqli_real_escape_string($conn, trim($_POST["maphong"] ?? ""));
    $chisodien = (int)($_POST["chisodien"] ?? 0);
    $chisonuoc = (int)($_POST["chisonuoc"] ?? 0);
    $thang = mysqli_real_escape_string($conn, trim($_POST["thang"] ?? ""));

    if ($id > 0) {
        mysqli_query($conn, "UPDATE diennuoc SET maphong='$maphong', chisodien=$chisodien, chisonuoc=$chisonuoc, thang='$thang' WHERE id=$id");
        go("dien-nuoc.php?msg=updated");
    }
    mysqli_query($conn, "INSERT INTO diennuoc (maphong, chisodien, chisonuoc, thang) VALUES ('$maphong', $chisodien, $chisonuoc, '$thang')");
    go("dien-nuoc.php?msg=created");
}

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM diennuoc WHERE id=$id");
    $edit = $result ? mysqli_fetch_assoc($result) : null;
}

$records = table_exists($conn, "diennuoc") ? safe_query($conn, "SELECT * FROM diennuoc ORDER BY id DESC") : false;
if (isset($_GET["msg"])) {
    $message = ["created" => "Đã thêm chỉ số.", "updated" => "Đã cập nhật chỉ số.", "deleted" => "Đã xóa chỉ số."][$_GET["msg"]] ?? "";
}

admin_header("Quản lý điện nước", "diennuoc");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Quản lý điện nước</h1>
        <p class="page-sub">Ghi nhận chỉ số điện, nước theo từng phòng và tháng.</p>
    </div>
</div>
<?php if ($message): ?><div class="alert success"><?= h($message) ?></div><?php endif; ?>

<section class="panel" style="margin-bottom:20px">
    <div class="panel-body">
        <h2 class="section-title" style="font-size:1.25rem"><?= $edit ? "Sửa chỉ số" : "Thêm chỉ số" ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= h($edit["id"] ?? 0) ?>">
            <div class="two-col">
                <div class="field"><label>Mã phòng</label><input name="maphong" value="<?= h($edit["maphong"] ?? "") ?>" required></div>
                <div class="field"><label>Tháng</label><input name="thang" placeholder="VD: 2026-06" value="<?= h($edit["thang"] ?? "") ?>" required></div>
                <div class="field"><label>Chỉ số điện</label><input type="number" name="chisodien" min="0" value="<?= h($edit["chisodien"] ?? 0) ?>" required></div>
                <div class="field"><label>Chỉ số nước</label><input type="number" name="chisonuoc" min="0" value="<?= h($edit["chisonuoc"] ?? 0) ?>" required></div>
            </div>
            <div class="actions">
                <button class="btn btn-primary" type="submit"><?= $edit ? "Lưu thay đổi" : "Thêm chỉ số" ?></button>
                <?php if ($edit): ?><a class="btn btn-secondary" href="dien-nuoc.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Phòng</th><th>Tháng</th><th>Điện</th><th>Nước</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php if ($records && mysqli_num_rows($records) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><span class="badge"><?= h($row["maphong"] ?? "") ?></span></td>
                    <td><?= h($row["thang"] ?? "") ?></td>
                    <td><?= h($row["chisodien"] ?? 0) ?></td>
                    <td><?= h($row["chisonuoc"] ?? 0) ?></td>
                    <td><div class="row-actions"><a class="btn btn-warning" href="?edit=<?= (int)$row["id"] ?>">Sửa</a><a class="btn btn-danger" href="?delete=<?= (int)$row["id"] ?>" onclick="return confirm('Xóa bản ghi này?')">Xóa</a></div></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5"><div class="empty">Chưa có dữ liệu điện nước.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>

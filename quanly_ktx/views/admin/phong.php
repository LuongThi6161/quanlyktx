<?php
include "../../config/database.php";
require_admin();
include "_layout.php";

$edit = null;
$message = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM phong WHERE id=$id");
    go("phong.php?msg=deleted");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $maphong = mysqli_real_escape_string($conn, trim($_POST["maphong"] ?? ""));
    $tenphong = mysqli_real_escape_string($conn, trim($_POST["tenphong"] ?? ""));
    $loaiphong = mysqli_real_escape_string($conn, trim($_POST["loaiphong"] ?? ""));

    if ($id > 0) {
        mysqli_query($conn, "UPDATE phong SET maphong='$maphong', tenphong='$tenphong', loaiphong='$loaiphong' WHERE id=$id");
        go("phong.php?msg=updated");
    }
    mysqli_query($conn, "INSERT INTO phong (maphong, tenphong, loaiphong) VALUES ('$maphong', '$tenphong', '$loaiphong')");
    go("phong.php?msg=created");
}

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM phong WHERE id=$id");
    $edit = $result ? mysqli_fetch_assoc($result) : null;
}

$rooms = table_exists($conn, "phong") ? safe_query($conn, "SELECT * FROM phong ORDER BY id DESC") : false;
if (isset($_GET["msg"])) {
    $message = ["created" => "Đã thêm phòng.", "updated" => "Đã cập nhật phòng.", "deleted" => "Đã xóa phòng."][$_GET["msg"]] ?? "";
}

admin_header("Quản lý phòng", "phong");
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Quản lý phòng</h1>
        <p class="page-sub">Theo dõi mã phòng, tên phòng và loại phòng.</p>
    </div>
</div>
<?php if ($message): ?><div class="alert success"><?= h($message) ?></div><?php endif; ?>

<section class="panel" style="margin-bottom:20px">
    <div class="panel-body">
        <h2 class="section-title" style="font-size:1.25rem"><?= $edit ? "Sửa phòng" : "Thêm phòng" ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= h($edit["id"] ?? 0) ?>">
            <div class="two-col">
                <div class="field"><label>Mã phòng</label><input name="maphong" value="<?= h($edit["maphong"] ?? "") ?>" required></div>
                <div class="field"><label>Tên phòng</label><input name="tenphong" value="<?= h($edit["tenphong"] ?? "") ?>"></div>
                <div class="field"><label>Loại phòng</label><input name="loaiphong" value="<?= h($edit["loaiphong"] ?? "") ?>"></div>
            </div>
            <div class="actions">
                <button class="btn btn-primary" type="submit"><?= $edit ? "Lưu thay đổi" : "Thêm phòng" ?></button>
                <?php if ($edit): ?><a class="btn btn-secondary" href="phong.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mã phòng</th><th>Tên phòng</th><th>Loại phòng</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php if ($rooms && mysqli_num_rows($rooms) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($rooms)): ?>
                <tr>
                    <td><span class="badge"><?= h($row["maphong"] ?? "") ?></span></td>
                    <td><?= h($row["tenphong"] ?? "") ?></td>
                    <td><?= h($row["loaiphong"] ?? "") ?></td>
                    <td><div class="row-actions"><a class="btn btn-warning" href="?edit=<?= (int)$row["id"] ?>">Sửa</a><a class="btn btn-danger" href="?delete=<?= (int)$row["id"] ?>" onclick="return confirm('Xóa phòng này?')">Xóa</a></div></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4"><div class="empty">Chưa có dữ liệu phòng.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>

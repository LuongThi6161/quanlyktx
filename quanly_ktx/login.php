<?php
header("Content-Type: text/html; charset=utf-8");
include "config/database.php";

if (!empty($_SESSION["admin_login"])) {
    go("views/admin/dashboard.php");
}
if (!empty($_SESSION["student_login"])) {
    go("views/user/profile.php");
}

$active_tab = $_GET["tab"] ?? ($_POST["tab"] ?? "student");
$admin_error = "";
$student_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login_admin"])) {
    $active_tab = "admin";
    $username = trim($_POST["admin_username"] ?? "");
    $password = trim($_POST["admin_password"] ?? "");

    if ($username === "" || $password === "") {
        $admin_error = "Vui lòng nhập đầy đủ tài khoản và mật khẩu.";
    } else {
        $logged_in = false;

        if (table_exists($conn, "admin")) {
            $u = mysqli_real_escape_string($conn, $username);
            $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' LIMIT 1");
            if ($result && ($admin = mysqli_fetch_assoc($result))) {
                $stored = (string)($admin["password"] ?? "");
                $logged_in = $password === $stored || password_verify($password, $stored);
            }
        } else {
            $logged_in = $username === "admin" && $password === "123456";
        }

        if ($logged_in) {
            $_SESSION["admin_login"] = true;
            $_SESSION["admin_user"] = $username;
            go("views/admin/dashboard.php");
        }
        $admin_error = "Thông tin quản trị không đúng. Mặc định khi chưa có bảng admin: admin / 123456.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login_student"])) {
    $active_tab = "student";
    $masv = trim($_POST["student_masv"] ?? "");
    $key = trim($_POST["student_key"] ?? "");

    if ($masv === "" || $key === "") {
        $student_error = "Vui lòng nhập mã sinh viên và số điện thoại hoặc email.";
    } else {
        $m = mysqli_real_escape_string($conn, $masv);
        $k = mysqli_real_escape_string($conn, $key);
        $result = mysqli_query($conn, "SELECT * FROM sinhvien WHERE masv='$m' AND (sodienthoai='$k' OR email='$k') LIMIT 1");

        if ($result && ($student = mysqli_fetch_assoc($result))) {
            $_SESSION["student_login"] = true;
            $_SESSION["student_masv"] = $student["masv"];
            $_SESSION["student_name"] = $student["hoten"];
            go("views/user/profile.php");
        }
        $student_error = "Không tìm thấy sinh viên khớp với thông tin đã nhập.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản lý KTX</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <section class="auth-visual">
        <div>
            <h1>Quản lý ký túc xá gọn hơn, dễ nhìn hơn.</h1>
            <p>Đăng nhập bằng tài khoản quản trị để quản lý dữ liệu, hoặc bằng mã sinh viên để tra cứu thông tin cá nhân.</p>
        </div>
    </section>

    <section class="auth-panel">
        <a class="brand" href="index.php"><span class="brand-mark">K</span><span>QL KTX</span></a>
        <div class="tabs" style="margin-top:32px">
            <a class="tab <?= $active_tab === "student" ? "active" : "" ?>" href="?tab=student">Sinh viên</a>
            <a class="tab <?= $active_tab === "admin" ? "active" : "" ?>" href="?tab=admin">Quản trị</a>
        </div>

        <form class="form-block <?= $active_tab === "student" ? "active" : "" ?>" method="post">
            <input type="hidden" name="tab" value="student">
            <h2 class="form-title">Cổng sinh viên</h2>
            <p class="form-sub">Dùng mã sinh viên và số điện thoại hoặc email đã lưu trong hệ thống.</p>
            <?php if ($student_error): ?><div class="alert error"><?= h($student_error) ?></div><?php endif; ?>
            <div class="field">
                <label for="student_masv">Mã sinh viên</label>
                <input id="student_masv" name="student_masv" autocomplete="username" required>
            </div>
            <div class="field">
                <label for="student_key">Số điện thoại hoặc email</label>
                <input id="student_key" name="student_key" autocomplete="email" required>
            </div>
            <button class="btn btn-primary" style="width:100%" name="login_student" type="submit">Đăng nhập sinh viên</button>
        </form>

        <form class="form-block <?= $active_tab === "admin" ? "active" : "" ?>" method="post">
            <input type="hidden" name="tab" value="admin">
            <h2 class="form-title">Quản trị hệ thống</h2>
            <p class="form-sub">Nếu chưa có bảng admin, tài khoản mặc định là admin / 123456.</p>
            <?php if ($admin_error): ?><div class="alert error"><?= h($admin_error) ?></div><?php endif; ?>
            <div class="field">
                <label for="admin_username">Tài khoản</label>
                <input id="admin_username" name="admin_username" autocomplete="username" required>
            </div>
            <div class="field">
                <label for="admin_password">Mật khẩu</label>
                <input id="admin_password" type="password" name="admin_password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary" style="width:100%" name="login_admin" type="submit">Đăng nhập quản trị</button>
        </form>
    </section>
</div>
</body>
</html>

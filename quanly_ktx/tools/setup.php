<?php
header("Content-Type: text/html; charset=utf-8");

$host = "localhost";
$user = "root";
$pass = "";
$db = "qlktx";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Không thể kết nối MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, $db);

$sql_file = __DIR__ . "/../models/qlktx.sql";
$sql = file_get_contents($sql_file);

if ($sql === false) {
    die("Không đọc được file SQL.");
}

if (mysqli_multi_query($conn, $sql)) {
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_next_result($conn));
}

if (mysqli_errno($conn)) {
    die("Lỗi setup: " . mysqli_error($conn));
}

echo "<h2>Setup database qlktx thành công</h2>";
echo "<p>Bạn có thể đăng nhập quản trị bằng tài khoản <strong>admin</strong> / <strong>123456</strong>.</p>";
echo "<p><a href='../login.php?tab=admin'>Đến trang đăng nhập</a></p>";
?>

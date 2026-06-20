<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "qlktx";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Ket noi database that bai: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
mysqli_query($conn, "SET NAMES 'utf8mb4'");
mysqli_query($conn, "SET CHARACTER SET utf8mb4");
mysqli_query($conn, "SET collation_connection = 'utf8mb4_unicode_ci'");
date_default_timezone_set("Asia/Ho_Chi_Minh");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function go($url) {
    header("Location: $url");
    exit();
}

function table_exists($conn, $table) {
    $table = mysqli_real_escape_string($conn, $table);
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    return $result && mysqli_num_rows($result) > 0;
}

function count_table($conn, $table) {
    if (!table_exists($conn, $table)) {
        return 0;
    }
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$table`");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    return (int)($row["total"] ?? 0);
}

function require_admin() {
    if (empty($_SESSION["admin_login"])) {
        go("../../login.php?tab=admin");
    }
}

function require_student() {
    if (empty($_SESSION["student_login"])) {
        go("../../login.php?tab=student");
    }
}

function safe_query($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("<div style='padding:24px;color:#b91c1c'>Loi SQL: " . h(mysqli_error($conn)) . "</div>");
    }
    return $result;
}
?>

<?php
include "../../config/database.php";
unset($_SESSION["student_login"], $_SESSION["student_masv"], $_SESSION["student_name"]);
go("../../login.php?tab=student");
?>

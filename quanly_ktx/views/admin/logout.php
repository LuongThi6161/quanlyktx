<?php
include "../../config/database.php";
unset($_SESSION["admin_login"], $_SESSION["admin_user"]);
go("../../login.php?tab=admin");
?>

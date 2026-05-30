<?php
session_start();

/* ลบ session */
session_unset();
session_destroy();

/* กลับหน้า login */
header("Location: login.php");
exit();
?>
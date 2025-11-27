<?php
session_start();
session_unset();
session_destroy();

// กลับไปหน้าล็อกอิน
header('Location: login.php');
exit();
?>

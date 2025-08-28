<?php
// ขยายอายุ session และเริ่มต้น
ini_set('session.gc_maxlifetime', 86400);
session_set_cookie_params(86400);
session_start();

// ตรวจสอบว่ามีการ login หรือยัง และ role เป็น user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>

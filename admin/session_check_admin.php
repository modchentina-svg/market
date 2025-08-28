<?php
// ขยายอายุ session และเริ่มต้น
ini_set('session.gc_maxlifetime', 86400);
session_set_cookie_params(86400);
session_start();

// ตรวจสอบว่า login แล้ว และเป็น admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

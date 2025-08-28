<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require 'db_connect.php';  // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีข้อมูล POST เข้ามาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าจากฟอร์มและทำความสะอาดข้อมูลเบื้องต้น
    $user_name = trim($_POST['user_name']);
    $user_phone = trim($_POST['user_phone']);
    $user_email = trim($_POST['user_email']);
    $user_password = trim($_POST['user_password']);
    $user_address = trim($_POST['user_address']);
    $state = trim($_POST['state']);
    $registered = date('Y-m-d H:i:s');  // เวลาปัจจุบัน

    // เข้ารหัสรหัสผ่าน (แนะนำ)
    $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

    // เตรียมคำสั่ง SQL แบบ Prepared Statement
    $stmt = $conn->prepare("INSERT INTO user (user_name, user_phone, user_email, user_password, registered, user_address, state) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $user_name, $user_phone, $user_email, $hashed_password, $registered, $user_address, $state);

    if ($stmt->execute()) {
        $message = "เพิ่มผู้ใช้เรียบร้อยแล้วค่ะ!";
    } else {
        $message = "เกิดข้อผิดพลาด: " . $stmt->error;
    }
    $stmt->close();
} else {
    $message = "ไม่พบข้อมูลจากฟอร์ม";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>บันทึกผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="alert alert-info">
        <?= htmlspecialchars($message) ?>
    </div>
    <a href="manage_users.php" class="btn btn-primary">กลับไปหน้าจัดการผู้ใช้</a>
    <a href="add_user.php" class="btn btn-success">เพิ่มผู้ใช้อีกคน</a>
</div>
</body>
</html>

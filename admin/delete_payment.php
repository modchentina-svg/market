<?php
require '../db_connect.php';

// ตรวจสอบว่ามีการส่งค่า id มา
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID ไม่ถูกต้อง");
}

$payment_id = intval($_GET['id']);

// ดึงชื่อไฟล์สลิปเก่า (ถ้ามี) เพื่อลบออกจากโฟลเดอร์ uploads
$getImage = $conn->prepare("SELECT payment_image FROM payment WHERE payment_id = ?");
$getImage->bind_param("i", $payment_id);
$getImage->execute();
$imageResult = $getImage->get_result();
$imageRow = $imageResult->fetch_assoc();

if ($imageRow && !empty($imageRow['payment_image'])) {
    $imagePath = "../uploads/" . $imageRow['payment_image'];
    if (file_exists($imagePath)) {
        unlink($imagePath); // ลบไฟล์จริงจากโฟลเดอร์
    }
}

// ลบข้อมูลจากฐานข้อมูล
$stmt = $conn->prepare("DELETE FROM payment WHERE payment_id = ?");
$stmt->bind_param("i", $payment_id);

if ($stmt->execute()) {
    header("Location: manage_payments.php");
    exit;
} else {
    echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $conn->error;
}

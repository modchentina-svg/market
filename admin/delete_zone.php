<?php
require 'db_connect.php';

// ตรวจสอบว่ามี id และเป็นตัวเลข
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $zone_id = intval($_GET['id']);

    // เตรียมคำสั่ง SQL ปลอดภัย
    $stmt = $conn->prepare("DELETE FROM maket_zone WHERE zone_id = ?");
    $stmt->bind_param("i", $zone_id);

    if ($stmt->execute()) {
        // ลบสำเร็จ
        header("Location: manage_zones.php?message=delete_success");
        exit;
    } else {
        echo "เกิดข้อผิดพลาดในการลบ: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID ไม่ถูกต้อง";
}
?>

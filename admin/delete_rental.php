<?php
require '../db_connect.php';

if (isset($_GET['rentals_id'])) {
    $rentals_id = intval($_GET['rentals_id']);

    // ลบข้อมูล
    $sql = "DELETE FROM rentals WHERE rentals_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rentals_id);

    if ($stmt->execute()) {
        header("Location: manage_rentals.php?msg=delete_success");
        exit;
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
} else {
    echo "ไม่พบรหัสการเช่า";
}
?>

<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ตรวจสอบข้อมูล POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = intval($_POST['user_id']);
    $zone_id = intval($_POST['zone_id']);
    $start_date = $_POST['start_date'];

    // ตรวจสอบไฟล์สลิป
    if (!isset($_FILES['payment_slip']) || $_FILES['payment_slip']['error'] !== UPLOAD_ERR_OK) {
        die("กรุณาอัปโหลดสลิปชำระเงินให้ถูกต้อง");
    }

    // ดึงราคาค่าเช่าโซน
    $sql_zone = "SELECT rental_price FROM maket_zone WHERE zone_id = ?";
    $stmt_zone = $conn->prepare($sql_zone);
    $stmt_zone->bind_param("i", $zone_id);
    $stmt_zone->execute();
    $result_zone = $stmt_zone->get_result();
    if ($result_zone->num_rows == 0) {
        die("ไม่พบข้อมูลโซน");
    }
    $zone = $result_zone->fetch_assoc();
    $rental_price = $zone['rental_price'];

    // เริ่ม transaction
    $conn->begin_transaction();

    try {
        // 1. เพิ่มข้อมูลเช่า rentals
        $rental_status = 'pending'; // รออนุมัติ
        $sql_rentals = "INSERT INTO rentals (user_id, zone_id, start_date, rental_status) VALUES (?, ?, ?, ?)";
        $stmt_rentals = $conn->prepare($sql_rentals);
        $stmt_rentals->bind_param("iiss", $user_id, $zone_id, $start_date, $rental_status);
        $stmt_rentals->execute();

        $rental_id = $conn->insert_id; // id ของ rentals ที่เพิ่ม

        // 2. อัปโหลดไฟล์สลิป
        $upload_dir = "uploads/slips/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp = $_FILES['payment_slip']['tmp_name'];
        $file_ext = pathinfo($_FILES['payment_slip']['name'], PATHINFO_EXTENSION);
        $file_name = "slip_" . time() . "_" . rand(1000,9999) . "." . $file_ext;
        $upload_path = $upload_dir . $file_name;

        if (!move_uploaded_file($file_tmp, $upload_path)) {
            throw new Exception("ไม่สามารถอัปโหลดไฟล์สลิปได้");
        }

        // 3. บันทึกข้อมูล payment
        $payment_status = 'pending'; // รออนุมัติ
        $payment_date = date("Y-m-d");

        $sql_payment = "INSERT INTO payment (rental_id, amount, payment_date, payment_image, payment_status, user_id)
                        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_payment = $conn->prepare($sql_payment);
        $stmt_payment->bind_param("idsssi", $rental_id, $rental_price, $payment_date, $file_name, $payment_status, $user_id);
        $stmt_payment->execute();

        // Commit transaction
        $conn->commit();

        // แจ้งเตือนสำเร็จและไปหน้าแสดงรายการเช่า
        $_SESSION['success_message'] = "ส่งหลักฐานการชำระเงินเรียบร้อยแล้ว รอการอนุมัติจากแอดมิน";
        header("Location: rentals_list.php");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("เกิดข้อผิดพลาด: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}

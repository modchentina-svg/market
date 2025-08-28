<?php
session_start();
require 'db_connect.php';

if (!isset($_POST['zone_id'], $_POST['user_id'], $_POST['start_date'], $_POST['amount'])) {
    die("ຂໍ້ມູນບໍ່ຄົບຖ້ວນ");
}

$zone_id = intval($_POST['zone_id']);
$user_id = intval($_POST['user_id']);
$start_date = $_POST['start_date'];
$amount = floatval($_POST['amount']);
$payment_status = 0; // pending

// อัปโหลดสลิป
if (!isset($_FILES['payment_slip']) || $_FILES['payment_slip']['error'] !== UPLOAD_ERR_OK) {
    die("ການອັບໂຫຼດຜິດພາດ");
}

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$filename = time() . '_' . basename($_FILES['payment_slip']['name']);
$target_path = $upload_dir . $filename;

if (!move_uploaded_file($_FILES['payment_slip']['tmp_name'], $target_path)) {
    die("ອັບໂຫຼດຟາຍສະລິບຜິດພາດ");
}

// บันทึกข้อมูลลงใน rentals
$insert_rental_sql = "INSERT INTO rentals (user_id, zone_id, start_date, rental_stadtus) VALUES (?, ?, ?, 1)";
$stmt_rent = $conn->prepare($insert_rental_sql);
$stmt_rent->bind_param("iis", $user_id, $zone_id, $start_date);

if (!$stmt_rent->execute()) {
    die("ການບັນທຶກການເຊົ່າຜິດພາດ");
}

$rental_id = $conn->insert_id;

// บันทึกข้อมูลลงใน payment
$payment_date = date('Y-m-d');
$insert_payment_sql = "INSERT INTO payment (rental_id, amount, payment_date, payment_image, payment_status, user_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt_payment = $conn->prepare($insert_payment_sql);
$stmt_payment->bind_param("idssii", $rental_id, $amount, $payment_date, $filename, $payment_status, $user_id);

if (!$stmt_payment->execute()) {
    die("ບັນທຶກການຈ່າຍເງິນຜິດພາດ");
}

// อัปเดต status โซนเป็นไม่ว่าง
$update_zone_sql = "UPDATE maket_zone SET statuss = 0 WHERE zone_id = ?";
$stmt_zone = $conn->prepare($update_zone_sql);
$stmt_zone->bind_param("i", $zone_id);
$stmt_zone->execute();
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ສຳເລັດແລ້ວ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
            font-family: 'Phetsarath OT', sans-serif;
            text-align: center;
            padding-top: 80px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
            background-color: white;
        }
        .btn-group {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2 class="mb-4 text-success">✅ ສຳເລັດແລ້ວ!</h2>
    <p>ການເຊົ່າແລະການຈ່າຍເງິນຂອງທ່ານຖືກບັນທຶກແລ້ວ</p>
    <div class="btn-group">
        <a href="index.php" class="btn btn-primary">ກັບໜ້າຫຼັກ</a>
        <a href="my_rentals.php" class="btn btn-outline-secondary">ໄປທີ່ການເຊົ່າຂອງຂ້ອຍ</a>
    </div>
</div>

</body>
</html>

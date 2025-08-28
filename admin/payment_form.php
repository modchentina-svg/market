<?php
session_start();
require 'db_connect.php';
require 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$zone_id = isset($_GET['zone_id']) ? intval($_GET['zone_id']) : 0;

// ดึงข้อมูลโซนที่ผู้ใช้เช่า
$sql = "SELECT z.*, r.rentals_id
        FROM rentals r
        LEFT JOIN maket_zone z ON r.zone_id = z.zone_id
        WHERE r.user_id = ? AND r.zone_id = ?
        ORDER BY r.rentals_id DESC
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $zone_id);
$stmt->execute();
$result = $stmt->get_result();
$zone = $result->fetch_assoc();

if (!$zone) {
    echo "<div class='alert alert-danger'>ບໍ່ພົບຂໍ້ມູນການເຊົ່າ.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ຊຳລະເງິນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Phetsarath OT', sans-serif;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 600px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 text-center">ຟອມຊຳລະເງິນ</h3>

    <form action="process_payment.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <input type="hidden" name="rental_id" value="<?= $zone['rentals_id'] ?>">
        <input type="hidden" name="zone_id" value="<?= $zone['zone_id'] ?>">

        <div class="mb-3">
            <label>ໂຊນ</label>
            <input type="text" class="form-control" value="ໂຊນ #<?= $zone['zone_id'] ?> - <?= $zone['zone_detail'] ?>" readonly>
        </div>

        <div class="mb-3">
            <label>ຈຳນວນເງິນ (ກີບ)</label>
            <input type="number" name="amount" class="form-control" required min="1000" value="<?= $zone['rental_price'] ?>">
        </div>

        <div class="mb-3">
            <label>ວັນທີຊຳລະ</label>
            <input type="date" name="payment_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>ອັບໂຫຼດສະລິບການໂອນ</label>
            <input type="file" name="payment_image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-success w-100">ຢືນຢັນການຊຳລະ</button>
    </form>
</div>
</body>
</html>

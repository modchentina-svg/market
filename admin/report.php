<?php
require 'db_connect.php';
require 'header2.php';
// ดึงจำนวนผู้ใช้งาน
$user_sql = "SELECT COUNT(*) AS total_users FROM user";
$user_result = $conn->query($user_sql);
$user_data = $user_result->fetch_assoc();
$total_users = $user_data['total_users'];

// ดึงจำนวนการเช่า
$rental_sql = "SELECT COUNT(*) AS total_rentals FROM rentals";
$rental_result = $conn->query($rental_sql);
$rental_data = $rental_result->fetch_assoc();
$total_rentals = $rental_data['total_rentals'];

// ✅ ดึงยอดการชำระเงินทั้งหมดที่ status = 1 (จ่ายแล้ว)
$payment_sql = "SELECT SUM(amount) AS total_payment FROM payment WHERE payment_status = 1";
$payment_result = $conn->query($payment_sql);
$payment_data = $payment_result->fetch_assoc();
$total_payment = $payment_data['total_payment'] ?? 0;

$zone_sql = "SELECT COUNT(*) AS total_zone FROM maket_zone";
$zone_result = $conn->query($zone_sql);
$zone_data = $zone_result->fetch_assoc();
$total_zone = $zone_data['total_zone'];


?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <title>Market Zone</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
      <style>
    body,h5{
     font-family: 'Saysettha OT', sans-serif;
    }
  </style>
</head>
<body>
    <div class="container mt-5">
    
    <h2 class="mb-4">📊 ຕົວຈັດການ</h2>

   <div class="row g-4 mb-5">
    <!-- Card: จำนวนผู้ใช้งาน -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow">
            <div class="card-body d-flex flex-column justify-content-between text-center">
                <h5 class="card-title">👤 ຈໍານວນຜູ້ໃຊ້</h5>
                <h3 class="card-text text-primary"><?= $total_users ?></h3>
                <a href="report_uers.php" class="btn btn-outline-primary btn-sm mt-3">ກົດເບີ່ງ</a>
            </div>
        </div>
    </div>

    <!-- Card: จำนวนการเช่า -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow">
            <div class="card-body d-flex flex-column justify-content-between text-center">
                <h5 class="card-title">📦 ຈໍານວນການເຊົ່າ</h5>
                <h3 class="card-text text-primary"><?= $total_rentals ?></h3>
                <a href="report_rentals.php" class="btn btn-outline-primary btn-sm mt-3">ກົດເບີ່ງ</a>
            </div>
        </div>
    </div>

    <!-- Card: รายงานโซน -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow">
            <div class="card-body d-flex flex-column justify-content-between text-center">
                <h5 class="card-title">📍 ລາຍງານໂຊນ</h5>
                <h3 class="card-text text-primary"><?= $total_zone ?></h3>
                <a href="report_zone.php" class="btn btn-outline-primary btn-sm mt-3">ກົດເບີ່ງ</a>
            </div>
        </div>
    </div>

    <!-- Card: การชำระเงิน -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow">
            <div class="card-body d-flex flex-column justify-content-between text-center">
                <h5 class="card-title">💰 ການຈ່າຍເງີນ</h5>
                <h3 class="card-text text-warning"><?= number_format($total_payment, 2) ?> ກີບ</h3>
                <a href="report_payments.php" class="btn btn-outline-primary btn-sm mt-3">ກົດເບີ່ງ</a>
            </div>
        </div>
    </div>
</div>    
 
    
    </div>
</div>

</body>




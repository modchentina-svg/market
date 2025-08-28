<?php
session_start();
require 'db_connect.php';

// ป้องกันผู้ไม่ได้ล็อกอินหรือไม่ใช่แอดมิน
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: signup_admin.php");
    exit();
}

$username = $_SESSION['user_email'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>ແຜງການຈັດການຂອງ</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- ฟอนต์และไอคอน -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        body, h5 {
            font-family: 'Saysettha OT', sans-serif;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">📊 ແຜງການຈັດການຂອງ Admin</h2>

    <!-- เมนูด่วน -->
    <div class="row g-4">
        <!-- จัดการผู้ใช้ -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">👥 ຈັດການຂໍ້ມູນຜູ້ໃຊ້</h5>
                    <a href="manage_users.php" class="btn btn-outline-primary">ເບິ່ງ / ແກ້ໄຂ</a>
                </div>
            </div>
        </div>

        <!-- จัดการโซน -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">🗂 ໂຊນຕະຫຼາດ</h5>
                    <a href="manage_zones.php" class="btn btn-outline-info">ເບິ່ງ / ແກ້ໄຂ</a>
                </div>
            </div>
        </div>

        <!-- การเช่า -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">🧾 ການເຊົ່າ</h5>
                    <a href="manage_rentals.php" class="btn btn-outline-success">ເບິ່ງ / ແກ້ໄຂ</a>
                </div>
            </div>
        </div>

        <!-- ชำระเงิน -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">💳 ການຈ່າຍເງິນ</h5>
                    <a href="manage_payments.php" class="btn btn-outline-warning">ເບິ່ງ / ແກ້ໄຂ</a>
                </div>
            </div>
        </div>

        <!-- เพิ่มโซน -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">➕ ເພີ່ມໂຊນໃໝ່</h5>
                    <a href="add_zone.php" class="btn btn-outline-secondary">ເພີ່ມໂຊນ</a>
                </div>
            </div>
        </div>

        <!-- ประเภทโซน -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">📂 ປະເພດໂຊນ</h5>
                    <a href="manage_types.php" class="btn btn-outline-dark">ຈັດການ</a>
                </div>
            </div>
        </div>

        <!-- รายงาน -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">📋 ລາຍງານ</h5>
                    <a href="report.php" class="btn btn-outline-danger">ເບິ່ງລາຍງານ</a>
                </div>
            </div>
        </div>

        

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">📋  ລາຍງານຫນີ້ຄ້າງຈ່າຍ</h5>
                    <a href="pending_payments.php" class="btn btn-outline-danger">ເບີ່ງລາຍງານ</a>
                </div>
            </div>
        </div>


        <!-- ออกจากระบบ -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title">🚪 ອອກຈາກລະບົບ</h5>
                    <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

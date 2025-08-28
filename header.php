<?php include 'db_connect.php'; ?>


<?php


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: signup_user.php");
    exit();
}

$username = $_SESSION['username'];


$role = $_SESSION['role'];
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
    <link href="css/style.css" rel="stylesheet"><style>
    body,h5,form,table,a,h1{
     font-family: 'Saysettha OT', sans-serif;
    },
    </style>
</head>

<body>
  <!-- Navbar start -->
<div class="container-fluid fixed-top">
    <!-- Topbar -->
    <div class="container topbar bg-success d-none d-lg-block">
        <div class="d-flex justify-content-between">
            <div class="top-info ps-2">
                <small class="me-3">
                    <i class="fas fa-map-marker-alt me-2 text-light"></i> 
                    <a href="#" class="text-white">at Banhom, hatxayfong</a>
                </small>
                <small class="me-3">
                    <i class="fas fa-envelope me-2 text-light"></i>
                    <a href="#" class="text-white">Chentina@gmail.com</a>
                </small>
            </div>
            <div class="top-link pe-2">
                <a href="#" class="text-white"><small class="mx-2">Privacy Policy</small>/</a>
                <a href="#" class="text-white"><small class="mx-2">Terms of Use</small>/</a>
                <a href="#" class="text-white"><small class="ms-2">Sales and Refunds</small></a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <div class="container px-0">
        <nav class="navbar navbar-light bg-white navbar-expand-xl border-bottom shadow-sm">
            <a href="#" class="navbar-brand">
                <h1 class="text-success display-6" st>ເລືອກໂຊນໃນຕະຫຼາດ</h1>
            </a>

            <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-success"></span>
            </button>

            <div class="d-flex m-3 me-0 align-items-center">
                <button class="btn btn-outline-success btn-md-square rounded-circle me-3" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <i class="fas fa-search"></i>
                </button>

                

                <a href="profile.php">
                    <i class="fas fa-user fa-2x text-success"></i>
                </a>
            </div>
             <div class="ms-auto">
                
                <a href="my_rentals.php" class="btn btn-outline-success btn-sm">ໜ້າການເຊົ່າຂອງເຮົາ</a>
            </div>
            <div class="ms-auto">
                
                <a href="logout.php" class="btn btn-outline-success btn-sm">🚪 ອອກຈາກລະບົບ</a>
            </div>
           
        </nav>
    </div>
</div>
<!-- Navbar End -->

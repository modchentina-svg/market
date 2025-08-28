<?php include 'db_connect.php'; ?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ທີ່ຕັ້ງຮ້ານ</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        .map-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .map-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .container {
            padding-top: 100px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
    <div class="row align-items-center">
        <!-- ข้อความด้านซ้าย -->
        <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
            <h2 class="text-primary mb-3">🗺 ທີ່ຕັ້ງຂອງຕະຫຼາດ</h2>
            <p class="lead">ຕັ້ງຢູ່ບ້ານຫ້ອມ, ເມືອງຫາດຊາຍຟອງ, ແຂວງນະຄອນຫຼວງ</p>
            <p>ເປີດບໍລິການທຸກວັນ 11:30 - 20:30</p>
            <h4>ຊ່ອງທາງການຕິດຕໍ່</h4>
            <p>Email: MINImarket@gmail.com</p>
            <p>Phone: +856 20 76279202</p>
            
        </div>

        <!-- แผนที่ด้านขวา -->
        <div class="col-lg-6 col-md-12">
            <div class="map-container rounded shadow" style="overflow: hidden; height: 600px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3888.0!2d102.6390!3d17.8339!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDUwJzI1LjAiTiAxMDLCsDM4JzM3LjAiRQ!5e0!3m2!1sen!2sla!4v0000000000000"
                    width="300px"
                    height="300px"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>



    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['zone_id'])) {
    echo "ບໍ່ພົບຂໍ້ມູນໂຊນ";
    exit;
}

$zone_id = intval($_GET['zone_id']);

$sql = "SELECT z.*, t.type_name 
        FROM maket_zone z 
        LEFT JOIN type_zone t ON z.type_id = t.type_id 
        WHERE z.zone_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $zone_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "ບໍ່ພົບໂຊນນີ້";
    exit;
}

$zone = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລາຍລະອຽດໂຊນ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @font-face {
            font-family: 'Phetsarath OT';
            src: local('Phetsarath OT'), url('PhetsarathOT.ttf') format('truetype');
        }

        body {
            background-color: #f7f7f7;
            font-family: 'Phetsarath OT', sans-serif;
        }
        .zone-img {
            width: 80%;
            height: auto;
            max-height: 2000px;
            object-fit: cover;
            border-radius: 12px;
        }
        .detail-box {
            background-color: #ffffff;
            padding: 100px;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .list-group-item {
            font-size: 16px;
            border: none;
            padding-left: 0;
        }
        .btn-success {
            font-size: 18px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h3 class="text-center mb-5">ລາຍລະອຽດໂຊນ</h3>

    <div class="row g-4 align-items-center">
        <!-- ຮູບໂຊນ -->
        <div class="col-md-6">
            <?php if (!empty($zone['images'])): ?>
                <img src="img/<?php echo htmlspecialchars($zone['images']); ?>" alt="Zone Image" class="zone-img">
            <?php else: ?>
                <div class="alert alert-warning">ບໍ່ມີຮູບສໍາລັບໂຊນນີ້</div>
            <?php endif; ?>
        </div>

        <!-- ລາຍລະອຽດ -->
        <div class="col-md-6">
            <div class="detail-box">
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>ເລກລະຫັດໂຊນ:</strong> <?php echo htmlspecialchars($zone['zone_id']); ?></li>
                    <li class="list-group-item"><strong>ປະເພດໂຊນ:</strong> <?php echo htmlspecialchars($zone['type_name']); ?> (ID: <?php echo htmlspecialchars($zone['type_id']); ?>)</li>
                    <li class="list-group-item"><strong>ຂນາດ:</strong> <?php echo htmlspecialchars($zone['sizes']); ?></li>
                    <li class="list-group-item"><strong>ລາຄາເຊົ່າ:</strong> <?php echo number_format($zone['rental_price']); ?> ກີບ</li>
                </ul>

                <!-- ປຸ່ມເຊົ່າ -->
                <?php if ($zone['statuss'] == 1): ?>
                    <form action="rentals.php" method="post">
                        <input type="hidden" name="zone_id" value="<?php echo $zone['zone_id']; ?>">
                        <button type="submit" class="btn btn-success w-100">ເຊົ່າໂຊນນີ້</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-danger text-center">ໂຊນນີ້ຖືກເຊົ່າແລ້ວ ບໍ່ສາມາດເຊົ່າໄດ້</div>
                <?php endif; ?>

                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-outline-secondary">← ກັບໄປເລືອກໂຊນ</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

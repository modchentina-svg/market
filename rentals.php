<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['zone_id'])) {
    echo "ບໍ່ພົບຂໍ້ມູນໂຊນ";
    exit;
}

$zone_id = intval($_POST['zone_id']);
$user_id = intval($_SESSION['user_id']);

// ດຶງຂໍ້ມູນໂຊນ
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

// ດຶງຂໍ້ມູນຜູ້ໃຊ້
$user_sql = "SELECT user_name, user_phone FROM user WHERE user_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    echo "ບໍ່ພົບຂໍ້ມູນຜູ້ໃຊ້";
    exit;
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ເຊົ່າໂຊນ ແລະ ຈ່າຍເງິນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'Phetsarath OT';
            src: local('Phetsarath OT'), url('PhetsarathOT.ttf') format('truetype');
        }
        body {
            font-family: 'Phetsarath OT', sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 700px;
            margin-top: 40px;
        }
        .zone-img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .detail-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4 text-center">ເຊົ່າໂຊນ ແລະ ຈ່າຍເງິນ</h3>

    <div class="detail-box">
        <?php if (!empty($zone['images'])): ?>
            <img src="img/<?php echo htmlspecialchars($zone['images']); ?>" alt="ຮູບໂຊນ" class="zone-img">
        <?php endif; ?>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>ຊື່ຜູ້ໃຊ້:</strong> <?php echo htmlspecialchars($user['user_name']); ?></li>
            <li class="list-group-item"><strong>ເບີໂທ:</strong> <?php echo htmlspecialchars($user['user_phone']); ?></li>
            <li class="list-group-item"><strong>ໂຊນ:</strong> <?php echo htmlspecialchars($zone['zone_id']); ?> - <?php echo htmlspecialchars($zone['type_name']); ?></li>
            <li class="list-group-item"><strong>ຂະໜາດ:</strong> <?php echo htmlspecialchars($zone['sizes']); ?></li>
            <li class="list-group-item"><strong>ລາຄາເຊົ່າ:</strong> <?php echo number_format($zone['rental_price']); ?> ກີບ</li>
        </ul>

        <form action="payment.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="zone_id" value="<?php echo $zone['zone_id']; ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="hidden" name="amount" value="<?php echo $zone['rental_price']; ?>">

            <div class="mb-3">
                <label for="start_date" class="form-label">ວັນທີ່ເລີ່ມເຊົ່າ</label>
                <input type="date" id="start_date" name="start_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="payment_slip" class="form-label">ອັບໂຫຼດສະລິບຈ່າຍເງິນ</label>
                <input type="file" id="payment_slip" name="payment_slip" accept="image/*" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">ຢືນຢັນການຊຳລະເງິນ</button>
        </form>

        <div class="text-center mt-3">
            <a href="zone_detail.php?zone_id=<?php echo $zone['zone_id']; ?>" class="btn btn-outline-secondary">← ກັບໄປລາຍລະອຽດໂຊນ</a>
        </div>
    </div>
</div>

</body>
</html>

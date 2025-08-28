<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['rental_id'])) {
    echo "ບໍ່ພົບ rental_id";
    exit;
}

$rental_id = intval($_GET['rental_id']);
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $file = $_FILES['payment_image'];

    // ตรวจสอบไฟล์รูป
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] == 0 && in_array($file_ext, $allowed_ext)) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $filename = uniqid('pay_', true) . '.' . $file_ext;
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            // บันทึกข้อมูล
            $stmt = $conn->prepare("INSERT INTO payment (rental_id, amount, payment_date, payment_image, payment_status, user_id) VALUES (?, ?, ?, ?, 0, ?)");
            $stmt->bind_param("idssi", $rental_id, $amount, $payment_date, $filename, $user_id);

            if ($stmt->execute()) {
                $success = "ສົ່ງຫຼັກຖານສຳເລັດ! ລໍຖ້າການອະນຸມັດ.";
            } else {
                $error = "ຜິດພາດໃນການບັນທຶກຂໍ້ມູນ.";
            }
        } else {
            $error = "ອັບໂຫລດຮູບຜິດພາດ.";
        }
    } else {
        $error = "ກະລຸນາອັບໂຫຼດຮູບ .jpg, .jpeg, .png ເທົ່ານັ້ນ";
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8" />
    <title>ຊຳລະເງິນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h3>ສົ່ງຫຼັກຖານການຊຳລະເງິນ</h3>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>ຈຳນວນເງິນ (ກີບ):</label>
            <input type="number" name="amount" class="form-control" required />
        </div>
        <div class="mb-3">
            <label>ວັນທີຊຳລະ:</label>
            <input type="date" name="payment_date" class="form-control" required />
        </div>
        <div class="mb-3">
            <label>ຮູບຫຼັກຖານ:</label>
            <input type="file" name="payment_image" class="form-control" accept=".jpg,.jpeg,.png" required />
        </div>
        <button type="submit" class="btn btn-primary">ສົ່ງຫຼັກຖານ</button>
        <a href="my_rentals.php" class="btn btn-secondary">ກັບຄືນ</a>
    </form>
</div>
</body>
</html>

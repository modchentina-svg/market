<?php
session_start();
require '../db_connect.php'; 
require 'header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_id = intval($_POST['payment_id']);

    if (isset($_POST['approve'])) {
        $stmt = $conn->prepare("UPDATE payment SET payment_status = 1 WHERE payment_id = ?");
        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
    } elseif (isset($_POST['reject'])) {
        $stmt = $conn->prepare("DELETE FROM payment WHERE payment_id = ?");
        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
    }
}

$sql = "SELECT 
            p.payment_id, 
            p.amount, 
            p.payment_date, 
            p.payment_image, 
            u.user_name, 
            z.zone_detail, 
            z.zone_id
        FROM payment p
        LEFT JOIN user u ON p.user_id = u.user_id
        LEFT JOIN rentals r ON p.rental_id = r.rentals_id
        LEFT JOIN maket_zone z ON r.zone_id = z.zone_id
        WHERE p.payment_status = 0
        ORDER BY p.payment_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8" />
    <title>ອະນຸມັດການຊຳລະ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4">ລາຍການຊຳລະເງິນທີ່ລໍຖ້າການອະນຸມັດ</h3>
    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">👤 <?= htmlspecialchars($row['user_name']); ?></h5>
                            <p>📍 ໂຊນ: (ID: <?= $row['zone_id']; ?>) <?= htmlspecialchars($row['zone_detail']); ?></p>
                            <p>💵 ຈຳນວນ: <?= number_format($row['amount']); ?> ກີບ</p>
                            <p>📅 ວັນທີ: <?= date("d/m/Y", strtotime($row['payment_date'])); ?></p>
                            <p>🧾 ສະແດງສະລິບ:</p>
                            <img src="../uploads/<?= htmlspecialchars($row['payment_image']); ?>" alt="slip" class="img-fluid mb-2" style="max-height: 300px; border: 1px solid #ccc;" />
                            <form method="post" class="d-flex justify-content-between">
                                <input type="hidden" name="payment_id" value="<?= $row['payment_id']; ?>" />
                                <button type="submit" name="approve" class="btn btn-success">✅ ອະນຸມັດ</button>
                                <button type="submit" name="reject" class="btn btn-danger" onclick="return confirm('ຢືນຢັນການປະຕິເສດ?')">❌ ປະຕິເສດ</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">📭 ບໍ່ມີລາຍການຊຳລະທີ່ລໍຖ້າການອະນຸມັດ</div>
    <?php endif; ?>
</div>
</body>
</html>

<?php
require '../db_connect.php';
require 'header2.php';

// ดึงข้อมูลการเช่า พร้อมประเภทโซน
$sql = "SELECT 
            r.rentals_id,
            r.zone_id,
            r.start_date,
            r.rental_stadtus,
            t.type_name,
            z.images,
            z.rental_price,
            u.user_name,
            u.user_phone
        FROM rentals r
        LEFT JOIN maket_zone z ON r.zone_id = z.zone_id
        LEFT JOIN type_zone t ON z.type_id = t.type_id
        LEFT JOIN user u ON r.user_id = u.user_id
        ORDER BY r.rentals_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລາຍງານການເຊົ່າ</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
     <style>
        body, th, td, h2 {
            font-family: 'Phetsarath OT', sans-serif;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
    </style>
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4">📄 ລາຍງານຂໍ້ມູນການເຊົ່າ</h3>

    <button class="btn btn-primary btn-print mb-3" onclick="window.print()">🖨 ພິມລາຍງານ</button>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ລະຫັດ</th>
                    <th>ໄອດີໂຊນ</th>
                    <th>ປະເພດໂຊນ</th>
                    <th>ຮູບ</th>
                    <th>ລາຄາ</th>
                    <th>ຜູ້ໃຊ້</th>
                    <th>ເບີໂທ</th>
                    <th>ວັນເຊົ່າ</th>
                    <th>ສະຖານະ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['rentals_id'] ?></td>
                        <td><?= $row['zone_id'] ?></td>
                        <td><?= htmlspecialchars($row['type_name'] ?? 'N/A') ?></td>
                        <td>
                            <?php if (!empty($row['images'])): ?>
                                <img src="../img/<?= htmlspecialchars($row['images']) ?>" class="table-img" alt="Zone Image">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($row['rental_price']) ?> ₭</td>
                        <td><?= htmlspecialchars($row['user_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($row['user_phone'] ?? 'N/A') ?></td>
                        <td><?= $row['start_date'] ?></td>
                        <td>
                            <?php
                            if ($row['rental_stadtus'] == 1) {
                                echo "<span class='badge bg-success'>ເຊົ່າແລ້ວ</span>";
                            } else {
                                echo "<span class='badge bg-danger'>ຍັງບໍ່ເຊົ່າ</span>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">ບໍ່ພົບຂໍ້ມູນການເຊົ່າ</div>
    <?php endif; ?>
</div>
</body>
</html>

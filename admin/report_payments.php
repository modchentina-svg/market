<?php
require '../db_connect.php';
require 'header2.php';

$sql = "SELECT 
            p.payment_id, 
            p.amount, 
            p.payment_image, 
            p.payment_status,
            u.user_name, 
            t.type_name,
            r.start_date
        FROM payment p
        LEFT JOIN rentals r ON p.rental_id = r.rentals_id
        LEFT JOIN user u ON p.user_id = u.user_id
        LEFT JOIN maket_zone z ON r.zone_id = z.zone_id
        LEFT JOIN type_zone t ON z.type_id = t.type_id
        ORDER BY p.payment_id DESC";

$result = $conn->query($sql);
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລາຍງານການຈ່າຍເງິນ</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Noto Sans Lao', sans-serif;
            padding: 30px;
            background: #fff;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: bold;
            font-size: 2rem;
        }
        .btn-back {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fefefe;
            font-size: 14px;
        }
        thead {
            background-color: #2980b9;
            color: white;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-pending {
            color: #e67e22;
            font-weight: bold;
        }
        .status-approved {
            color: #27ae60;
            font-weight: bold;
        }
        .status-rejected {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    

    <h2>📄 ລາຍງານການຈ່າຍເງິນຂອງຜູ້ໃຊ້</h2>

    <table>
        <thead>
            <tr>
                <th>ລຳດັບ</th>
                <th>ຜູ້ໃຊ້</th>
                <th>ປະເພດໂຊນ</th>
                <th>ຈຳນວນເງິນ</th>
                <th>ວັນເລີ່ມເຊົ່າ</th>
                <th>ສະຖານະຈ່າຍ</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $i = 1;
        $total = 0;
        while ($row = $result->fetch_assoc()):
            $total += $row['amount'];
            switch ($row['payment_status']) {
                case 0: $status = '<span class="status-pending">ລໍຖ້າກວດສອບ</span>'; break;
                case 1: $status = '<span class="status-approved">ອະນຸມັດແລ້ວ</span>'; break;
                case 2: $status = '<span class="status-rejected">ປະຕິເສດ</span>'; break;
                default: $status = '-';
            }
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td><?= htmlspecialchars($row['type_name']) ?></td>
                <td><?= number_format($row['amount'], 2) ?> ກີບ</td>
                <td><?= htmlspecialchars($row['start_date']) ?></td>
                <td><?= $status ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">ລວມ</th>
                <th colspan="3"><?= number_format($total, 2) ?> ກີບ</th>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>

<?php
session_start();
require '../db_connect.php';
require 'header.php';

$sql = "SELECT 
            p.payment_id, 
            p.amount, 
            p.payment_image, 
            p.payment_status,
            u.user_name, 
            t.type_name,
            r.start_date,
            r.rental_stadtus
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
    <title>ຈັດການການຈ່າຍເງິນ</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Noto Sans Lao', sans-serif;
            padding: 20px;
            background: #eef2f7;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            font-size: 14px;
        }
        thead {
            background-color: #3498db;
            color: white;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tbody tr:hover {
            background-color: #f1f9ff;
        }
        tbody tr:nth-child(even) {
            background-color: #f9fbfd;
        }
        img.payment-slip {
            max-width: 100px;
            max-height: 80px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        img.payment-slip:hover {
            transform: scale(1.05);
        }
        .btn {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit {
            background-color: #27ae60;
            color: white;
        }
        .btn-edit:hover {
            background-color: #219150;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background-color: #c0392b;
        }
        .status-pending {
            color: #e67e22;
            font-weight: 700;
        }
        .status-approved {
            color: #2ecc71;
            font-weight: 700;
        }
        .status-rejected {
            color: #e74c3c;
            font-weight: 700;
        }
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                margin-bottom: 15px;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                background: white;
                padding: 15px;
            }
            td {
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: left;
            }
            td::before {
                position: absolute;
                top: 12px;
                left: 15px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: 700;
                color: #3498db;
            }
            td:nth-of-type(1)::before { content: "ລຳດັບ"; }
            td:nth-of-type(2)::before { content: "ຊື່ຜູ້ໃຊ້"; }
            td:nth-of-type(3)::before { content: "ປະເພດໂຊນ"; }
            td:nth-of-type(4)::before { content: "ຈຳນວນເງິນ"; }
            td:nth-of-type(5)::before { content: "ວັນເລີ່ມເຊົ່າ"; }
            td:nth-of-type(6)::before { content: "ສະລິບ"; }
            td:nth-of-type(7)::before { content: "ສະຖານະການຈ່າຍ"; }
            td:nth-of-type(8)::before { content: "ຈັດການ"; }
            img.payment-slip {
                max-width: 80px;
                max-height: 60px;
            }
        }
    </style>
</head>
<body>

<h2>ຈັດການການຈ່າຍເງິນຂອງຜູ້ໃຊ້</h2>

<table>
    <thead>
        <tr>
            <th>ລຳດັບ</th>
            <th>ຊື່ຜູ້ໃຊ້</th>
            <th>ປະເພດໂຊນ</th>
            <th>ຈຳນວນເງິນ</th>
            <th>ວັນເລີ່ມເຊົ່າ</th>
            <th>ສະລິບ</th>
            <th>ສະຖານະການຈ່າຍ</th>
            <th>ຈັດການ</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $i = 1;
    while ($row = $result->fetch_assoc()):
        switch ($row['payment_status']) {
            case 0: $status_la = '<span class="status-pending">ລໍຖ້າກວດສອບ</span>'; break;
            case 1: $status_la = '<span class="status-approved">ອະນຸມັດແລ້ວ</span>'; break;
            case 2: $status_la = '<span class="status-rejected">ປະຕິເສດ</span>'; break;
            default: $status_la = '<span>ລໍຖ້າການຢືນຢັນ</span>';
        }
    ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= htmlspecialchars($row['type_name']) ?></td>
            <td><?= number_format($row['amount'], 2) ?> ກີບ</td>
            <td><?= htmlspecialchars($row['start_date']) ?></td>
            <td>
                <?php if (!empty($row['payment_image']) && file_exists(__DIR__ . '/../uploads/' . $row['payment_image'])): ?>
                    <a href="../uploads/<?= htmlspecialchars($row['payment_image']) ?>" target="_blank" title="ເບິ່ງສະລິບ">
                        <img src="../uploads/<?= htmlspecialchars($row['payment_image']) ?>" class="payment-slip" alt="Slip Image">
                    </a>
                <?php else: ?>
                    <span>ບໍ່ມີ</span>
                <?php endif; ?>
            </td>
            <td><?= $status_la ?></td>
            <td>
                <a href="edit_payment.php?id=<?= $row['payment_id'] ?>" class="btn btn-edit">ແກ້ໄຂ</a>
                <a href="delete_payment.php?id=<?= $row['payment_id'] ?>" class="btn btn-delete" onclick="return confirm('ຕ້ອງການລຶບແທ້ບໍ?')">ລຶບ</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>

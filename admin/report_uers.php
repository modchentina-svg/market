<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require 'db_connect.php';
require 'header2.php';
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລາຍງານຜູ້ໃຊ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">📄 ລາຍງານຂໍ້ມູນຜູ້ໃຊ້</h2>
    <button class="btn btn-success mb-3 no-print" onclick="window.print()">🖨️ ພິມລາຍງານ</button>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ຊື່ຜູ້ໃຊ້</th>
                <th>ເບີໂທ</th>
                <th>Email</th>
                <th>ທີ່ຢູ່</th>
                <th>ສະຖານະ</th>
                <th>ວັນທີສະໝັກ</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM user ORDER BY user_id DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= $row['user_name'] ?></td>
                <td><?= $row['user_phone'] ?></td>
                <td><?= $row['user_email'] ?></td>
                <td><?= $row['user_address'] ?></td>
                <td><?= $row['role'] ?></td>
                <td><?= $row['registered'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-end no-print">
        <a href="manage_users.php" class="btn btn-secondary">🔙 ກັບໄປຫນ້າຈັດການ</a>
    </div>
</div>
</body>
</html>

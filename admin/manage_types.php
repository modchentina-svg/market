<?php
require '../db_connect.php';
require 'header.php';

$result = $conn->query("SELECT * FROM type_zone ORDER BY type_id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ຈັດການປະເພດຂອງໂຊນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">ຈັດການປະເພດຂອງໂຊນ</h2>
    <a href="add_type.php" class="btn btn-primary mb-3">+ ເພີ່ມປະເພດຂອງໂຊນ</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ລະຫັດ</th>
                <th>ຊໍື່ປະເພດ</th>
                <th>ການຈັດການ</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['type_id'] ?></td>
                <td><?= $row['type_name'] ?></td>
                <td>
                    <a href="edit_type.php?id=<?= $row['type_id'] ?>" class="btn btn-warning btn-sm">ແກ້ໄຂ</a>
                    <a href="delete_type.php?id=<?= $row['type_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันลบประเภทนี้?')">ລົບ</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

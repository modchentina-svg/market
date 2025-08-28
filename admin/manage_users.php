<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require 'db_connect.php';
require 'header.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>จัดการผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>ລາຍຊື່ຜູ້ໃຊ້ງານ</h2>
    <a href="add_users.php" class="btn btn-primary mb-3">+ ເພີມຜູ້ໃຊ້</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ຊື່ຜູ້ໃຊ້</th>
                <th>ເບີໂທ</th>
                <th>Email</th>
                <th>ທີ່ຢູ່</th>
                <th>State</th>
                <th>ວັນທີ່ສະໝັກ</th>
                <th>ການຈັດການ</th>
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
                <td>
                    <a href="edit_user.php?id=<?= $row['user_id'] ?>" class="btn btn-warning btn-sm">ແກ້ໄຂ</a>
                    <a href="delete_user.php?id=<?= $row['user_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบ?')">ລົບ</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

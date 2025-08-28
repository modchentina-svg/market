<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require 'db_connect.php';

$id = $_GET['id'];
$row = $conn->query("SELECT * FROM user WHERE user_id = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, label, input, textarea, button, a {
            font-family: 'Phetsarath OT', sans-serif;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້</h2>
    <form action="update_user.php" method="POST" class="bg-white p-4 shadow rounded">
        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">

        <div class="mb-3">
            <label for="user_name" class="form-label">ຊື່ຜູ້ໃຊ້:</label>
            <input type="text" id="user_name" name="user_name" class="form-control" value="<?= $row['user_name'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="user_phone" class="form-label">ເບີໂທລະສັບ:</label>
            <input type="text" id="user_phone" name="user_phone" class="form-control" value="<?= $row['user_phone'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="user_email" class="form-label">ອີເມວ:</label>
            <input type="email" id="user_email" name="user_email" class="form-control" value="<?= $row['user_email'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="user_password" class="form-label">ລະຫັດຜ່ານ:</label>
            <input type="text" id="user_password" name="user_password" class="form-control" value="<?= $row['user_password'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="user_address" class="form-label">ທີ່ຢູ່:</label>
            <textarea id="user_address" name="user_address" class="form-control" rows="2"><?= $row['user_address'] ?></textarea>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">✅ ອັບເດດຂໍ້ມູນ</button>
            <a href="manage_users.php" class="btn btn-secondary">ກັບຄືນ</a>
        </div>
    </form>
</div>
</body>
</html>

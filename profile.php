<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล
$sql = "SELECT user_name, user_email, user_phone FROM user WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($user_name, $user_email, $user_phone);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ໂປຣໄຟລ໌ຂອງຂ້ອຍ</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .profile-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            width: 400px;
        }

        h2 {
            color: #1E88E5;
            margin-bottom: 20px;
            text-align: center;
        }

        .info {
            margin: 15px 0;
            font-size: 16px;
        }

        .info strong {
            display: inline-block;
            width: 100px;
        }

        .logout-btn {
            margin-top: 20px;
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #e53935;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="profile-box">
        <h2>ໂປຣໄຟລ໌ຂອງຂ້ອຍ</h2>
        <div class="info"><strong>ຊື່:</strong> <?= htmlspecialchars($user_name) ?></div>
        <div class="info"><strong>ເບີ:</strong> <?= htmlspecialchars($user_phone) ?></div>
        <div class="info"><strong>ອີເມວ:</strong> <?= htmlspecialchars($user_email) ?></div>

        <a href="logout.php" class="logout-btn">ອອກຈາກລະບົບ</a>
    </div>
</body>
</html>

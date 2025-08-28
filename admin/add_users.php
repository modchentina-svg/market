<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require 'db_connect.php';

$success = false;
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['user_name'];
    $phone = $_POST['user_phone'];
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];
    $address = $_POST['user_address'];
    $role = 'user'; // ກຳນົດ role ເປັນ user ໂດຍອັດໂຕ

    $sql = "INSERT INTO user (user_name, user_phone, user_email, user_password, user_address, role, registered) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $name, $phone, $email, $password, $address, $role);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ເພີ່ມຜູ້ໃຊ້ໃໝ່</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Phetsarath&display=swap');
        body {
            background-color: #f8f9fa;
            font-family: 'Phetsarath', sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container mt-5 form-container">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ ເພີ່ມຜູ້ໃຊ້ໃໝ່</h4>
        </div>
        <div class="card-body">
            <?php if ($success): ?>
                <div class="alert alert-success">✅ ບັນທຶກຂໍ້ມູນສຳເລັດ!</div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger">❌ ບັນທຶກຜິດພາດ. ກວດສອບຂໍ້ມູນ.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">ຊື່ຜູ້ໃຊ້:</label>
                    <input type="text" name="user_name" class="form-control" placeholder="ປ້ອນຊື່ຜູ້ໃຊ້" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ເບີໂທ:</label>
                    <input type="tel" name="user_phone" class="form-control" placeholder="ປ້ອນເບີໂທ" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ອີເມວ:</label>
                    <input type="email" name="user_email" class="form-control" placeholder="example@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ລະຫັດຜ່ານ:</label>
                    <input type="password" name="user_password" class="form-control" placeholder="ຕັ້ງລະຫັດຜ່ານ" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ທີ່ຢູ່:</label>
                    <textarea name="user_address" class="form-control" rows="2" placeholder="ປ້ອນທີ່ຢູ່"></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">✅ ບັນທຶກຂໍ້ມູນ</button>
                    <a href="manage_users.php" class="btn btn-secondary">ກັບຄືນ</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>

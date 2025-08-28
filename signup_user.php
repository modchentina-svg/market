<?php
require 'db_connect.php'; // เชื่อมฐานข้อมูล

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fullname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // เช็คว่ารหัสผ่านตรงกันไหม
    if ($password !== $confirm) {
        $message = "ລະຫັດຜ່ານບໍ່ກົງກັນ!";
    } else {
        // เข้ารหัสรหัสผ่าน
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // ตรวจสอบอีเมลซ้ำ
        $check = $conn->prepare("SELECT * FROM user WHERE user_email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "ອີເມວນີ້ໃຊ້ແລ້ວ!";
        } else {
            // บันทึกข้อมูล
            $stmt = $conn->prepare("INSERT INTO user (user_name, user_phone, user_email, user_password, user_address, registered, role) VALUES (?, ?, ?, ?, ?, NOW(), 'user')");

            $stmt->bind_param("sssss", $name, $phone, $email, $hashed, $address);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $message = "ຜິດພາດໃນການລົງທະບຽນ: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລົງທະບຽນຜູ້ໃຊ້</title>
    <style>
        @font-face {
            font-family: 'Phetsarath OT';
            src: local('Phetsarath OT'), url('PhetsarathOT.ttf') format('truetype');
            /* คุณต้องใส่ไฟล์ PhetsarathOT.ttf ไว้ในโฟลเดอร์เดียวกับไฟล์นี้ */
        }

        body {
            background: #4CAF50;
            font-family: 'Phetsarath OT', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .signup-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #4CAF50;
        }

        label {
            display: block;
            margin-top: 12px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #4CAF50;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        .message {
            margin-top: 15px;
            text-align: center;
            color: red;
        }

        .login-link {
            margin-top: 15px;
            text-align: center;
        }

        .login-link a {
            color: #4CAF50;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>ລົງທະບຽນຜູ້ໃຊ້</h2>
        <form method="POST">
            <label>ຊື່ຜູ້ໃຊ້</label>
            <input type="text" name="fullname" required>

            <label>ເບີໂທ</label>
            <input type="text" name="phone" required>

            <label>ອີເມວ</label>
            <input type="email" name="email" required>

            <label>ທີ່ຢູ່</label>
            <input type="text" name="address" required>

            <label>ລະຫັດຜ່ານ</label>
            <input type="password" name="password" required>

            <label>ຢືນຢັນລະຫັດຜ່ານ</label>
            <input type="password" name="confirm_password" required>

            <button type="submit">ສະໝັກ</button>
        </form>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="login-link">
            <p>ທ່ານມີບັນຊີແລ້ວ? <a href="login.php">ເຂົ້າລະບົບ</a></p>
        </div>
    </div>
</body>
</html>

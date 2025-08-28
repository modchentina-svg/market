<?php
session_start();
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // เช็คค่าที่ส่งมา
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $password === '') {
        $message = "❌ ກະລຸນາກອກອີເມວ ແລະ ລະຫັດຜ່ານໃຫ້ຄົບ";
    } else {
        // ตรวจสอบเฉพาะบัญชี admin
        $stmt = $conn->prepare("SELECT user_id, user_password, role FROM user WHERE user_email = ? AND role = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($user_id, $hashed_password, $role);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['role'] = $role;

                header("Location: dasboard.php");
                exit();
            } else {
                $message = "❌ ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ";
            }
        } else {
            $message = "❌ ບໍ່ພົບບັນຊີ admin ທີ່ໃຊ້ email ນີ້";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            background: #1976D2;
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 360px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #1976D2;
        }

        label {
            margin-top: 12px;
            display: block;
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
            background: #1976D2;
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

        .register {
            margin-top: 20px;
            text-align: center;
        }

        .register a {
            color: #1976D2;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>ເຂົ້າລະບົບ (Admin)</h2>
        <form method="POST">
            <label>ອີເມວ</label>
            <input type="email" name="email" required>

            <label>ລະຫັດຜ່ານ</label>
            <input type="password" name="password" required>

            <button type="submit">ເຂົ້າລະບົບ</button>
        </form>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="register">
            <p>ບໍ່ມີບັນຊີ? <a href="signup_admin.php">ລົງທະບຽນແອັດມິນ</a></p>
        </div>
    </div>
</body>
</html>

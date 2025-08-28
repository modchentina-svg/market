<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ສະໝັກຜູ້ດູແລລະບົບ (Admin)</title>
    <link href="https://fonts.googleapis.com/css2?family=Phetsarath&display=swap" rel="stylesheet">
    <style>
        body {
            background: #E53935;
            font-family: 'Phetsarath', sans-serif;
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
            color: #E53935;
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
            background: #E53935;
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
            color: #E53935;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>ສະໝັກຜູ້ດູແລລະບົບ (Admin)</h2>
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

            <button type="submit">ສະໝັກ Admin</button>
        </form>

        <?php if (!empty($message)): ?>
            <div class="message">
                <?= str_replace(
                    ["❌ รหัสผ่านไม่ตรงกัน", "❌ ชื่อผู้ใช้นี้ถูกใช้งานแล้ว", "❌ เกิดข้อผิดพลาดในการสมัครสมาชิก"],
                    ["❌ ລະຫັດຜ່ານບໍ່ກົງກັນ", "❌ ຊື່ນີ້ມີຄົນໃຊ້ແລ້ວ", "❌ ເກີດຂໍ້ຜິດພາດໃນການສະໝັກສະມາຊິກ"],
                    $message
                ) ?>
            </div>
        <?php endif; ?>

        <div class="login-link">
            <p>ທ່ານມີບັນຊີແລ້ວບໍ່? <a href="login.php">ເຂົ້າລະບົບ</a></p>
        </div>
    </div>
</body>
</html>
